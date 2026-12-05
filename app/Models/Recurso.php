<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recurso extends Model
{
    protected $fillable = [
        'tipo',
        'icono',
        'titulo',
        'descripcion',
        'contenido',
        'url',
        'minutos_lectura',
        'etiquetas',
        'animo_sugerido',
    ];

    /**
     * Convierte un enlace de YouTube (watch?v=, youtu.be/, embed/ o shorts/)
     * en el enlace para incrustar el video con un iframe.
     * Devuelve null si el enlace no es un video de YouTube (por ejemplo una búsqueda).
     */
    public function embedUrl(): ?string
    {
        if (! $this->url) {
            return null;
        }

        $partes = parse_url($this->url);
        $host = preg_replace('/^(www\.|m\.)/', '', strtolower($partes['host'] ?? ''));
        $ruta = $partes['path'] ?? '';
        $id = null;

        if ($host === 'youtu.be') {
            $id = ltrim($ruta, '/');
        } elseif ($host === 'youtube.com' || $host === 'youtube-nocookie.com') {
            if ($ruta === '/watch') {
                parse_str($partes['query'] ?? '', $consulta);
                $id = $consulta['v'] ?? null;
            } elseif (preg_match('#^/(embed|shorts|live)/([^/?]+)#', $ruta, $coincidencia)) {
                $id = $coincidencia[2];
            }
        }

        if (is_string($id) && preg_match('/^[A-Za-z0-9_-]{11}$/', $id)) {
            return 'https://www.youtube.com/embed/'.$id;
        }

        return null;
    }
}
