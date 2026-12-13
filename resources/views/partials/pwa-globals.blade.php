{{-- PWA — API global de instalação (usada pela bolha, pela página de Regras e pelo menu mobile) --}}
    <script>
        window.__pwaDeferredPrompt = null;

        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            window.__pwaDeferredPrompt = e;
            window.dispatchEvent(new Event('pwa-prompt-available'));
        });

        window.__pwaIsStandalone = function() {
            return window.matchMedia('(display-mode: standalone)').matches
                || window.navigator.standalone === true;
        };
        window.__pwaIsIOS = function() {
            const ua = navigator.userAgent || '';
            return /iPad|iPhone|iPod/.test(ua) && !window.MSStream;
        };

        window.__pwaTriggerInstall = async function() {
            const prompt = window.__pwaDeferredPrompt;
            if (!prompt) return { outcome: 'unavailable' };
            try {
                prompt.prompt();
                const { outcome } = await prompt.userChoice;
                window.__pwaDeferredPrompt = null;
                return { outcome };
            } catch (err) {
                console.warn('[PWA] Erro ao disparar prompt:', err);
                return { outcome: 'error' };
            }
        };
    </script>

