@extends('layouts.app')

@section('title', 'Política de privacidad — Iker Zapata')
@section('meta_description', 'Política de privacidad del portfolio de Iker Zapata: qué datos se recogen en el formulario de contacto, para qué se usan y cómo ejercer tus derechos.')
@section('robots', 'noindex, follow')

@section('content')
<section class="pt-32 pb-16 bg-zinc-950">
    <div class="max-w-3xl mx-auto px-6">
        <x-section-header label="// legal" title="Política de privacidad" />

        <div class="space-y-8 text-slate-400 leading-relaxed">
            <div class="space-y-3">
                <h3 class="text-lg font-semibold text-slate-200">1. Responsable del tratamiento</h3>
                <p>
                    Iker Zapata, titular de este sitio web ({{ parse_url(config('app.url'), PHP_URL_HOST) }}).
                    Puedes contactar para cualquier cuestión relacionada con tus datos a través del
                    <a href="#contacto" class="text-indigo-400 hover:text-indigo-300 underline underline-offset-2">formulario de contacto</a>.
                </p>
            </div>

            <div class="space-y-3">
                <h3 class="text-lg font-semibold text-slate-200">2. Qué datos se recogen</h3>
                <p>
                    Únicamente los que introduces en el formulario de contacto: <strong class="text-slate-300">nombre, email y mensaje</strong>.
                    No se recogen datos de navegación con fines de análisis ni de publicidad.
                </p>
            </div>

            <div class="space-y-3">
                <h3 class="text-lg font-semibold text-slate-200">3. Finalidad y base legal</h3>
                <p>
                    Tus datos se usan exclusivamente para leer y responder a tu mensaje. La base legal es tu
                    <strong class="text-slate-300">consentimiento</strong> (art. 6.1.a del RGPD), que otorgas al marcar la casilla
                    del formulario y que puedes retirar en cualquier momento.
                </p>
            </div>

            <div class="space-y-3">
                <h3 class="text-lg font-semibold text-slate-200">4. Conservación</h3>
                <p>
                    El sitio web no guarda los mensajes en ninguna base de datos: se envían por email al responsable.
                    Se conservan solo el tiempo necesario para atender tu consulta y, como máximo, un año,
                    salvo que exista una relación profesional posterior.
                </p>
            </div>

            <div class="space-y-3">
                <h3 class="text-lg font-semibold text-slate-200">5. Destinatarios</h3>
                <p>
                    No se ceden datos a terceros. Para prestar el servicio intervienen como encargados del tratamiento
                    el proveedor de alojamiento (Hetzner Online GmbH, servidores en la Unión Europea) y el proveedor de
                    correo electrónico (Google), que puede tratar datos fuera del Espacio Económico Europeo al amparo del
                    Marco de Privacidad de Datos UE-EE. UU.
                </p>
            </div>

            <div class="space-y-3">
                <h3 class="text-lg font-semibold text-slate-200">6. Tus derechos</h3>
                <p>
                    Puedes ejercer tus derechos de acceso, rectificación, supresión, oposición, limitación del
                    tratamiento y portabilidad a través del formulario de contacto. Si consideras que no se han
                    atendido correctamente, puedes presentar una reclamación ante la
                    <a href="https://www.aepd.es" target="_blank" rel="noopener noreferrer" class="text-indigo-400 hover:text-indigo-300 underline underline-offset-2">Agencia Española de Protección de Datos</a>.
                </p>
            </div>

            <div class="space-y-3">
                <h3 class="text-lg font-semibold text-slate-200">7. Cookies</h3>
                <p>
                    Este sitio solo utiliza cookies técnicas imprescindibles para su funcionamiento
                    (<code class="font-mono text-sm text-slate-300">laravel_session</code> y
                    <code class="font-mono text-sm text-slate-300">XSRF-TOKEN</code>, que protegen el formulario frente a
                    envíos fraudulentos). No se usan cookies de análisis ni de publicidad, y todos los recursos
                    (tipografías, estilos y scripts) se sirven desde este mismo servidor, sin llamadas a terceros.
                </p>
            </div>

            <div class="space-y-3">
                <h3 class="text-lg font-semibold text-slate-200">8. Enlaces externos</h3>
                <p>
                    Los enlaces a LinkedIn y GitHub llevan a sitios de terceros con sus propias políticas de privacidad.
                </p>
            </div>

            <p class="text-sm text-slate-500">Última actualización: 13 de diciembre de 2026.</p>
        </div>
    </div>
</section>
@endsection
