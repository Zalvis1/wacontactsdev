<!DOCTYPE html>
<html lang="en" x-data="{ dark: localStorage.getItem('theme') === 'dark', openPaymentModal: false }" x-init="$watch('dark', val => {
    document.documentElement.classList.toggle('dark', val);
    localStorage.setItem('theme', val ? 'dark' : 'light');
})" :class="{ 'dark': dark }">

<head>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-G4L0JMX98K"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-G4L0JMX98K');
    </script>


    @php
        use Combindma\FacebookPixel\Facades\MetaPixel;
    @endphp

    @if (MetaPixel::isEnabled())
        @include('meta-pixel::head')
    @endif



    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Wacontacts – Promote Your Business on WhatsApp')</title>
    <meta name="description" content="@yield('meta_description', 'Wacontacts helps businesses promote their products and connect with real customers directly on WhatsApp. Grow your brand visibility with trusted digital marketing tools.')">
    <meta name="keywords" content="@yield('meta_keywords', 'whatsapp marketing, whatsapp business promotion, wacontacts, digital marketing, customer communication, business growth')">


    <!-- Progressive Web App -->
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#01d679">
    <link rel="apple-touch-icon" href="{{ asset('assets/images/logo_mow.webp') }}">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('assets/images/logo_mow.webp') }}">

    <!-- Styles -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css" />

    <!-- Tailwind + Vite -->
        <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>


<body class="font-sans text-gray-800 bg-gray-50 antialiased">

    <x-flash-message />

    <!-- Loader -->
    <x-loader />

    <!-- Global Notifications -->
    <x-toast />



    <!-- Main Content -->
    <main class="min-h-screen">

        <div class="min-h-screen bg-white dark:bg-gray-950 transition-colors duration-500">

            <!-- Navigation -->
            @include('layouts.header')

            {{ $slot }}

            <x-pwa-icons />
            <x-continue-promotion-prompt />

        </div>
    </main>

    <!-- Footer -->
    <footer class="border-t border-gray-100 bg-white/80 backdrop-blur-sm">
        @include('layouts.footer')
    </footer>

    <!-- Modals -->
    @include('layouts.payment-modal')

    <!-- PWA Notification Prompt -->
    <x-pwa-prompt icon="{{ asset('assets/images/logo_mow.webp') }}" title="Install Wacontacts ❤️"
        message="Install the app and enable notifications to receive instant updates, tools & automation."
        installText="Install App" notifyText="Enable Notifications" laterText="Later" />


    <!-- Service Worker Registration -->
    <script>
        document.addEventListener("DOMContentLoaded", async () => {
            if ("serviceWorker" in navigator) {
                try {
                    const registration = await navigator.serviceWorker.register("{{ asset('sw.js') }}");
                    console.log("Service Worker registered:", registration);

                    if (Notification.permission === 'granted') {
                        const existing = await registration.pushManager.getSubscription();
                        if (!existing) subscribeToPushNotifications(true);
                    }
                } catch (err) {
                    console.error("SW registration failed:", err);
                }
            }
        });

        async function subscribeToPushNotifications(silent = false) {
            const permission = await Notification.requestPermission();
            if (permission !== 'granted') return;
            const registration = await navigator.serviceWorker.ready;
            const subscription = await registration.pushManager.subscribe({
                userVisibleOnly: true,
                applicationServerKey: urlBase64ToUint8Array("{{ config('webpush.vapid.public_key') }}"),
            });

            await fetch('/pushsubscribe', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify(subscription)
            });

            if (!silent) alert("Notifications enabled!");
        }

        function urlBase64ToUint8Array(base64String) {
            const padding = "=".repeat((4 - base64String.length % 4) % 4);
            const base64 = (base64String + padding).replace(/-/g, "+").replace(/_/g, "/");
            const raw = atob(base64);
            return Uint8Array.from([...raw].map(c => c.charCodeAt(0)));
        }
    </script>

    <!-- 🌐 Global Report Modal -->
    <div x-data="{ open: false, promotionId: null, reason: '' }"
        x-on:open-report.window="
        open = true;
        promotionId = $event.detail.id;
        reason = '';
    "
        x-cloak>
        <!-- Background -->
        <div x-show="open" x-transition.opacity @click.self="open = false"
            class="fixed inset-0 bg-black/40 backdrop-blur-sm z-50 flex items-center justify-center">
            <div x-transition.scale
                class="bg-white dark:bg-gray-900 rounded-2xl shadow-2xl w-full max-w-md p-6 relative">
                <button @click="open = false"
                    class="absolute top-3 right-3 text-gray-400 hover:text-gray-600 text-xl">&times;</button>

                <h2 class="text-lg font-semibold text-red-600 mb-2">Report Promotion</h2>
                <p class="text-sm text-gray-500 mb-4">
                    Tell us why you're reporting this post (optional).
                </p>

                <textarea x-model="reason" placeholder="Reason (optional)"
                    class="w-full border border-gray-300 rounded-lg p-2 text-sm focus:ring-2 focus:ring-red-500 outline-none"></textarea>

                <div class="flex justify-end gap-3 mt-4">
                    <button @click="open = false" class="px-3 py-1 text-gray-600 hover:text-gray-800 text-sm">
                        Cancel
                    </button>
                    <button @click="submitReport(promotionId, reason)"
                        class="bg-red-600 hover:bg-red-700 text-white text-sm font-semibold px-4 py-2 rounded-lg">
                        Submit
                    </button>
                </div>
            </div>
        </div>

        <!-- 🔥 JS for handling the report -->
        <script>
            async function submitReport(id, reason) {
                try {
                    const response = await fetch(`/promotion/${id}/report`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            reason
                        })
                    });

                    // Parse response safely
                    const data = await response.json();

                    if (response.ok) {
                        // ✅ Success: show one alert only
                        alert(data.message || 'Reported successfully.');
                    } else {
                        // ❌ Server returned an error
                        alert(data.message || 'Failed to report.');
                    }

                    // ✅ Close modal cleanly using Alpine’s global helper
                    const modalRoot = document.querySelector('[x-data][x-cloak]');
                    if (modalRoot && modalRoot.__x) {
                        modalRoot.__x.$data.open = false;
                        modalRoot.__x.$data.reason = '';
                        modalRoot.__x.$data.promotionId = null;
                    }
                } catch (error) {
                    console.error('Error submitting report:', error);
                    alert('Network or server error.');
                }
            }
        </script>

    </div>


    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-promotion-id]').forEach(el => {
                const id = el.dataset.promotionId;

                fetch(`/promotion/${id}/view`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                    })
                    .then(res => res.json())
                    .then(data => {
                        const viewEl = document.getElementById(`views-${id}`);
                        if (viewEl && data.views) {
                            viewEl.textContent = data.views;
                        }
                    })
                    .catch(console.error);
            });
        });
    </script>

    <!-- Core Scripts -->
    <script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script src="{{ asset('assets/js/tinymce/tinymce.min.js') }}"></script>
    <script src="{{ asset('assets/js/tailwind.js') }}"></script>


    @stack('scripts')
    @livewireScripts
</body>

</html>
