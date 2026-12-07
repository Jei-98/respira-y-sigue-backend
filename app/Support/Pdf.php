<?php

namespace App\Support;

/**
 * Generador de PDF muy sencillo, sin librerías externas.
 *
 * Sirve para reportes de texto con títulos, párrafos, datos clave y tablas.
 * Usa las fuentes Helvetica que trae todo lector de PDF, así que no hay que
 * instalar nada. Las tildes y la ñ funcionan; los emojis se quitan.
 *
 * Uso:
 *   $pdf = new Pdf('Mi reporte');
 *   $pdf->titulo('Resumen');
 *   $pdf->parrafo('Texto...');
 *   $pdf->tabla(['Fecha', 'Ánimo'], [['01/12/2026', 'Bien']], [120, 375]);
 *   return response($pdf->generar(), 200, ['Content-Type' => 'application/pdf']);
 */
class Pdf
{
    // Tamaño carta en puntos (1 punto = 1/72 de pulgada)
    private const ANCHO = 612;
    private const ALTO = 792;
    private const MARGEN = 50;
    private const PIE = 60; // espacio reservado abajo para el pie de página

    // Colores de la app (RGB de 0 a 1)
    private const AZUL_OSCURO = [0.071, 0.208, 0.290]; // #12354A
    private const AZUL_CLARO = [0.867, 0.949, 1.0];    // #DDF2FF
    private const GRIS_TEXTO = [0.353, 0.447, 0.522];  // #5A7285
    private const GRIS_LINEA = [0.75, 0.86, 0.92];

    /** Anchos de Helvetica (por 1000 unidades) para los caracteres 32 a 126. */
    private const ANCHOS_HELVETICA = [
        278, 278, 355, 556, 556, 889, 667, 191, 333, 333, 389, 584, 278, 333, 278, 278,
        556, 556, 556, 556, 556, 556, 556, 556, 556, 556, 278, 278, 584, 584, 584, 556,
        1015, 667, 667, 722, 722, 667, 611, 778, 722, 278, 500, 667, 556, 833, 722, 778,
        667, 778, 722, 667, 611, 722, 667, 944, 667, 667, 611, 278, 278, 278, 469, 556,
        333, 556, 556, 500, 556, 556, 278, 556, 556, 222, 222, 500, 222, 833, 556, 556,
        556, 556, 333, 500, 278, 556, 500, 722, 500, 500, 500, 334, 260, 334, 584,
    ];

    /** Anchos de Helvetica-Bold para los caracteres 32 a 126. */
    private const ANCHOS_HELVETICA_BOLD = [
        278, 333, 474, 556, 556, 889, 722, 238, 333, 333, 389, 584, 278, 333, 278, 278,
        556, 556, 556, 556, 556, 556, 556, 556, 556, 556, 333, 333, 584, 584, 584, 611,
        975, 722, 722, 722, 722, 667, 611, 778, 722, 278, 556, 722, 611, 833, 722, 778,
        667, 778, 722, 667, 611, 722, 667, 944, 667, 667, 611, 333, 278, 333, 584, 556,
        333, 556, 611, 556, 611, 556, 333, 611, 611, 278, 278, 556, 278, 889, 611, 611,
        611, 611, 389, 556, 333, 611, 556, 778, 556, 556, 500, 389, 280, 389, 584,
    ];

    /** @var array<int, string> contenido (comandos PDF) de cada página */
    private array $paginas = [];

    private float $y = 0;

    public function __construct(private string $tituloDocumento, private string $pieTexto = '')
    {
        $this->nuevaPagina();
    }

    // ------------------------------------------------------------------
    // Bloques de contenido
    // ------------------------------------------------------------------

    /** Franja de color con el título del documento y líneas debajo (nombre, fecha...). */
    public function encabezado(string $titulo, array $lineas = []): void
    {
        $alto = 70 + count($lineas) * 15;
        $this->rect(0, self::ALTO - $alto, self::ANCHO, $alto, self::AZUL_OSCURO);
        $this->texto(self::MARGEN, self::ALTO - 45, $titulo, 20, true, [1, 1, 1]);

        $y = self::ALTO - 68;
        foreach ($lineas as $linea) {
            $this->texto(self::MARGEN, $y, $linea, 10.5, false, self::AZUL_CLARO);
            $y -= 15;
        }
        $this->y = self::ALTO - $alto - 30;
    }

    /** Título de sección. */
    public function titulo(string $texto): void
    {
        $this->espacio(48);
        $this->y -= 8;
        $this->texto(self::MARGEN, $this->y, $texto, 14, true, self::AZUL_OSCURO);
        $this->y -= 7;
        $this->linea(self::MARGEN, $this->y, self::ANCHO - self::MARGEN, $this->y, self::GRIS_LINEA, 1);
        $this->y -= 18;
    }

    /** Párrafo con ajuste de línea automático. */
    public function parrafo(string $texto, float $tamano = 10.5, bool $gris = false): void
    {
        $lineas = $this->partir($this->limpiar($texto), self::ANCHO - 2 * self::MARGEN, $tamano, false);
        foreach ($lineas as $linea) {
            $this->espacio($tamano + 4);
            $this->textoCrudo(self::MARGEN, $this->y, $linea, $tamano, false, $gris ? self::GRIS_TEXTO : [0.1, 0.1, 0.1]);
            $this->y -= $tamano + 4;
        }
        $this->y -= 6;
    }

    /** Recuadros con un número grande y su nombre (por ejemplo: "12 / Ejercicios realizados"). */
    public function datosClave(array $datos): void
    {
        $porFila = 3;
        $hueco = 12;
        $ancho = (self::ANCHO - 2 * self::MARGEN - ($porFila - 1) * $hueco) / $porFila;
        $alto = 54;

        foreach (array_chunk($datos, $porFila, true) as $fila) {
            $this->espacio($alto + 10);
            $x = self::MARGEN;
            foreach ($fila as $nombre => $valor) {
                $this->rect($x, $this->y - $alto, $ancho, $alto, self::AZUL_CLARO);
                $this->texto($x + 12, $this->y - 24, (string) $valor, 16, true, self::AZUL_OSCURO);
                $this->texto($x + 12, $this->y - 42, (string) $nombre, 9, false, self::GRIS_TEXTO);
                $x += $ancho + $hueco;
            }
            $this->y -= $alto + $hueco;
        }
        $this->y -= 4;
    }

    /**
     * Tabla con encabezado. $anchos suma el ancho útil (512 puntos en carta con márgenes de 50).
     * Si no cabe en la página, sigue en la siguiente repitiendo el encabezado.
     */
    public function tabla(array $cabeceras, array $filas, array $anchos): void
    {
        $tamano = 9.5;
        $relleno = 5;
        $altoLinea = $tamano + 3;

        $dibujarCabecera = function () use ($cabeceras, $anchos, $tamano, $relleno) {
            $alto = $tamano + 2 * $relleno + 2;
            $this->rect(self::MARGEN, $this->y - $alto, array_sum($anchos), $alto, self::AZUL_OSCURO);
            $x = self::MARGEN;
            foreach ($cabeceras as $i => $cabecera) {
                $this->texto($x + $relleno, $this->y - $relleno - $tamano + 1, $cabecera, $tamano, true, [1, 1, 1]);
                $x += $anchos[$i];
            }
            $this->y -= $alto;
        };

        $this->espacio(60);
        $dibujarCabecera();

        foreach ($filas as $n => $fila) {
            // Cada celda puede ocupar varias líneas
            $celdas = [];
            $maxLineas = 1;
            foreach (array_values($fila) as $i => $valor) {
                $celdas[$i] = $this->partir($this->limpiar((string) $valor), $anchos[$i] - 2 * $relleno, $tamano, false);
                $maxLineas = max($maxLineas, count($celdas[$i]));
            }
            $alto = $maxLineas * $altoLinea + 2 * $relleno;

            if ($this->y - $alto < self::PIE) {
                $this->nuevaPagina();
                $dibujarCabecera();
            }

            if ($n % 2 === 1) {
                $this->rect(self::MARGEN, $this->y - $alto, array_sum($anchos), $alto, [0.96, 0.98, 1.0]);
            }

            $x = self::MARGEN;
            foreach ($celdas as $i => $lineas) {
                $yLinea = $this->y - $relleno - $tamano + 1;
                foreach ($lineas as $linea) {
                    $this->textoCrudo($x + $relleno, $yLinea, $linea, $tamano, false, [0.1, 0.1, 0.1]);
                    $yLinea -= $altoLinea;
                }
                $x += $anchos[$i];
            }
            $this->y -= $alto;
            $this->linea(self::MARGEN, $this->y, self::MARGEN + array_sum($anchos), $this->y, self::GRIS_LINEA, 0.5);
        }
        $this->y -= 14;
    }

    /** Devuelve el archivo PDF completo (los bytes). */
    public function generar(): string
    {
        $total = count($this->paginas);
        $objetos = [];

        // 1: catálogo, 2: lista de páginas, 3 y 4: fuentes
        $objetos[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objetos[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>';
        $objetos[4] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>';
        $objetos[5] = '<< /Title ('.$this->escapar($this->limpiar($this->tituloDocumento)).') /Producer (Respira y Sigue) >>';

        $kids = [];
        $siguiente = 6;
        foreach ($this->paginas as $i => $contenido) {
            $contenido .= $this->pie($i + 1, $total);
            $comprimido = gzcompress($contenido);

            $idContenido = $siguiente++;
            $idPagina = $siguiente++;
            $objetos[$idContenido] = '<< /Length '.strlen($comprimido)." /Filter /FlateDecode >>\nstream\n".$comprimido."\nendstream";
            $objetos[$idPagina] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 '.self::ANCHO.' '.self::ALTO.'] '
                .'/Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents '.$idContenido.' 0 R >>';
            $kids[] = $idPagina.' 0 R';
        }
        $objetos[2] = '<< /Type /Pages /Kids ['.implode(' ', $kids).'] /Count '.$total.' >>';
        ksort($objetos);

        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $posiciones = [];
        foreach ($objetos as $id => $cuerpo) {
            $posiciones[$id] = strlen($pdf);
            $pdf .= $id." 0 obj\n".$cuerpo."\nendobj\n";
        }

        $inicioXref = strlen($pdf);
        $cantidad = max(array_keys($objetos)) + 1;
        $pdf .= "xref\n0 ".$cantidad."\n0000000000 65535 f \n";
        for ($id = 1; $id < $cantidad; $id++) {
            $pdf .= sprintf("%010d 00000 n \n", $posiciones[$id]);
        }
        $pdf .= "trailer\n<< /Size ".$cantidad." /Root 1 0 R /Info 5 0 R >>\nstartxref\n".$inicioXref."\n%%EOF\n";

        return $pdf;
    }

    // ------------------------------------------------------------------
    // Ayudas internas
    // ------------------------------------------------------------------

    private function nuevaPagina(): void
    {
        $this->paginas[] = '';
        $this->y = self::ALTO - self::MARGEN;
    }

    /** Si no queda el espacio pedido en la página, pasa a la siguiente. */
    private function espacio(float $necesario): void
    {
        if ($this->y - $necesario < self::PIE) {
            $this->nuevaPagina();
        }
    }

    private function pie(int $pagina, int $total): string
    {
        $comandos = $this->comandoLinea(self::MARGEN, 45, self::ANCHO - self::MARGEN, 45, self::GRIS_LINEA, 0.5);
        if ($this->pieTexto !== '') {
            $comandos .= $this->comandoTexto(self::MARGEN, 32, $this->limpiar($this->pieTexto), 8, false, self::GRIS_TEXTO);
        }
        $numero = $this->limpiar("Página {$pagina} de {$total}");
        $comandos .= $this->comandoTexto(self::ANCHO - self::MARGEN - $this->ancho($numero, 8, false), 32, $numero, 8, false, self::GRIS_TEXTO);

        return $comandos;
    }

    /** Escribe texto en UTF-8 (lo convierte primero). */
    private function texto(float $x, float $y, string $texto, float $tamano, bool $negrita, array $color): void
    {
        $this->textoCrudo($x, $y, $this->limpiar($texto), $tamano, $negrita, $color);
    }

    /** Escribe texto ya convertido a Windows-1252. */
    private function textoCrudo(float $x, float $y, string $texto, float $tamano, bool $negrita, array $color): void
    {
        $this->paginas[array_key_last($this->paginas)] .= $this->comandoTexto($x, $y, $texto, $tamano, $negrita, $color);
    }

    private function comandoTexto(float $x, float $y, string $texto, float $tamano, bool $negrita, array $color): string
    {
        return sprintf(
            "BT %s rg /%s %s Tf %s %s Td (%s) Tj ET\n",
            $this->color($color), $negrita ? 'F2' : 'F1', $this->n($tamano), $this->n($x), $this->n($y), $this->escapar($texto)
        );
    }

    private function rect(float $x, float $y, float $ancho, float $alto, array $color): void
    {
        $this->paginas[array_key_last($this->paginas)] .= sprintf(
            "%s rg %s %s %s %s re f\n",
            $this->color($color), $this->n($x), $this->n($y), $this->n($ancho), $this->n($alto)
        );
    }

    private function linea(float $x1, float $y1, float $x2, float $y2, array $color, float $grosor): void
    {
        $this->paginas[array_key_last($this->paginas)] .= $this->comandoLinea($x1, $y1, $x2, $y2, $color, $grosor);
    }

    private function comandoLinea(float $x1, float $y1, float $x2, float $y2, array $color, float $grosor): string
    {
        return sprintf(
            "%s RG %s w %s %s m %s %s l S\n",
            $this->color($color), $this->n($grosor), $this->n($x1), $this->n($y1), $this->n($x2), $this->n($y2)
        );
    }

    /** Parte un texto (ya en Windows-1252) en líneas que caben en el ancho dado. */
    private function partir(string $texto, float $anchoMaximo, float $tamano, bool $negrita): array
    {
        $resultado = [];
        foreach (preg_split("/\r\n|\r|\n/", $texto) as $parrafo) {
            $linea = '';
            foreach (preg_split('/ +/', trim($parrafo)) as $palabra) {
                $prueba = $linea === '' ? $palabra : $linea.' '.$palabra;
                if ($this->ancho($prueba, $tamano, $negrita) <= $anchoMaximo) {
                    $linea = $prueba;
                    continue;
                }
                if ($linea !== '') {
                    $resultado[] = $linea;
                }
                // Una palabra más larga que el ancho se corta a la fuerza
                while ($this->ancho($palabra, $tamano, $negrita) > $anchoMaximo && strlen($palabra) > 1) {
                    $corte = strlen($palabra) - 1;
                    while ($corte > 1 && $this->ancho(substr($palabra, 0, $corte), $tamano, $negrita) > $anchoMaximo) {
                        $corte--;
                    }
                    $resultado[] = substr($palabra, 0, $corte);
                    $palabra = substr($palabra, $corte);
                }
                $linea = $palabra;
            }
            $resultado[] = $linea;
        }

        return $resultado;
    }

    /** Ancho en puntos de un texto en Windows-1252. */
    private function ancho(string $texto, float $tamano, bool $negrita): float
    {
        $tabla = $negrita ? self::ANCHOS_HELVETICA_BOLD : self::ANCHOS_HELVETICA;
        $suma = 0;
        foreach (str_split($texto) as $caracter) {
            $codigo = ord($caracter);
            $suma += ($codigo >= 32 && $codigo <= 126) ? $tabla[$codigo - 32] : 600;
        }

        return $suma * $tamano / 1000;
    }

    /** UTF-8 a Windows-1252 (lo que entienden las fuentes del PDF). Quita emojis y otros símbolos. */
    private function limpiar(string $texto): string
    {
        $texto = preg_replace('/[^\x{0009}\x{000A}\x{0020}-\x{007E}\x{00A0}-\x{00FF}\x{2013}\x{2014}\x{2018}\x{2019}\x{201C}\x{201D}\x{2022}\x{2026}]/u', '', $texto) ?? '';
        $texto = trim(preg_replace('/ {2,}/', ' ', $texto) ?? '');

        return mb_convert_encoding($texto, 'Windows-1252', 'UTF-8');
    }

    private function escapar(string $texto): string
    {
        return str_replace(['\\', '(', ')', "\r", "\n"], ['\\\\', '\\(', '\\)', '', ' '], $texto);
    }

    private function color(array $rgb): string
    {
        return implode(' ', array_map(fn ($c) => $this->n($c), $rgb));
    }

    private function n(float $numero): string
    {
        return rtrim(rtrim(number_format($numero, 3, '.', ''), '0'), '.') ?: '0';
    }
}
