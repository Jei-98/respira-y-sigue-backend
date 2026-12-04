<x-mail::message>
# {{ $recordatorio->icono }} {{ $recordatorio->titulo }}

¡Hola, {{ $recordatorio->user->name }}! Es la hora de tu recordatorio: **{{ substr($recordatorio->hora, 0, 5) }}**.

Tómate un momento para ti. Respira y sigue. 💙

<x-mail::button :url="config('app.frontend_url').'/ejercicios'">
Hacer un ejercicio
</x-mail::button>

Con cariño,<br>
el equipo de Respira y Sigue
</x-mail::message>