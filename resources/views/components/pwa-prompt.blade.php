<div
    x-data="pwaBanner()"
    x-init="init()"
    x-show="showBanner"
    x-cloak
    x-transition.opacity.duration.300ms
    class="fixed bottom-6 right-6 bg-white dark:bg-gray-900 shadow-2xl rounded-2xl p-5 max-w-sm border border-gray-200 dark:border-gray-700 z-[999999]"
>
    <div class="flex items-start space-x-3">
        <img src="{{ $icon }}" class="w-10 h-10 rounded-xl" alt="Logo">

        <div class="flex-1">
            <h4 class="font-semibold text-gray-900 dark:text-gray-100">
                {{ $title }}
            </h4>

            <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">
                {{ $message }}
            </p>

            <div class="mt-3 flex flex-col space-y-2">
                <!-- Install PWA Button -->
                <button
                    x-show="canInstall"
                    @click="installPWA"
                    class="w-full px-3 py-2 text-sm bg-blue-600 text-white rounded-lg hover:bg-blue-700"
                >
                    {{ $installText }}
                </button>

                <!-- Enable Notifications -->
                <button
                    @click="subscribeToPush"
                    class="w-full px-3 py-2 text-sm bg-green-600 text-white rounded-lg hover:bg-green-700"
                >
                    {{ $notifyText }}
                </button>

                <!-- Dismiss -->
                <button
                    @click="dismiss"
                    class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800"
                >
                    {{ $laterText }}
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function pwaBanner() {
    return {
        showBanner: false,
        canInstall: false,
        deferredPrompt: null,

        init() {
            // Prevent flash if banner was dismissed before
            if (localStorage.getItem('pwa_banner_dismissed')) {
                this.showBanner = false;
                return;
            }

            // Show banner after 3 seconds
            setTimeout(() => {
                this.showBanner = true;
            }, 3000);

            // Listen for PWA install prompt
            window.addEventListener('beforeinstallprompt', (e) => {
                e.preventDefault();
                this.deferredPrompt = e;
                this.canInstall = true;
            });
        },

        async installPWA() {
            if (!this.deferredPrompt) return;

            this.deferredPrompt.prompt();
            const result = await this.deferredPrompt.userChoice;

            if (result.outcome === 'accepted') {
                console.log('PWA installed');
            }

            this.canInstall = false;
            this.deferredPrompt = null;
            this.dismiss(); // Optionally hide banner after install
        },

        async subscribeToPush() {
            if (!('serviceWorker' in navigator)) {
                alert('Service workers not supported.');
                return;
            }

            const permission = await Notification.requestPermission();
            if (permission !== 'granted') {
                alert('Notifications blocked');
                return;
            }

            const registration = await navigator.serviceWorker.ready;

            const subscription = await registration.pushManager.subscribe({
                userVisibleOnly: true,
                applicationServerKey: this.urlBase64ToUint8Array("{{ config('webpush.vapid.public_key') }}"),
            });

            await fetch('/pushsubscribe', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify(subscription),
            });

            alert("Notifications enabled!");
            this.dismiss();
        },

        dismiss() {
            this.showBanner = false;
            localStorage.setItem('pwa_banner_dismissed', '1');
        },

        urlBase64ToUint8Array(base64String) {
            const padding = "=".repeat((4 - base64String.length % 4) % 4);
            const base64 = (base64String + padding).replace(/-/g, "+").replace(/_/g, "/");
            const raw = atob(base64);
            return Uint8Array.from([...raw].map((c) => c.charCodeAt(0)));
        }
    }
}
</script>

<style>
/* Prevent flash before Alpine initializes */
[x-cloak] { display: none !important; }
</style>
