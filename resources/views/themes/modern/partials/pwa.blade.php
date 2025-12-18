{{-- PWA Install Prompt --}}
<div id="pwa-install-prompt" class="hidden fixed bottom-4 left-4 right-4 md:left-auto md:right-4 md:w-80 glass rounded-2xl p-4 z-50">
    <div class="flex items-start gap-4">
        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-accent-500 to-primary-500 flex items-center justify-center flex-shrink-0">
            <ion-icon name="download-outline" class="text-2xl text-white"></ion-icon>
        </div>
        <div class="flex-1">
            <h4 class="text-white font-semibold mb-1">@lang('Install App')</h4>
            <p class="text-gray-400 text-sm mb-3">@lang('Add to home screen for quick access')</p>
            <div class="flex gap-2">
                <button id="pwa-install-btn" class="bg-accent-500 hover:bg-accent-600 text-white text-sm px-4 py-2 rounded-lg transition-colors">
                    @lang('Install')
                </button>
                <button id="pwa-dismiss-btn" class="text-gray-400 hover:text-white text-sm px-4 py-2 transition-colors">
                    @lang('Later')
                </button>
            </div>
        </div>
    </div>
</div>

@push('script')
<script>
    let deferredPrompt;
    const installPrompt = document.getElementById('pwa-install-prompt');
    const installBtn = document.getElementById('pwa-install-btn');
    const dismissBtn = document.getElementById('pwa-dismiss-btn');

    window.addEventListener('beforeinstallprompt', (e) => {
        e.preventDefault();
        deferredPrompt = e;
        if (installPrompt) installPrompt.classList.remove('hidden');
    });

    if (installBtn) {
        installBtn.addEventListener('click', async () => {
            if (deferredPrompt) {
                deferredPrompt.prompt();
                const { outcome } = await deferredPrompt.userChoice;
                deferredPrompt = null;
                installPrompt.classList.add('hidden');
            }
        });
    }

    if (dismissBtn) {
        dismissBtn.addEventListener('click', () => {
            installPrompt.classList.add('hidden');
        });
    }
</script>
@endpush

