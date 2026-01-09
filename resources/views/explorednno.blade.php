<x-guest-explore
    :title="'Explore Businesses on WhatsApp | WaContacts'"
    :metaDescription="'Discover verified businesses, services, and communities on WhatsApp. Browse categories, locations, and connect instantly.'"
>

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

    {{-- 📂 CATEGORY SIDEBAR --}}
    <aside
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        class="fixed md:relative z-30 w-72 bg-white border-r shadow-lg transform transition-transform duration-300 md:translate-x-0"
    >
        <div class="flex justify-between items-center px-5 py-4 bg-emerald-600 text-white">
            <h2 class="font-semibold text-lg">Categories</h2>
            <button @click="sidebarOpen = false" class="md:hidden">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <nav class="p-4 space-y-2 overflow-y-auto">
            <a href="{{ route('explore') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-emerald-50 font-medium">
                <i class="fas fa-layer-group text-emerald-600"></i>
                All Categories
            </a>

            @foreach($categories as $category)
                <a href="{{ route('category.show', $category->slug) }}"
                   class="flex justify-between items-center px-3 py-2 rounded-lg hover:bg-emerald-50">
                    <span class="flex items-center gap-2">
                        <i class="{{ $category->icon ?? 'fas fa-tag' }} text-emerald-600"></i>
                        {{ $category->name }}
                    </span>
                    @if($category->promotions_count)
                        <span class="text-xs bg-emerald-100 text-emerald-700 px-2 rounded-full">
                            {{ $category->promotions_count }}
                        </span>
                    @endif
                </a>
            @endforeach
        </nav>
    </aside>

    {{-- Mobile overlay --}}
    <div
        x-show="sidebarOpen"
        @click="sidebarOpen = false"
        class="fixed inset-0 bg-black/40 z-20 md:hidden"
    ></div>

<div
    x-data="{
        imagePreview: null,
        contact: null,
        guestModal: false,
        saved: @json(auth()->check() ? auth()->user()->savedPromotions->pluck('id') : [])
    }"
    class="min-h-screen bg-gray-50"
>
<div class="bg-white border-b px-4 py-3 flex justify-between items-center">
    <div class="flex items-center gap-3">
        <!-- Mobile toggle -->
        <button
            @click="sidebarOpen = true"
            class="md:hidden bg-emerald-100 text-emerald-700 p-2 rounded-lg"
        >
            <i class="fas fa-bars"></i>
        </button>

        <h1 class="text-xl font-semibold text-gray-800">Explore WhatsApp Businesses</h1>
    </div>

    <div class="flex items-center gap-3">
        @auth
        <!-- Saved promotions -->
        <a
            href="{{ route('promotion.saved') }}"
            class="flex items-center gap-2 text-sm bg-emerald-100 text-emerald-700 px-3 py-2 rounded-lg hover:bg-emerald-200"
        >
            <i class="fas fa-bookmark"></i>
            <span class="hidden sm:inline">Saved</span>
        </a>
        @endauth

        <form method="GET" action="{{ route('explore') }}" class="hidden sm:flex gap-2">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search listings…"
                class="border rounded-lg px-3 py-2 w-64"
            >
            <button class="bg-emerald-600 text-white px-4 rounded-lg">Search</button>
        </form>
    </div>
</div>


{{-- FILTERS (CRAWLABLE) --}}
<div class="bg-white px-4 py-3 border-b flex flex-wrap gap-3">
    <a href="{{ route('explore') }}"
       class="text-sm px-3 py-1 rounded-lg {{ request()->query() ? 'bg-gray-100' : 'bg-emerald-100 text-emerald-700' }}">
        All
    </a>

    @foreach($locations as $loc)
        <a href="{{ route('explore', array_merge(request()->except('page'), ['location' => $loc->state])) }}"
           class="text-sm px-3 py-1 rounded-lg
           {{ request('location') === $loc->state ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100' }}">
            {{ $loc->state }}
        </a>
    @endforeach
</div>

{{-- GRID --}}
<div class="p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

@forelse($promotions as $promotion)
<article class="bg-white border rounded-xl shadow-sm hover:shadow-md transition overflow-hidden relative">

    {{-- IMAGE --}}
    <div class="relative h-48 overflow-hidden">
        <img
            src="{{ asset('public/'.$promotion->image) }}"
            alt="{{ $promotion->name }}"
            loading="lazy"
            width="400"
            height="300"
            class="w-full h-full object-cover"
        >
        {{-- BADGES --}}
<div class="absolute top-2 right-2 flex flex-col gap-1 text-[10px] font-semibold">

    @if($promotion->is_featured ?? false)
        <span class="bg-yellow-400 text-black px-2 py-0.5 rounded">
            Featured
        </span>
    @endif

    @if($promotion->is_verified ?? false)
        <span class="bg-emerald-600 text-white px-2 py-0.5 rounded">
            <i class="fa-regular fa-star"></i>Verified
        </span>
    @endif

</div>


        {{-- PREVIEW --}}
        <button
            @click="imagePreview='{{ asset('public/'.$promotion->image) }}'"
            class="absolute bottom-2 left-2 bg-black/60 text-white p-2 rounded-full"
        >
            <i class="fas fa-eye"></i>
        </button>

        {{-- SAVE --}}
        <button
    @click.prevent="
        @guest
            guestModal = true
        @else
            fetch('{{ route('promotion.save') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    promotion_id: {{ $promotion->id }}
                })
            })
            .then(res => {
                if (!res.ok) throw new Error('Request failed')
                return res.json()
            })
            .then(data => {
                if (data.saved) {
                    if (!saved.includes(data.promotion_id)) {
                        saved.push(data.promotion_id)
                    }
                } else {
                    saved = saved.filter(id => id !== data.promotion_id)
                }
            })
            .catch(() => {
                alert('Unable to save listing. Please try again.')
            })
        @endguest
    "
    class="absolute bottom-2 right-2 bg-white p-2 rounded-full shadow"
    title="Save listing"
>
    <i
        class="fas fa-bookmark"
        :class="saved.includes({{ $promotion->id }})
            ? 'text-emerald-600'
            : 'text-gray-400'"
    ></i>
</button>

    </div>

    {{-- CONTENT --}}
    <div class="p-4 space-y-2">
        <h2 class="font-semibold text-gray-800 text-sm truncate">
            <a href="{{ route('showPromotion', $promotion->slug) }}" class="hover:underline">
                {{ $promotion->name }}
            </a>
        </h2>

        <p class="text-xs text-gray-500 line-clamp-2">
            {{ $promotion->description }}
        </p>

        <div class="flex justify-between items-center pt-2">
            <a
                href="{{ route('showPromotion', $promotion->slug) }}"
                class="text-sm text-emerald-600 font-medium"
            >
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
                            image: '{{ asset('public/'.$promotion->image) }}'
                        }
                    @endguest
                "
                class="bg-emerald-600 text-white text-xs px-3 py-1.5 rounded-md"
            >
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
<div class="fixed inset-0 z-50 bg-black/70 flex items-center justify-center" @click.self="imagePreview=null">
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
            <a href="{{ route('register') }}" class="bg-emerald-600 text-white px-4 py-2 rounded">Sign Up</a>
        </div>
    </div>
</div>
</template>

{{-- CONTACT MODAL --}}
<template x-if="contact">
<div class="fixed inset-0 z-50 bg-black/60 flex items-center justify-center">
    <div class="bg-white rounded-xl p-6 w-11/12 max-w-md">
        <h3 class="font-semibold mb-3" x-text="contact.name"></h3>
        <a
            :href="'https://wa.me/' + contact.phone"
            target="_blank"
            class="bg-emerald-600 text-white px-4 py-2 rounded-lg inline-flex items-center"
        >
            <i class="fab fa-whatsapp mr-2"></i> Open WhatsApp
        </a>
        <button @click="contact=null" class="ml-3 text-sm text-gray-500">Close</button>
    </div>
</div>
</template>

</div>
</x-guest-explore>
