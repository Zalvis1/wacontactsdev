@php
    /**
     * SEO-safe category metadata
     */
$seoTitle = html_entity_decode($category->name, ENT_QUOTES, 'UTF-8')
    . ' on WhatsApp | Browse Listings – WaContacts';
    $seoDescription = 'Browse verified ' . $category->name . ' listings on WhatsApp. Discover featured promotions, trusted businesses, and direct chat access.';
    $seoImage = $category->image
        ? asset('public/'.$category->image)
        : asset('assets/images/logo_mow.webp');
@endphp

<x-guest-explore
    :title="$seoTitle"
    :metaDescription="$seoDescription"
    :metaImage="$seoImage"
>

<div x-data="{ sidebarOpen:false }" class="flex min-h-screen bg-gray-50">

    {{-- ================= SIDEBAR ================= --}}
    <x-category-sidebar
    :categories="$categories"
    :active-category="$category->id"
/>


    {{-- ================= MAIN CONTENT ================= --}}
    <div class="flex-1 flex flex-col">

        {{-- ===== HEADER ===== --}}
        <div class="bg-white border-b shadow-sm px-4 py-3 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen=true" class="md:hidden text-xl text-gray-600">
                    <i class="fas fa-bars"></i>
                </button>

                {{-- SEO H1 --}}
                <h1 class="text-xl font-semibold text-gray-800">
                    {{ $category->name }}
                </h1>
            </div>

            {{-- SEARCH (keeps category context) --}}
            <form method="GET"
                  action="{{ route('category.show', $category->slug) }}"
                  class="hidden sm:flex items-center gap-2">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search {{ $category->name }}..."
                    class="border border-gray-300 rounded-lg px-3 py-2 w-64 focus:ring-2 focus:ring-emerald-500 focus:outline-none"
                >
                <button class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg">
                    Search
                </button>
            </form>
        </div>

        {{-- ===== FILTERS ===== --}}
        <div class="bg-white px-4 py-3 border-b">
            <form method="GET"
                  action="{{ route('category.show', $category->slug) }}"
                  class="flex flex-wrap items-center gap-2 text-sm text-gray-600">

                <span class="font-medium">Filters:</span>

                {{-- Location --}}
                <select name="location"
                        onchange="this.form.submit()"
                        class="border rounded-lg px-2 py-1">
                    <option value="">All Locations</option>
                    @foreach ($locations as $loc)
                        <option value="{{ $loc->state }}"
                            {{ request('location') === $loc->state ? 'selected' : '' }}>
                            {{ $loc->state }}
                        </option>
                    @endforeach
                </select>

                {{-- Sort --}}
                <select name="sort"
                        onchange="this.form.submit()"
                        class="border rounded-lg px-2 py-1">
                    <option value="recent" {{ request('sort') === 'recent' ? 'selected' : '' }}>Most Recent</option>
                    <option value="featured" {{ request('sort') === 'featured' ? 'selected' : '' }}>Featured</option>
                    <option value="verified" {{ request('sort') === 'verified' ? 'selected' : '' }}>Verified</option>
                </select>

            </form>
        </div>

        {{-- ===== PROMOTIONS GRID ===== --}}
        <div class="p-6">
            @if ($promotions->count())
                {{-- Reuse SAME cards as explore --}}
                @include('partials.explore-cards', [
                    'promotions' => $promotions
                ])
            @else
                <div class="text-center py-16 text-gray-500">
                    No listings found in {{ $category->name }}.
                </div>
            @endif
        </div>

        {{-- ===== PAGINATION ===== --}}
        <div class="px-6 py-4">
            {{ $promotions->withQueryString()->links() }}
        </div>

    </div>
</div>

{{-- ===== SEO: ItemList Schema ===== --}}
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ItemList",
  "name": "{{ $category->name }} Listings",
  "itemListElement": [
    @foreach ($promotions as $index => $promotion)
    {
      "@type": "ListItem",
      "position": {{ $index + 1 }},
      "url": "{{ route('showPromotion', $promotion->slug) }}"
    }@if(!$loop->last),@endif
    @endforeach
  ]
}
</script>

</x-guest-explore>
