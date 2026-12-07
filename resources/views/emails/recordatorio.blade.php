<x-mail::message>
# {{ $recordatorio->icono }} {{ $recordatorio->titulo }}

@if ($creado)
¡Hola, {{ $recordatorio->user->name }}! Creaste un recordatorio para las **{{ substr($recordatorio->hora, 0, 5) }}**
@if (empty($recordatorio->dias))
todos los días.
@else
estos días: {{ implode(', ', $recordatorio->dias) }}.
@endif

A esa hora te llegará un correo como este para recordártelo.
@else
¡Hola, {{ $recordatorio->user->name }}! Es la hora de tu recordatorio: **{{ substr($recordatorio->hora, 0, 5) }}**.

Tómate un momento para ti. Respira y sigue. 💙
@endif

<x-mail::button :url="config('app.frontend_url').($creado ? '/recordatorios' : '/ejercicios')">
{{ $creado ? 'Ver mis recordatorios' : 'Hacer un ejercicio' }}
</x-mail::button>

Con cariño,<br>
el equipo de Respira y Sigue
</x-mail::message>
