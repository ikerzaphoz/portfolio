Nuevo mensaje desde el formulario de contacto de {{ config('app.url') }}

Nombre: {{ $senderName }}
Email:  {{ $senderEmail }}

Mensaje:
{{ $body }}

--
Responde a este correo para contestar directamente a {{ $senderName }}.
