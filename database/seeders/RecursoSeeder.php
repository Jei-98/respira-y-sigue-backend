<?php

namespace Database\Seeders;

use App\Models\Recurso;
use Illuminate\Database\Seeder;

class RecursoSeeder extends Seeder
{
    /**
     * 18 recursos. Se puede correr varias veces: usa updateOrCreate por título, así que
     * actualiza los que ya existen y no duplica.
     *
     * animo_sugerido = ánimo (1 muy mal ... 5 muy bien) al que más ayuda el recurso.
     *
     * VIDEOS Y AUDIOS: para que se vean dentro de la página, la url debe ser un enlace
     * de YouTube con la forma https://www.youtube.com/watch?v=ID. Los que todavía tienen un
     * enlace de búsqueda (youtube.com/results?...) se abren fuera de la página: cámbialos
     * por el enlace real de un video cuando el equipo lo elija.
     */
    public function run(): void
    {
        $recursos = [
            // ---------- Artículos ----------
            [
                'tipo' => 'articulo',
                'icono' => '🧠',
                'titulo' => '¿Qué es la ansiedad?',
                'descripcion' => 'Entiende qué es, sus causas y cómo puede afectarte.',
                'contenido' => "La ansiedad es una respuesta natural del cuerpo ante el estrés o el peligro. Se convierte en un problema cuando aparece con mucha frecuencia, intensidad, o sin una causa clara.\n\nAlgunos síntomas comunes incluyen preocupación excesiva, tensión muscular, dificultad para concentrarte, y alteraciones del sueño.\n\nSi sientes que la ansiedad está afectando tu día a día de forma constante, hablar con un profesional de la salud mental puede ayudarte a manejarla mejor.",
                'url' => null,
                'minutos_lectura' => 3,
                'etiquetas' => 'ansiedad,estrés',
                'animo_sugerido' => 2,
            ],
            [
                'tipo' => 'articulo',
                'icono' => '💗',
                'titulo' => 'Autoestima: ¿por qué es importante?',
                'descripcion' => 'Claves para mejorar tu relación contigo mismo.',
                'contenido' => "La autoestima es la valoración que haces de ti mismo. Una autoestima saludable te permite enfrentar los retos de la vida con más confianza y resiliencia.\n\nAlgunas formas de fortalecerla: reconoce tus logros por pequeños que sean, evita compararte constantemente con otros, y practica hablarte con la misma amabilidad con la que tratarías a un amigo.",
                'url' => null,
                'minutos_lectura' => 3,
                'etiquetas' => 'autoestima,confianza',
                'animo_sugerido' => 3,
            ],
            [
                'tipo' => 'articulo',
                'icono' => '☁️',
                'titulo' => 'Hábitos saludables',
                'descripcion' => 'Pequeños cambios que mejoran tu bienestar diario.',
                'contenido' => "El bienestar emocional también depende de hábitos físicos: dormir lo suficiente, mantenerte hidratado, moverte un poco cada día, y limitar el tiempo frente a pantallas antes de dormir.\n\nNo necesitas cambiar todo de golpe — elige un hábito pequeño esta semana y constrúyelo poco a poco.",
                'url' => null,
                'minutos_lectura' => 3,
                'etiquetas' => 'hábitos,bienestar',
                'animo_sugerido' => 5,
            ],
            // ---------- Lectura ----------
            [
                'tipo' => 'lectura',
                'icono' => '📖',
                'titulo' => 'El poder de las pequeñas pausas',
                'descripcion' => 'Una reflexión corta sobre la importancia de detenerse.',
                'contenido' => "Vivimos acelerados, saltando de una tarea a otra sin darnos espacio para respirar. Pero el descanso no es pereza: es una parte necesaria de cualquier proceso sostenible.\n\nUna pausa de 5 minutos entre tareas puede ayudarte a regresar con más claridad y menos tensión acumulada. Inténtalo hoy: detente, respira profundo tres veces, y continúa.",
                'url' => null,
                'minutos_lectura' => 2,
                'etiquetas' => 'pausas,descanso',
                'animo_sugerido' => 4,
            ],
            // ---------- Video ----------
            [
                'tipo' => 'video',
                'icono' => '🎬',
                'titulo' => 'Introducción a la respiración consciente',
                'descripcion' => 'Un video corto explicando los beneficios de respirar con atención.',
                'contenido' => null,
                'url' => 'https://www.youtube.com/results?search_query=respiracion+consciente', // CAMBIAR por un watch?v=ID real
                'minutos_lectura' => null,
                'etiquetas' => 'respiración,calma',
                'animo_sugerido' => 2,
            ],
            // ---------- Audio ----------
            [
                'tipo' => 'audio',
                'icono' => '🎧',
                'titulo' => 'Sonidos de lluvia para relajarte',
                'descripcion' => 'Un audio ambiental de 10 minutos para acompañar tu descanso.',
                'contenido' => null,
                'url' => 'https://www.youtube.com/results?search_query=sonidos+de+lluvia+relajante', // CAMBIAR por un watch?v=ID real
                'minutos_lectura' => null,
                'etiquetas' => 'lluvia,relajación',
                'animo_sugerido' => 1,
            ],

            // ================= Nuevos =================
            // ---------- Artículos ----------
            [
                'tipo' => 'articulo',
                'icono' => '🌙',
                'titulo' => 'Cómo dormir mejor',
                'descripcion' => 'Rutinas sencillas para descansar mejor por las noches.',
                'contenido' => "Dormir bien influye en tu ánimo, tu concentración y tu energía. Pequeñas rutinas pueden ayudarte a descansar mejor.\n\nIntenta acostarte y levantarte más o menos a la misma hora, evita las pantallas y la cafeína en las horas previas a dormir, y mantén tu habitación oscura y tranquila.\n\nSi llevas varias semanas durmiendo mal, vale la pena consultarlo con un profesional de la salud.",
                'url' => null,
                'minutos_lectura' => 4,
                'etiquetas' => 'sueño,descanso',
                'animo_sugerido' => 2,
            ],
            [
                'tipo' => 'articulo',
                'icono' => '💬',
                'titulo' => 'Cómo hablar de lo que sientes',
                'descripcion' => 'Ideas para compartir lo que te pasa con alguien de confianza.',
                'contenido' => "Hablar de lo que sentimos no siempre es fácil, pero compartirlo con alguien de confianza puede aliviar una carga que llevas solo.\n\nElige a una persona que te escuche sin juzgarte, busca un momento tranquilo y empieza por algo simple: 'Últimamente me he sentido así'. No tienes que tener todo claro ni explicarlo perfecto.\n\nSi lo que te pasa se siente muy pesado o no encuentras a quién contárselo, en la sección Ayuda de Respira y Sigue encontrarás líneas de atención a las que puedes llamar.",
                'url' => null,
                'minutos_lectura' => 4,
                'etiquetas' => 'emociones,apoyo',
                'animo_sugerido' => 1,
            ],
            [
                'tipo' => 'articulo',
                'icono' => '🌿',
                'titulo' => 'Manejar el estrés del día a día',
                'descripcion' => 'Estrategias pequeñas para bajar la tensión durante la semana.',
                'contenido' => "El estrés es una reacción normal cuando sentimos que las demandas superan nuestros recursos. El problema aparece cuando se queda con nosotros todo el día.\n\nAlgunas ideas: divide las tareas grandes en pasos pequeños, haz pausas cortas durante el día, muévete un poco y reserva un momento para algo que disfrutes.\n\nPrueba una sola idea esta semana y mira cómo te sientes.",
                'url' => null,
                'minutos_lectura' => 4,
                'etiquetas' => 'estrés,rutina',
                'animo_sugerido' => 3,
            ],
            // ---------- Lecturas ----------
            [
                'tipo' => 'lectura',
                'icono' => '✉️',
                'titulo' => 'Una carta para ti mismo',
                'descripcion' => 'Una lectura breve para tratarte con más amabilidad.',
                'contenido' => "Imagina que un buen amigo te cuenta lo difícil que ha sido su día. Probablemente no le dirías que es débil ni que debería poder con todo. Le dirías que está haciendo lo mejor que puede.\n\nHoy, intenta decirte algo parecido: estás haciendo lo que puedes con lo que tienes, y eso es suficiente para este momento.\n\nRespira, y recuerda que los días difíciles también pasan.",
                'url' => null,
                'minutos_lectura' => 3,
                'etiquetas' => 'autocompasión,ánimo',
                'animo_sugerido' => 1,
            ],
            [
                'tipo' => 'lectura',
                'icono' => '🧭',
                'titulo' => 'Lo que sí depende de ti',
                'descripcion' => 'Una reflexión para soltar lo que no puedes controlar.',
                'contenido' => "Hay cosas que no podemos controlar: lo que otros piensan, lo que ya pasó, lo que todavía no ocurre. Querer controlarlo todo cansa.\n\nPregúntate: ¿qué sí depende de mí en este momento? Quizá sea respirar, pedir ayuda, descansar diez minutos o dar un primer paso pequeño.\n\nPonle tu energía a eso y deja el resto para después.",
                'url' => null,
                'minutos_lectura' => 3,
                'etiquetas' => 'control,estrés',
                'animo_sugerido' => 2,
            ],
            [
                'tipo' => 'lectura',
                'icono' => '✨',
                'titulo' => 'Cosas pequeñas que salieron bien',
                'descripcion' => 'Una invitación a notar lo bueno de tu día.',
                'contenido' => "Cuando el día va bien, es fácil dejarlo pasar sin notarlo. Detenerte a reconocer lo bueno ayuda a que se quede contigo.\n\nPiensa en tres cosas pequeñas que salieron bien hoy: una conversación, una comida, un momento de calma. Dales un segundo de atención y agradece.\n\nEs un hábito sencillo que puedes repetir cualquier día.",
                'url' => null,
                'minutos_lectura' => 2,
                'etiquetas' => 'gratitud,alegría',
                'animo_sugerido' => 5,
            ],
            [
                'tipo' => 'lectura',
                'icono' => '🌤️',
                'titulo' => 'Un día regular también cuenta',
                'descripcion' => 'Una lectura para aceptar los días normales.',
                'contenido' => "No todos los días tienen que ser extraordinarios. Un día regular, sin grandes alegrías ni grandes problemas, también es parte del camino.\n\nEn estos días, lo que haces cuenta: levantarte, cumplir con lo básico, cuidar de ti. Esa constancia es la que sostiene los días buenos.\n\nAprovecha para hacer algo pequeño que te haga bien.",
                'url' => null,
                'minutos_lectura' => 2,
                'etiquetas' => 'aceptación,calma',
                'animo_sugerido' => 3,
            ],
            [
                'tipo' => 'lectura',
                'icono' => '🌻',
                'titulo' => 'Cómo cuidar los días buenos',
                'descripcion' => 'Ideas para sostener la buena energía que sientes hoy.',
                'contenido' => "Los días buenos son una oportunidad para fortalecer lo que te hace bien. Anota qué te ayudó a sentirte así: a quién viste, qué hiciste, cómo dormiste.\n\nAsí, cuando vengan días más pesados, tendrás una lista de cosas a las que volver. También puedes compartir tu buen ánimo con alguien que lo necesite.\n\nDisfruta el momento y cuídalo con calma.",
                'url' => null,
                'minutos_lectura' => 3,
                'etiquetas' => 'bienestar,hábitos',
                'animo_sugerido' => 5,
            ],
            // ---------- Videos (estos dos se ven dentro de la página) ----------
            [
                'tipo' => 'video',
                'icono' => '🌬️',
                'titulo' => 'Respiración guiada de 10 minutos',
                'descripcion' => 'Un ejercicio guiado para calmar la ansiedad y relajar la mente.',
                'contenido' => null,
                'url' => 'https://www.youtube.com/watch?v=WjEE-toATXg',
                'minutos_lectura' => null,
                'etiquetas' => 'respiración,ansiedad',
                'animo_sugerido' => 1,
            ],
            [
                'tipo' => 'video',
                'icono' => '🧘',
                'titulo' => 'Meditación para mejorar tu bienestar',
                'descripcion' => 'Una meditación guiada en español para acompañar tu bienestar.',
                'contenido' => null,
                'url' => 'https://www.youtube.com/watch?v=SROQ6U213U0',
                'minutos_lectura' => null,
                'etiquetas' => 'meditación,bienestar',
                'animo_sugerido' => 4,
            ],
            // ---------- Audios ----------
            [
                'tipo' => 'audio',
                'icono' => '🌊',
                'titulo' => 'Sonidos del mar para descansar',
                'descripcion' => 'Olas suaves de fondo para acompañar tu descanso.',
                'contenido' => null,
                'url' => 'https://www.youtube.com/results?search_query=sonidos+del+mar+relajante', // CAMBIAR por un watch?v=ID real
                'minutos_lectura' => null,
                'etiquetas' => 'mar,relajación',
                'animo_sugerido' => 3,
            ],
            [
                'tipo' => 'audio',
                'icono' => '🎵',
                'titulo' => 'Música tranquila para concentrarte',
                'descripcion' => 'Música suave de fondo para estudiar o trabajar con calma.',
                'contenido' => null,
                'url' => 'https://www.youtube.com/results?search_query=musica+tranquila+para+concentrarse', // CAMBIAR por un watch?v=ID real
                'minutos_lectura' => null,
                'etiquetas' => 'música,concentración',
                'animo_sugerido' => 4,
            ],
        ];

        foreach ($recursos as $recurso) {
            Recurso::updateOrCreate(['titulo' => $recurso['titulo']], $recurso);
        }
    }
}
