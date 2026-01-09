<!DOCTYPE html>
<html lang="en">
@props([
    'title' => 'WaContacts – Grow Your Business on WhatsApp | Connect, Promote & Engage',
    'metaDescription' =>
        'Connect with businesses and creators directly on WhatsApp. Promote products, gain visibility, and grow authentic relationships easily.',
    'metaKeywords' =>
        'whatsapp business directory, find businesses on whatsapp, local whatsapp contacts, whatsapp business listings',
    'metaImage' => asset('assets/images/wacontacts.webp'),
    'promotion' => null,
])

<head>
    <!-- Google Tag -->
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

    {{-- Dynamic Title --}}
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="keywords" content="{{ $metaKeywords }}">
    <meta name="author" content="WaContacts">

    {{-- Canonical URL --}}
    <link rel="canonical" href="{{ url()->current() }}" />

    {{-- Open Graph --}}
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:image" content="{{ $metaImage }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $metaImage }}">

    {{-- Schema.org JSON-LD --}}
    @if ($promotion)
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Product",
            "name": "{{ $promotion->name }}",
            "description": "{{ Str::limit(strip_tags($promotion->description), 160) }}",
            "image": "{{ $promotion->image ?? asset('assets/images/logo_mow.webp') }}",
            "brand": { "@type": "Brand", "name": "WaContacts" },
            "offers": { "@type": "Offer", "url": "{{ url()->current() }}", "availability": "https://schema.org/InStock" }
        }
        </script>
    @elseif(request()->is('/'))
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "WebSite",
            "name": "WaContacts",
            "url": "{{ url('/') }}"
        }
        </script>
    @elseif(request()->is('explore'))
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "CollectionPage",
            "name": "Explore Businesses on WhatsApp",
            "url": "{{ url()->current() }}"
        }
        </script>
    @endif

    {{-- Favicon --}}
    <link rel="icon" type="image/png" href="{{ asset('assets/images/logo_mow.webp') }}">

    {{-- PWA Manifest --}}
    <link rel="manifest" href="{{ asset('/manifest.json') }}">

    {{-- Apple Touch Icons --}}
    @foreach ([16, 20, 29, 32, 40, 50, 57, 58, 60, 64, 72, 76, 80, 87, 100, 114, 120, 128, 144, 152, 167, 180, 192, 256, 512, 1024] as $size)
        <link rel="apple-touch-icon" sizes="{{ $size }}x{{ $size }}"
            href="{{ asset("pwa/icons/ios/{$size}.png") }}">
    @endforeach

    {{-- Apple Startup Images --}}
    @foreach ([192, 256, 512, 1024] as $size)
        <link href="{{ asset("pwa/icons/ios/{$size}.png") }}" sizes="{{ $size }}x{{ $size }}"
            rel="apple-touch-startup-image">
    @endforeach

    {{-- Tailwind + Font Awesome --}}
    {{-- <script src="https://cdn.tailwindcss.com"></script> --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>


<body x-data="{ sidebarOpen: false }" class="font-sans text-gray-800 bg-gray-50">
    <x-loader></x-loader>

    {{-- Header --}}
    <header x-data="{ open: false }"
        class="bg-gradient-to-r from-green-500 to-emerald-600 text-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <a href="{{ route('welcome') }}"
                    class="flex items-center gap-2 text-2xl font-bold tracking-tight hover:text-yellow-200 transition">
                    <img src="{{ asset('assets/images/logo_mow.webp') }}" alt="WaContacts Logo"
                        class="w-9 h-9 rounded-full shadow-md">
                    <span>WaContacts</span>
                </a>

                {{-- Desktop Nav --}}
                <nav class="hidden md:flex space-x-6 items-center font-medium">
                    @if (!request()->is('explore'))
                        <a href="{{ route('explore') }}" class="hover:text-yellow-200 transition">Explore</a>
                    @endif

                    @guest
                        <a href="{{ route('login') }}" class="hover:text-yellow-200 transition">Login</a>
                        <a href="{{ route('register') }}"
                            class="bg-white text-green-600 font-semibold px-4 py-2 rounded-full hover:bg-yellow-100 transition">Get
                            Started</a>
                    @endguest

                    <a href="{{ route('promotion.index') }}"
                        class="bg-white text-green-600 font-semibold px-4 py-2 rounded-full hover:bg-yellow-100 transition flex items-center gap-2">
                        <i class="fa-solid fa-bullhorn"></i> Create Promotion
                    </a>

                    @auth
                        <a href="{{ route('home') }}"
                            class="bg-green-600 text-white font-semibold px-4 py-2 rounded-full hover:bg-green-700/60 transition flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.25 12l8.954-8.955a1.125 1.125 0 011.592 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75" />
                            </svg>
                            Home
                        </a>
                    @endauth
                </nav>

                {{-- Mobile Menu --}}
                <button @click="open = !open"
                    class="md:hidden flex items-center justify-center w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 transition">
                    <i :class="open ? 'fas fa-times' : 'fas fa-bars'" class="text-lg"></i>
                </button>
            </div>

            <nav x-show="open" x-transition
                class="md:hidden bg-white text-gray-800 rounded-lg shadow-lg overflow-hidden border border-gray-100">
                <div class="flex flex-col divide-y divide-gray-200">
                    @if (!request()->is('explore'))
                        <a href="{{ route('explore') }}"
                            class="px-5 py-3 hover:bg-green-700/60 font-medium rounded-lg">
                            <i class="fas fa-compass text-green-500 mr-2"></i> Explore
                        </a>
                    @endif

                    @guest
                        <a href="{{ route('login') }}" class="hover:bg-green-700/60 transition rounded-lg">Login</a>
                        <a href="{{ route('register') }}"
                            class="bg-white text-green-600 font-semibold px-4 py-2 rounded-full hover:bg-green-700/60 transition rounded-lg">Get
                            Started</a>
                    @endguest

                    <a href="{{ route('promotion.index') }}"
                        class="bg-green-600 text-white font-semibold px-4 py-2 hover:bg-green-700/60 transition flex items-center gap-2 rounded-lg">
                        <i class="fa-solid fa-bullhorn"></i> Create Promotion
                    </a>

                    @auth
                        <a href="{{ route('home') }}"
                            class="bg-green-600 mt-2 text-white font-semibold px-4 py-2 hover:bg-green-700/60 transition flex items-center gap-2 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.25 12l8.954-8.955a1.125 1.125 0 011.592 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75" />
                            </svg>
                            Home
                        </a>
                    @endauth
                </div>
            </nav>
        </div>
    </header>

    {{-- Main Content --}}
    <main>
        <h1 class="sr-only">
            {{ $h1 ?? ($title ?? 'WaContacts – Grow Your Business on WhatsApp') }}
        </h1>


        {{ $slot }}
        <x-pwa-icons />
    </main>

    {{-- Footer --}}
    @hasSection('footer')
        @yield('footer')
    @else
        <footer class="bg-gray-900 text-gray-400 py-8 mt-10">
            <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-4 gap-6 text-center md:text-left">
                <div>
                    <h3 class="text-white font-semibold mb-2">WaContacts</h3>
                    <p class="text-sm">The easiest way to get discovered, grow visibility, and connect instantly
                        through WhatsApp.</p>
                </div>

                <div>
                    <h4 class="text-white font-semibold mb-2">Quick Links</h4>
                    <ul class="space-y-1 text-sm">
                        <li><a href="{{ route('explore') }}" class="hover:text-white">Explore</a></li>
                        <li><a href="{{ route('how-it-works') }}" class="hover:text-white">About</a></li>
                        <li><a href="/terms" class="hover:underline">Terms of Service</a></li>
                        <li><a href="/privacy" class="hover:underline">Privacy Policy</a></li>
                        <li><a href="https://wa.me/+234709837965" class="hover:underline">Contact Us</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-semibold mb-2">Contact</h4>
                    <p class="text-sm">hello@wacontacts.com</p>
                </div>

                <div>
                    <h3 class="text-white font-semibold mb-4">Get Started</h3>
                    <a href="{{ route('register') }}"
                        class="block bg-green-500 text-white px-4 py-2 rounded-lg mb-3 hover:bg-green-600">Join
                        Free</a>
                    <a href="{{ route('explore') }}"
                        class="block border-2 border-green-500 text-green-500 px-4 py-2 rounded-lg hover:bg-green-50">Explore</a>
                </div>
            </div>

            <div class="text-center text-xs mt-6">
                &copy; {{ date('Y') }} WaContacts. All rights reserved.
            </div>
        </footer>
    @endif
</body>

</html>



<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const loaderEl = document.querySelector('#page-loader');
        if (!loaderEl) return;

        function showLoader() {
            const alpineCtx = Alpine.$data(loaderEl);
            if (alpineCtx) alpineCtx.show = true;
            else loaderEl.classList.remove('hidden');
        }

        function hideLoader() {
            const alpineCtx = Alpine.$data(loaderEl);
            if (alpineCtx) alpineCtx.show = false;
            else loaderEl.classList.add('hidden');
        }

        // 🔗 Show loader when clicking normal <a> links
        document.querySelectorAll('a[href]').forEach(link => {
            link.addEventListener('click', e => {
                const href = link.getAttribute('href');
                if (
                    !href ||
                    href.startsWith('#') ||
                    href.startsWith('javascript:') ||
                    href.startsWith('mailto:') ||
                    href.startsWith('tel:')
                ) return;
                showLoader();
            });
        });

        // 🧾 Show loader on form submission
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', () => showLoader());
        });

        // ⚡ Hook into Livewire lifecycle
        document.addEventListener('livewire:load', () => {
            Livewire.hook('message.sent', () => showLoader());
            Livewire.hook('message.processed', () => hideLoader());
            Livewire.hook('message.failed', () => hideLoader());
        });

        // 🔙 Hide loader when returning via browser back/forward cache
        window.addEventListener('pageshow', event => {
            if (event.persisted) {
                hideLoader();
            }
        });

        // 🕒 Safety timeout fallback
        setTimeout(() => hideLoader(), 8000);
    });
</script>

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

</body>

</html>
