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

    {{-- 🌍 MAIN CONTENT --}}
    <main class="flex-1">

        {{-- Header --}}
        <header class="bg-white border-b px-4 py-3 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = true" class="md:hidden text-emerald-600 text-xl">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="text-xl font-semibold text-gray-800">
                    Explore WhatsApp Businesses
                </h1>
            </div>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('promotion.save') }}"
                       class="flex items-center gap-2 text-sm bg-emerald-100 text-emerald-700 px-3 py-2 rounded-lg hover:bg-emerald-200">
                        <i class="fas fa-bookmark"></i>
                        <span class="hidden sm:inline">Saved</span>
                    </a>
                @endauth

                <form method="GET" action="{{ route('explore') }}" class="hidden sm:flex gap-2">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search businesses..."
                        class="border rounded-lg px-3 py-2 w-64"
                    >
                    <button class="bg-emerald-600 text-white px-4 rounded-lg">
                        Search
                    </button>
                </form>
            </div>
        </header>

        {{-- Filters --}}
        <section class="bg-white px-4 py-3 border-b flex flex-wrap gap-3 items-center text-sm">
            <form method="GET" action="{{ route('explore') }}" class="flex gap-2 items-center">
                <select name="location" onchange="this.form.submit()" class="border rounded-lg px-2 py-1">
                    <option value="">All Locations</option>
                    @foreach($locations as $loc)
                        <option value="{{ $loc->state }}" {{ request('location') == $loc->state ? 'selected' : '' }}>
                            {{ $loc->state }}
                        </option>
                    @endforeach
                </select>

                <select name="sort" onchange="this.form.submit()" class="border rounded-lg px-2 py-1">
                    <option value="recent">Most Recent</option>
                    <option value="featured">Featured</option>
                    <option value="verified">Verified</option>
                </select>
            </form>
        </section>

        {{-- 🧾 PROMOTIONS GRID --}}
        <section class="p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

            @forelse($promotions as $promotion)
                <article class="bg-white rounded-xl border shadow-sm hover:shadow-md overflow-hidden relative">

                    {{-- Image --}}
                    <a href="{{ route('showPromotion', $promotion->slug) }}" class="block relative h-48">
                        <img
                            src="{{ asset('public/'.$promotion->image) }}"
                            alt="{{ $promotion->name }}"
                            loading="lazy"
                            class="w-full h-full object-cover"
                        >

                        {{-- Small badges --}}
                        <div class="absolute top-2 right-2 flex flex-col gap-1 text-[10px] font-semibold">
                            @if($promotion->featured)
                                <span class="bg-yellow-400 px-2 py-0.5 rounded">Featured</span>
                            @endif
                            @if($promotion->verified)
                                <span class="bg-emerald-600 text-white px-2 py-0.5 rounded"><i class="fa-regular fa-star"></i>Verified</span>
                            @endif
                        </div>
                    </a>

                    {{-- Content --}}
                    <div class="p-4 space-y-2">
                        <h2 class="font-semibold text-sm text-gray-800 truncate">
                            {{ $promotion->name }}
                        </h2>

                        <p class="text-xs text-gray-500 line-clamp-2">
                            {{ $promotion->description }}
                        </p>

                        <div class="flex justify-between items-center text-xs">
                            <span class="text-gray-400">
                                <i class="fas fa-map-marker-alt mr-1"></i>
                                {{ $promotion->state ?? '—' }}
                            </span>

                            <a href="{{ route('showPromotion', $promotion->slug) }}"
                               class="text-emerald-600 hover:underline">
                                View
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <p class="col-span-full text-center text-gray-500">
                    No listings found.
                </p>
            @endforelse
        </section>

        {{-- Pagination --}}
        <div class="px-6 py-4">
            {{ $promotions->links() }}
        </div>

    </main>
</div>

</x-guest-explore>
