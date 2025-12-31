<x-guest-explore
    :title="$promotion->name . ' on WhatsApp – ' . ($promotion->category->name ?? 'Business') . ' | WaContacts'"
    :metaDescription="Str::limit(strip_tags($promotion->description), 155)"
    :metaImage="asset('public/'.$promotion->image) ?? asset('assets/images/logo_mow.webp')"
>

{{-- ✅ Structured Data: LocalBusiness --}}
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "LocalBusiness",
  "name": "{{ $promotion->name }}",
  "image": "{{ asset('public/'.$promotion->image) }}",
  "description": "{{ Str::limit(strip_tags($promotion->description), 160) }}",
  "address": {
    "@type": "PostalAddress",
    "addressRegion": "{{ $promotion->state ?? 'Nigeria' }}"
  },
  "url": "{{ url()->current() }}",
  "sameAs": [
    "https://wa.me/{{ $promotion->phone }}"
  ],
  "brand": {
    "@type": "Brand",
    "name": "WaContacts"
  }
}
</script>

{{-- ✅ Breadcrumb Schema --}}
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Explore",
      "item": "{{ route('explore') }}"
    }
    @if($promotion->category)
    ,{
      "@type": "ListItem",
      "position": 2,
      "name": "{{ $promotion->category->name }}",
      "item": "{{ route('category.show', $promotion->category->slug) }}"
    }
    ,{
      "@type": "ListItem",
      "position": 3,
      "name": "{{ $promotion->name }}"
    }
    @else
    ,{
      "@type": "ListItem",
      "position": 2,
      "name": "{{ $promotion->name }}"
    }
    @endif
  ]
}
</script>


<div class="max-w-5xl mx-auto px-4 py-10 space-y-10">

    {{-- 🧭 Breadcrumb UI --}}
    <nav class="text-sm text-gray-500">
    <a href="{{ route('explore') }}" class="hover:underline">Explore</a>

    @if($promotion->category)
        <span class="mx-1">›</span>
        <a href="{{ route('category.show', $promotion->category->slug) }}" class="hover:underline">
            {{ $promotion->category->name }}
        </a>
    @endif

    <span class="mx-1">›</span>
    <span class="text-gray-700">{{ $promotion->name }}</span>
</nav>


    {{-- 🖼️ Hero Image --}}
    <div class="relative rounded-2xl overflow-hidden shadow-md">
        <img
            src="{{ asset('public/'.$promotion->image) }}"
            alt="{{ $promotion->name }} WhatsApp business listing"
            loading="lazy"
            width="1200"
            height="500"
            class="w-full h-72 object-cover"
        >

        @if ($promotion->featured)
            <span class="absolute top-4 left-4 bg-yellow-500 text-white text-xs px-3 py-1 rounded-full shadow">
                Featured
            </span>
        @endif

        @if ($promotion->verified)
            <span class="absolute top-4 right-4 bg-emerald-600 text-white text-xs px-3 py-1 rounded-full shadow">
                Verified
            </span>
        @endif
    </div>

    {{-- 📝 Promotion Details --}}
    <article class="bg-white rounded-xl shadow p-6 space-y-5">

        {{-- H1 --}}
        <h1 class="text-2xl font-bold text-gray-900">
            {{ $promotion->name }}
        </h1>

        {{-- Meta Info --}}
        <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500">
            <span>
                <i class="fas fa-map-marker-alt mr-1"></i>
                {{ $promotion->state ?? 'Nigeria' }}
            </span>

            <span>
                <i class="fas fa-tags mr-1"></i>
                <a href="{{ route('category.show', $promotion->category->slug ?? '') }}" class="hover:underline">
                    {{ $promotion->category->name ?? 'Uncategorized' }}
                </a>
            </span>
        </div>

        {{-- Description --}}
        <section>
            <h2 class="sr-only">Business Description</h2>
            <p class="text-gray-700 leading-relaxed">
                {{ $promotion->description }}
            </p>
        </section>

        {{-- CTA --}}
        <div class="flex flex-wrap items-center gap-3 mt-6">

            @auth
                <form method="POST" action="{{ route('add.contact') }}">
                    @csrf
                    <input type="hidden" name="promotion_id" value="{{ $promotion->id }}">
                    <input type="hidden" name="external_link"
                        value="https://wa.me/{{ $promotion->phone }}?text=Hi,+I+found+you+on+WaContacts">

                    <button
                        type="submit"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2 rounded-lg flex items-center gap-2 shadow"
                    >
                        <i class="fab fa-whatsapp"></i>
                        Chat on WhatsApp
                    </button>
                </form>
            @else
                <button
                    @click="modalOpen = true"
                    class="bg-emerald-100 text-emerald-700 px-6 py-2 rounded-lg"
                >
                    Sign up to chat on WhatsApp
                </button>
            @endauth

            <button
                onclick="navigator.share({ title: '{{ $promotion->name }}', url: '{{ url()->current() }}' })"
                class="border border-emerald-600 text-emerald-600 px-6 py-2 rounded-lg flex items-center gap-2"
            >
                <i class="fas fa-share-alt"></i>
                Share
            </button>
        </div>
    </article>

    {{-- 🧩 Related Listings --}}
    @if ($relatedPromotions->count())
        <section>
            <h2 class="text-lg font-semibold text-gray-800 mb-4">
                Related {{ $promotion->category->name ?? 'Businesses' }} on WhatsApp
            </h2>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                @foreach ($relatedPromotions as $rel)
                    <a
                        href="{{ route('showPromotion', $rel->slug) }}"
                        class="block bg-white rounded-lg shadow hover:shadow-md overflow-hidden"
                    >
                        <img
                            src="{{ asset('public/'.$rel->image) }}"
                            alt="{{ $rel->name }}"
                            loading="lazy"
                            class="h-32 w-full object-cover"
                        >
                        <div class="p-3">
                            <h3 class="text-sm font-semibold text-gray-800 truncate">
                                {{ $rel->name }}
                            </h3>
                            <p class="text-xs text-gray-500">
                                {{ $rel->state ?? 'Nigeria' }}
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

</div>
</x-guest-explore>
