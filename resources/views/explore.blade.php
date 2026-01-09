<x-guest-explore :title="'Explore Businesses on WhatsApp | WaContacts'" :metaDescription="'Discover verified businesses, services, and communities on WhatsApp. Browse categories, locations, and connect instantly.'">

    {{-- 🔎 SEO: ItemList Schema --}}
    <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ItemList",
  "itemListElement": [
    @foreach($promotions as $index => $promotion)
    {
      "@type": "ListItem",
      "position": {{ $index + 1 }},
      "url": "{{ route('showPromotion', $promotion->slug) }}",
      "name": "{{ $promotion->name }}"
    }@if(!$loop->last),@endif
    @endforeach
  ]
}
</script>

    <div x-data="{ sidebarOpen: false }" class="min-h-screen bg-gray-50 flex">

        {{-- ✅ CATEGORY SIDEBAR COMPONENT (UNCHANGED LOGIC) --}}
        <x-category-sidebar :categories="$categories" />

        {{-- Mobile overlay --}}
        <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-black/40 z-20 md:hidden"></div>

        {{-- MAIN CONTENT --}}
        <div x-data="{
            imagePreview: null,
            contact: null,
            guestModal: false,
            saved: @json(auth()->check() ? auth()->user()->savedPromotions->pluck('id') : [])
        }" class="flex-1">

            {{-- HEADER --}}
<div
    x-data="{ searchOpen: false }"
    class="bg-white border-b px-4 py-3 relative">

    <div class="flex justify-between items-center">

        {{-- LEFT --}}
        <div class="flex items-center gap-3">
            <button
                @click="sidebarOpen = true"
                class="md:hidden bg-emerald-100 text-emerald-700 p-2 rounded-lg">
                <i class="fas fa-bars"></i>
            </button>

            <h1 class="text-xl font-semibold text-gray-800">
                Explore WhatsApp Businesses
            </h1>
        </div>

        {{-- RIGHT --}}
        <div class="flex items-center gap-3">

            {{-- Saved --}}
            @auth
                <a href="{{ route('promotion.saved') }}"
                    class="flex items-center gap-2 text-sm bg-emerald-100 text-emerald-700 px-3 py-2 rounded-lg hover:bg-emerald-200">
                    <i class="fas fa-bookmark"></i>
                    <span class="hidden sm:inline">Saved</span>
                </a>
            @endauth

            {{-- DESKTOP SEARCH --}}
            <form method="GET" action="{{ route('explore') }}" class="hidden sm:flex gap-2">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search listings…"
                    class="border rounded-lg px-3 py-2 w-64 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                <button class="bg-emerald-600 text-white px-4 rounded-lg">
                    Search
                </button>
            </form>

            {{-- MOBILE SEARCH ICON --}}
            <button
                @click="searchOpen = !searchOpen"
                class="sm:hidden text-gray-600 hover:text-emerald-600 text-lg"
                aria-label="Search">
                <i class="fas fa-search"></i>
            </button>

        </div>
    </div>

    {{-- MOBILE SEARCH DROPDOWN --}}
    <div
        x-show="searchOpen"
        x-transition
        @click.away="searchOpen = false"
        class="absolute left-0 right-0 top-full bg-white border-t border-gray-200 shadow-md sm:hidden z-40">

        <form action="{{ route('explore') }}" method="GET" class="flex gap-2 p-3">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search listings…"
                class="flex-1 border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:outline-none">

            <button
                class="bg-gradient-to-r from-green-500 to-emerald-600 text-white px-4 py-2 rounded-lg">
                <i class="fas fa-search"></i>
            </button>
        </form>
    </div>

</div>

{{-- FILTERS --}}
<div class="bg-white px-4 py-3 border-b flex flex-wrap gap-3">
    <a href="{{ route('explore') }}"
        class="text-sm px-3 py-1 rounded-lg
        {{ request()->query() ? 'bg-gray-100' : 'bg-emerald-100 text-emerald-700' }}">
        All
    </a>

    @foreach ($locations as $loc)
        <a
            href="{{ route('explore', array_merge(request()->except('page'), ['location' => $loc->state])) }}"
            class="text-sm px-3 py-1 rounded-lg
            {{ request('location') === $loc->state
                ? 'bg-emerald-100 text-emerald-700'
                : 'bg-gray-100' }}">
            {{ $loc->state }}
        </a>
    @endforeach
</div>


            {{-- GRID --}}
            <div class="p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

                @forelse($promotions as $promotion)
                    <article
                        class="bg-white border rounded-xl shadow-sm hover:shadow-md transition overflow-hidden relative">
                        {{-- IMAGE WRAPPER --}}
                        <div class="relative h-48 overflow-hidden">

                            {{-- IMAGE LINK (SEO + CTR) --}}
                            <a href="{{ route('showPromotion', $promotion->slug) }}" class="block h-full"
                                aria-label="View {{ $promotion->name }}">
                                <img src="{{ asset('public/' . $promotion->image) }}" alt="{{ $promotion->name }}"
                                    loading="lazy" width="400" height="300" class="w-full h-full object-cover">
                                {{-- Small badges --}}
                                <div class="absolute top-2 right-2 flex flex-col gap-1 text-[10px] font-semibold">
                                    @if ($promotion->featured)
                                        <span class="bg-yellow-400 px-2 py-0.5 rounded">Featured</span>
                                    @endif
                                    @if ($promotion->verified)
                                        <span class="bg-emerald-600 text-white px-2 py-0.5 rounded"><i
                                                class="fa-regular fa-star"></i>Verified</span>
                                    @endif
                                </div>
                            </a>

                            {{-- IMAGE ACTION ICONS --}}
                            <div class="absolute bottom-2 left-2 right-2 flex justify-between z-10">

                                {{-- PREVIEW --}}
                                <button type="button"
                                    @click.stop="imagePreview='{{ asset('public/' . $promotion->image) }}'"
                                    class="bg-black/60 text-white p-1.5 rounded-full text-xs hover:bg-black/80"
                                    aria-label="Preview image">
                                    <i class="fas fa-eye"></i>
                                </button>

                                {{-- SAVE --}}
                                <button type="button"
                                    @click.stop="
                @guest guestModal=true
                @else
                    fetch('{{ route('promotion.save') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({ promotion_id: {{ $promotion->id }} })
                    }).then(() => {
                        saved.includes({{ $promotion->id }})
                            ? saved = saved.filter(id => id !== {{ $promotion->id }})
                            : saved.push({{ $promotion->id }})
                    }) @endguest
            "
                                    class="bg-white p-1.5 rounded-full shadow text-xs hover:bg-gray-100"
                                    title="Save listing">
                                    <i class="fas fa-bookmark"
                                        :class="saved.includes({{ $promotion->id }}) ? 'text-emerald-600' : 'text-gray-400'"></i>
                                </button>
                            </div>

                        </div>


                        {{-- CONTENT --}}
                        <div class="p-4 space-y-2">

                            <!-- Meta row: Price + Location -->
<div class="flex items-center justify-between text-xs text-gray-500 mb-1">
    <!-- Price -->
    <span class="font-medium text-green-600">
        {{ $promotion->price ? '₦' . number_format($promotion->price) : 'Contact for price' }}
    </span>

    <!-- Location -->
    @if($promotion->state)
        <span class="flex items-center gap-1 truncate max-w-[60%]">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 11c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 21s-6-5.686-6-10a6 6 0 1112 0c0 4.314-6 10-6 10z" />
            </svg>
            {{ $promotion->state }}
        </span>
    @endif
</div>

<!-- Listing Title -->
<h2 class="font-semibold text-gray-800 text-sm truncate">
    <a href="{{ route('showPromotion', $promotion->slug) }}" class="hover:underline">
        {{ $promotion->name }}
    </a>
</h2>


                            <p class="text-xs text-gray-500 line-clamp-2">
                                {{ $promotion->description }}
                            </p>

                            <div class="flex justify-between items-center pt-2">
                                <a href="{{ route('showPromotion', $promotion->slug) }}"
                                    class="text-sm text-emerald-600 font-medium">
                                    View
                                </a>

                                <button
                                    @click="
                                    @guest guestModal=true
                                    @else
                                        contact = {
                                            id: {{ $promotion->id }},
                                            name: '{{ $promotion->name }}',
                                            phone: '{{ $promotion->phone }}',
                                            image: '{{ asset('public/' . $promotion->image) }}'
                                        } @endguest
                                "
                                    class="bg-emerald-600 text-white text-xs px-3 py-1.5 rounded-md">
                                    <i class="fab fa-whatsapp mr-1"></i> Chat
                                </button>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full text-center py-12 text-gray-500">
                        No listings found.
                    </div>
                @endforelse
            </div>

            {{-- PAGINATION --}}
            <div class="px-6 py-4">
                {{ $promotions->withQueryString()->links() }}
            </div>

            {{-- IMAGE MODAL --}}
            <template x-if="imagePreview">
                <div class="fixed inset-0 z-50 bg-black/70 flex items-center justify-center"
                    @click.self="imagePreview=null">
                    <img :src="imagePreview" class="max-h-[90vh] rounded-lg">
                </div>
            </template>

            {{-- GUEST MODAL --}}
            <template x-if="guestModal">
                <div class="fixed inset-0 z-50 bg-black/60 flex items-center justify-center">
                    <div class="bg-white rounded-lg p-6 text-center w-11/12 max-w-sm">
                        <h3 class="font-semibold mb-2">Sign up required</h3>
                        <p class="text-sm text-gray-500 mb-4">Create an account to chat or save listings.</p>
                        <div class="flex justify-center gap-3">
                            <button @click="guestModal=false" class="border px-4 py-2 rounded">Cancel</button>
                            <a href="{{ route('register') }}" class="bg-emerald-600 text-white px-4 py-2 rounded">Sign
                                Up</a>
                        </div>
                    </div>
                </div>
            </template>

            {{-- CONTACT MODAL --}}
<template x-if="contact">
    <div class="fixed inset-0 z-50 bg-black/60 flex items-center justify-center"
        @click.self="contact = null">

        <div class="bg-white rounded-xl p-6 w-11/12 max-w-md space-y-4">

            {{-- Header --}}
            <div class="flex items-center gap-3">
                <img :src="contact.image" alt="" class="w-12 h-12 rounded-full object-cover">
                <div>
                    <h3 class="font-semibold text-gray-800" x-text="contact.name"></h3>
                    <p class="text-sm text-gray-500">WhatsApp Contact</p>
                </div>
            </div>

            {{-- Preset Messages --}}
            <div class="flex flex-wrap gap-2">
                <button type="button"
                    @click="contact.message = 'Hi, I found your listing on WaContacts 👋'"
                    class="text-xs px-3 py-1 rounded-full bg-gray-100 hover:bg-emerald-100 text-gray-700">
                    👋 Say Hi
                </button>

                <button type="button"
                    @click="contact.message = 'Hello, is this still available?'"
                    class="text-xs px-3 py-1 rounded-full bg-gray-100 hover:bg-emerald-100 text-gray-700">
                    📦 Availability
                </button>

                <button type="button"
                    @click="contact.message = 'Hi, I’d like to know your pricing details.'"
                    class="text-xs px-3 py-1 rounded-full bg-gray-100 hover:bg-emerald-100 text-gray-700">
                    💰 Pricing
                </button>

                <button type="button"
                    @click="contact.message = 'Hello, I’m interested and would like more details.'"
                    class="text-xs px-3 py-1 rounded-full bg-gray-100 hover:bg-emerald-100 text-gray-700">
                    ℹ️ More Info
                </button>
            </div>

            {{-- Message Input --}}
            <div>
                <label class="text-sm font-medium text-gray-700">Message</label>
                <input
                    type="text"
                    x-model="contact.message"
                    class="w-full border border-gray-300 rounded-lg text-sm p-2 mt-1 focus:ring-2 focus:ring-emerald-500"
                    placeholder="Type your message..."
                >
            </div>

            {{-- Actions --}}
            <div class="flex justify-between items-center pt-3">

                {{-- WhatsApp --}}
                <a
                    :href="
                        'https://wa.me/' + contact.phone +
                        '?text=' +
                        encodeURIComponent(
                            (
                                contact.message && contact.message.trim().length
                                    ? contact.message
                                    : 'Hi from WaContacts, I need more info!'
                            )
                            + '\n\nListing: ' + contact.url
                        )
                    "
                    target="_blank"
                    class="bg-emerald-600 text-white px-4 py-2 rounded-lg inline-flex items-center gap-2 hover:bg-emerald-700"
                >
                    <i class="fab fa-whatsapp"></i>
                    Open WhatsApp
                </a>

                {{-- Close --}}
                <button type="button"
                    @click="contact = null"
                    class="text-sm text-gray-500 hover:text-gray-700">
                    Close
                </button>

            </div>
        </div>
    </div>
</template>



        </div>
    </div>

</x-guest-explore>
