{{-- ===================== CONTACTO ===================== --}}
<section id="contacto" class="py-20 bg-zinc-950 border-t border-slate-800 scroll-mt-20">
    <div class="max-w-3xl mx-auto px-6">

        <x-section-header
            label="// contacto"
            title="¿Hablamos?"
            description="Cuéntame tu proyecto o tu idea y te respondo lo antes posible."
        />

        @if (session('contact_status') === 'sent')
            <div role="status" class="mb-8 rounded-lg border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">
                ¡Gracias! Tu mensaje se ha enviado correctamente. Te responderé en breve.
            </div>
        @elseif (session('contact_status') === 'error')
            <div role="alert" class="mb-8 rounded-lg border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-300">
                No se ha podido enviar el mensaje en este momento. Inténtalo de nuevo en unos minutos.
            </div>
        @endif


        <form method="POST" action="{{ route('contact.store') }}" class="space-y-6" novalidate>
            @csrf
            <input type="hidden" name="loaded_at" value="{{ \Illuminate\Support\Facades\Crypt::encryptString((string) time()) }}">

            {{-- Honeypot: invisible para personas, los bots lo rellenan --}}
            <div class="absolute -left-[9999px] w-px h-px overflow-hidden" aria-hidden="true">
                <label for="website">No rellenes este campo</label>
                <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label for="contact-name" class="block text-sm font-medium text-slate-300">Nombre</label>
                    <input type="text" id="contact-name" name="name" value="{{ old('name') }}" required maxlength="100"
                           autocomplete="name"
                           class="w-full rounded-lg border bg-slate-900/60 px-4 py-3 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 transition-colors @error('name') border-red-500/60 @else border-slate-700 @enderror"
                           placeholder="Tu nombre">
                    @error('name')<p class="text-xs text-red-400">{{ $message }}</p>@enderror
                </div>

                <div class="space-y-2">
                    <label for="contact-email" class="block text-sm font-medium text-slate-300">Email</label>
                    <input type="email" id="contact-email" name="email" value="{{ old('email') }}" required maxlength="150"
                           autocomplete="email"
                           class="w-full rounded-lg border bg-slate-900/60 px-4 py-3 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 transition-colors @error('email') border-red-500/60 @else border-slate-700 @enderror"
                           placeholder="tu@email.com">
                    @error('email')<p class="text-xs text-red-400">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="space-y-2">
                <label for="contact-message" class="block text-sm font-medium text-slate-300">Mensaje</label>
                <textarea id="contact-message" name="message" rows="6" required minlength="10" maxlength="5000"
                          class="w-full rounded-lg border bg-slate-900/60 px-4 py-3 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 transition-colors resize-y @error('message') border-red-500/60 @else border-slate-700 @enderror"
                          placeholder="¿En qué puedo ayudarte?">{{ old('message') }}</textarea>
                @error('message')<p class="text-xs text-red-400">{{ $message }}</p>@enderror
            </div>

            <div class="space-y-2">
                <label class="flex items-start gap-3 text-sm text-slate-400">
                    <input type="checkbox" name="privacy" value="1" required @checked(old('privacy'))
                           class="mt-0.5 h-4 w-4 rounded border-slate-600 bg-slate-900 text-indigo-600 focus:ring-indigo-500/50">
                    <span>
                        He leído y acepto la
                        <a href="{{ route('privacy', [], false) }}" class="text-indigo-400 hover:text-indigo-300 underline underline-offset-2">política de privacidad</a>.
                        Usaré tus datos solo para responder a tu mensaje.
                    </span>
                </label>
                @error('privacy')<p class="text-xs text-red-400">{{ $message }}</p>@enderror
            </div>

            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-500 text-white font-medium px-6 py-3 rounded-lg transition-all duration-200 hover:shadow-lg hover:shadow-indigo-600/25">
                Enviar mensaje
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                </svg>
            </button>
        </form>
    </div>
</section>
