<x-guest-explore>

    {{-- Hero Section --}}
    <section class="bg-green-50 py-10">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center px-6 relative">

            {{-- Left Content --}}
            <div class="flex-1 space-y-6">
                <h1 class="text-4xl md:text-5xl font-bold leading-tight">
                    Grow Your Business & Connect Instantly via
                    <span class="text-green-500">WhatsApp 🚀</span>
                </h1>
                <p class="text-lg text-gray-600">
                    Join thousands of sellers and buyers, promote faster with WaPoints, and build lasting connections on
                    WhatsApp.
                </p>
                <div class="space-x-4">
                    <a href="{{ route('register') }}"
                        class="bg-green-500 text-white px-6 py-3 rounded-lg shadow hover:bg-green-600">
                        Get Started Free
                    </a>
                    <a href="{{ route('login') }}"
                        class="border-2 border-green-500 text-green-500 px-6 py-3 rounded-lg hover:bg-green-50">
                        Sign In
                    </a>
                </div>
            </div>

            {{-- Right Content (Hero Image + Overlays) --}}
            <div class="flex-1 mt-10 md:mt-0 flex justify-center relative">
                {{-- Hero Image --}}
                <div class="relative">
                    <img src="{{ asset('assets/images/hero.webp') }}" alt="Hero"
                        class="max-w-sm rounded-xl shadow-md">

                    {{-- Overlay: Follow Our Channel (top right of image) --}}
                    <div
                        class="absolute -top-8 right-1 w-[220px] bg-white/10 backdrop-blur-sm rounded-xl p-4 flex flex-col gap-2 shadow-lg">
                        <h3 class="text-black-800 text-sm font-semibold">Follow Our Channel 📢</h3>
                        <p class="text-gray-600 text-xs">Stay updated with WaContacts news and promotions.</p>
                        <a href="https://whatsapp.com/channel/0029VbBnBAI0LKZEMRWHGt3L" target="_blank"
                            class="bg-green-500 text-white px-3 py-2 rounded-md hover:bg-green-600 text-xs text-center"><i
                                class="fab fa-whatsapp mr-2"></i>
                            Follow Channel
                        </a>
                    </div>

                    {{-- Overlay: Join Our Group (bottom left of image) --}}
                    <div
                        class="absolute -bottom-12 left-1 w-[220px] bg-white/10 backdrop-blur-sm rounded-xl p-4 flex flex-col gap-2 shadow-lg">
                        <h3 class="text-black-800 text-sm font-semibold">Join Our Group 🚀</h3>
                        <p class="text-gray-600 text-xs">Be part of the WaContacts community and connect with sellers &
                            buyers.</p>
                        <a href="https://chat.whatsapp.com/Ho3dx1Jlpx09TbxANuCaH8" target="_blank"
                            class="bg-green-500 text-white px-3 py-2 rounded-md hover:bg-green-600 text-xs text-center"><i
                                class="fab fa-whatsapp mr-2"></i>
                            Join Group
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Why WaContacts --}}
    <section class="max-w-7xl mx-auto py-16 px-6" id="categories">
        <h2 class="text-3xl font-bold text-center mb-12">Why WaContacts</h2>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white shadow rounded-xl p-6 text-center">
                <h3 class="text-xl font-semibold mb-2">🔥 Boost Your Reach</h3>
                <p class="text-gray-600">Get seen by thousands instantly.</p>
            </div>
            <div
                class="bg-white shadow rounded-xl p-6 text-center transition transform hover:scale-105 hover:shadow-lg duration-300">
                <h3 class="text-xl font-semibold mb-2">💬 WhatsApp-First</h3>
                <p class="text-gray-600 mb-4">Direct chat with buyers & sellers.</p>

                <!-- ✨ Explore Button with Animation -->
                <a href="{{ route('explore') }}"
                    class="inline-flex items-center justify-center px-6 py-2 text-white font-semibold rounded-full
              bg-gradient-to-r from-green-500 to-emerald-600 shadow-md hover:shadow-lg hover:from-green-600 hover:to-emerald-700
              transition-all duration-300 animate-bounce hover:animate-none">
                    <i class="fas fa-compass mr-2"></i> Explore Now
                </a>
            </div>

            <div class="bg-white shadow rounded-xl p-6 text-center">
                <h3 class="text-xl font-semibold mb-2">💰 Earn WaPoints</h3>
                <p class="text-gray-600">Promote faster by messaging & engaging.</p>
            </div>
        </div>
    </section>

    {{-- Featured Sellers (Locked Preview) --}}
    <section id="preview" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-6">

            {{-- Section Heading --}}
            <div class="text-center max-w-3xl mx-auto mb-12">
                <span
                    class="inline-block text-xs font-semibold tracking-wide uppercase text-green-600 bg-green-50 px-3 py-1 rounded-full mb-3">
                    Preview
                </span>
                <h2 class="text-3xl md:text-4xl font-bold">
                    Sign up to explore <span class="text-green-500">10,000+ sellers</span> & promotions
                </h2>
                <p class="mt-3 text-gray-600">
                    Unlock full profiles, WhatsApp contacts, and promotions. Earn WaPoints as you connect.
                </p>
                <div class="mt-6">
                    <a href="{{ route('register') }}"
                        class="inline-flex items-center justify-center rounded-lg bg-green-500 text-white px-6 py-3 font-semibold hover:bg-green-600">
                        Get Started Free
                    </a>
                </div>
            </div>


            {{-- Preview Grid --}}
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($preview['promotions'] as $seller)
                    <article
                        class="relative bg-white rounded-2xl shadow hover:shadow-lg transition overflow-hidden group">

                        {{-- Card media --}}
                        <div class="aspect-[16/10] w-full overflow-hidden">
                            <img src="{{ asset($seller->image) }}" alt="{{ $seller->name }}"
                                class="w-full h-full object-cover group-hover:scale-[1.03] transition" />
                        </div>

                        {{-- Card content --}}
                        <div class="p-4">
                            <div class="flex items-center justify-between">
                                <h3 class="font-semibold text-lg text-gray-900">{{ $seller->name }}</h3>
                                <span class="text-xs px-2 py-1 rounded-full bg-gray-100 text-gray-600">
                                    {{ $seller['category'] ?? 'Category' }}
                                </span>
                            </div>
                            <p class="mt-2 text-sm text-gray-500">
                                {{ Str::limit($seller->description, 150) }}
                            </p>
                        </div>

                        {{-- Lock Overlay for Guests --}}
                        @guest
                            <div
                                class="absolute inset-0 bg-white/70 backdrop-blur-sm flex flex-col items-center justify-center text-center p-6">
                                <div class="text-3xl mb-2">🔒</div>
                                <p class="font-semibold text-gray-800">Sign up to view details & chat on WhatsApp</p>
                                <p class="text-sm text-gray-600 mb-4">Join free to unlock full profiles & promotions</p>
                                <a href="{{ route('register') }}"
                                    class="inline-flex items-center justify-center rounded-lg bg-green-500 text-white px-4 py-2 font-semibold hover:bg-green-600">
                                    Join Free
                                </a>
                            </div>
                        @endguest
                    </article>
                @endforeach
            </div>

            {{-- CTA below grid --}}
            <div class="text-center mt-10">
                <a href="{{ route('explore') }}"
                    class="inline-flex items-center justify-center rounded-lg border-2 border-green-500 text-green-600 px-6 py-3 font-semibold hover:bg-green-50">
                    Explore Free
                </a>
            </div>
        </div>
    </section>



    {{-- Trust Section --}}
    <section class="bg-gray-50 py-16">
        <div class="max-w-7xl mx-auto grid md:grid-cols-4 gap-8 text-center">
            <div>
                <h2 class="text-3xl font-bold text-green-500 count-up" data-target="{{ 10000 + $stats['users'] }}">0
                </h2>
                <p class="text-gray-600">Active Users</p>

            </div>
            <div>
                <h2 class="text-3xl font-bold text-green-500 count-up" data-target="50000">0</h2>
                <p class="text-gray-600">WhatsApp Connections</p>
            </div>
            <div>
                <h2 class="text-3xl font-bold text-green-500 count-up" data-target="{{ 2500 + $stats['promotions'] }}">
                    0</h2>
                <p class="text-gray-600">Live Promotions</p>
            </div>
            <div>
                <h2 class="text-3xl font-bold text-green-500 count-up" data-target="25">0</h2>
                <p class="text-gray-600">Countries</p>
            </div>
        </div>
    </section>

    {{-- Count-Up Script --}}
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const counters = document.querySelectorAll(".count-up");
            const speed = 200; // smaller = faster

            counters.forEach(counter => {
                const updateCount = () => {
                    const target = +counter.getAttribute("data-target");
                    const count = +counter.innerText;

                    const increment = Math.ceil(target / speed);

                    if (count < target) {
                        counter.innerText = count + increment;
                        setTimeout(updateCount, 30);
                    } else {
                        counter.innerText = target.toLocaleString() + "+"; // add plus sign at the end
                    }
                };

                // Trigger animation when section enters viewport
                const observer = new IntersectionObserver((entries) => {
                    if (entries[0].isIntersecting) {
                        updateCount();
                        observer.disconnect(); // run only once
                    }
                }, {
                    threshold: 0.3
                });

                observer.observe(counter);
            });
        });
    </script>


    {{-- How It Works --}}
    <section id="how-it-works" class="max-w-7xl mx-auto py-16 px-6">
        <h2 class="text-3xl font-bold text-center mb-12">How It Works</h2>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white shadow rounded-xl p-6 text-center">
                <h3 class="text-xl font-semibold mb-2">1. Sign Up Free</h3>
                <p class="text-gray-600">Create your WaContacts account in seconds.</p>
            </div>
            <div class="bg-white shadow rounded-xl p-6 text-center">
                <h3 class="text-xl font-semibold mb-2">2. Browse or Promote</h3>
                <p class="text-gray-600">Explore sellers or create your own promotion.</p>
            </div>
            <div class="bg-white shadow rounded-xl p-6 text-center">
                <h3 class="text-xl font-semibold mb-2">3. Chat & Earn</h3>
                <p class="text-gray-600">Connect on WhatsApp & earn WaPoints.</p>
            </div>
        </div>
    </section>
</x-guest-explore>
