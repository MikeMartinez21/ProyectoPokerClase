@component('mail::message')
# ¡Bienvenido a StarPlatinumPoker, {{ $player->name }}!

Gracias por registrarte. Por favor verifica tu cuenta haciendo clic en el botón de abajo.

@component('mail::button', ['url' => url('/verificar/' . $player->id)])
Verificar cuenta
@endcomponent

Si no creaste esta cuenta, ignora este correo.

Saludos,
{{ config('app.name') }}
@endcomponent
