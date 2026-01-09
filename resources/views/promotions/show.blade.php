<x-guest-explore
    :title="($promotion->name ?? $groupPromotion->name) . ' on WhatsApp | ' . ($promotion->category->name ?? $groupPromotion->category->name ?? 'WaContacts')"
    :metaDescription="Str::limit(strip_tags($promotion->description ?? $groupPromotion->description), 155)"
    :metaImage="asset('public/' . ($promotion->image ?? $groupPromotion->image)) ?? asset('assets/images/logo_mow.webp')"
>

{{-- ✅ Canonical --}}
<link rel="canonical" href="{{ url()->current() }}" />

{{-- ✅ Structured Data --}}
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "{{ isset($groupPromotion) ? 'OnlineCommunity' : 'LocalBusiness' }}",
  "name": "{{ $promotion->name ?? $groupPromotion->name }}",
  "image": "{{ asset('public/' . ($promotion->image ?? $groupPromotion->image)) }}",
  "description": "{{ Str::limit(strip_tags($promotion->description ?? $groupPromotion->description), 160) }}",
  "url": "{{ url()->current() }}",
  "sameAs": [
    "{{ isset($groupPromotion) && !empty($groupPromotion->link) ? $groupPromotion->link : 'https://wa.me/' . ($promotion->phone ?? '') }}"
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
            src="{{ asset('public/' . ($promotion->image ?? $groupPromotion->image)) }}"
            alt="{{ $promotion->name ?? $groupPromotion->name }} WhatsApp listing"
            loading="lazy"
            width="1200"
            height="500"
            class="w-full h-72 object-cover"
        >

        @if (($promotion->featured ?? $groupPromotion->featured))
            <span class="absolute top-4 left-4 bg-yellow-500 text-white text-xs px-3 py-1 rounded-full shadow">
                Featured
            </span>
        @endif

        @if (($promotion->verified ?? $groupPromotion->verified))
            <span class="absolute top-4 right-4 bg-emerald-600 text-white text-xs px-3 py-1 rounded-full shadow">
                Verified
            </span>
        @endif
    </div>

     {{-- ================= MAIN CONTENT ================= --}}
    <article class="bg-white rounded-xl shadow p-6 space-y-6">

        <h1 class="text-2xl font-bold text-gray-900">
            {{ $promotion->name ?? $groupPromotion->name }}
        </h1>

        <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500">
            <span>📍 {{ $promotion->state ?? $groupPromotion->state ?? 'Nigeria' }}</span>
            <x-category-pill
                :name="$promotion->category->name ?? $groupPromotion->category->name ?? 'Uncategorized'"
                :slug="$promotion->category->slug ?? $groupPromotion->category->slug ?? null"
            />
        </div>

        <section>
            <h2 class="sr-only">Description</h2>
            <p class="text-gray-700 leading-relaxed">
                {{ $promotion->description ?? $groupPromotion->description }}
            </p>
        </section>

        {{-- ================= CTA + MODAL (FIXED) ================= --}}
        @auth
        @php
            $promo = $promotion ?? $groupPromotion;

            $contactPayload = [
                'name' => $promo->name,
                'image' => !empty($promo->image)
                    ? asset('public/' . $promo->image)
                    : asset('assets/images/logo_mow.webp'),
                'url' => route('showPromotion', $promo->slug),
                'type' => !empty($promo->link) ? 'group' : 'direct',
                'phone' => !empty($promo->phone)
                    ? preg_replace('/[^0-9]/', '', $promo->phone)
                    : '',
                'groupLink' => $promo->link ?? '',
                'message' => '',
            ];
        @endphp

        <div x-data="{ contact: null }">

            <button
                type="button"
                @click="contact = @js($contactPayload)"
                class="w-full rounded-lg bg-emerald-600 py-2 text-white text-sm hover:bg-emerald-700"
            >
                {{ !empty($promo->link) ? 'Join WhatsApp Group' : 'Chat on WhatsApp' }}
            </button>

            {{-- ================= CONTACT MODAL ================= --}}
            <template x-if="contact">
                <div class="fixed inset-0 z-50 bg-black/60 flex items-center justify-center"
                     @click.self="contact = null">

                    <div class="bg-white rounded-xl p-6 w-11/12 max-w-md space-y-4">

                        <div class="flex items-center gap-3">
                            <img :src="contact.image" class="w-12 h-12 rounded-full object-cover">
                            <div>
                                <h3 class="font-semibold text-gray-800" x-text="contact.name"></h3>
                                <p class="text-sm text-gray-500"
                                   x-text="contact.type === 'group' ? 'WhatsApp Group' : 'WhatsApp Contact'"></p>
                            </div>
                        </div>

                        {{-- Presets (direct only) --}}
                        <div x-show="contact.type === 'direct'" class="flex flex-wrap gap-2">
                            <button @click="contact.message = 'Hi, I found your listing on WaContacts 👋'"
                                class="text-xs px-3 py-1 rounded-full bg-gray-100 hover:bg-emerald-100">👋 Say Hi</button>
                            <button @click="contact.message = 'Hello, is this still available?'"
                                class="text-xs px-3 py-1 rounded-full bg-gray-100 hover:bg-emerald-100">📦 Availability</button>
                            <button @click="contact.message = 'Hi, I’d like to know your pricing.'"
                                class="text-xs px-3 py-1 rounded-full bg-gray-100 hover:bg-emerald-100">💰 Pricing</button>
                        </div>

                        <div x-show="contact.type === 'direct'">
                            <label class="text-sm font-medium">Message</label>
                            <input x-model="contact.message"
                                class="w-full border rounded-lg text-sm p-2 mt-1">
                        </div>

                        <div class="flex justify-between items-center pt-3">

                            <a x-show="contact.type === 'direct'"
                               :href="'https://wa.me/' + contact.phone + '?text=' +
                                    encodeURIComponent(
                                        (contact.message || 'Hi, I found you on WaContacts!') +
                                        '\n\nListing: ' + contact.url
                                    )"
                               target="_blank"
                               class="bg-emerald-600 text-white px-4 py-2 rounded-lg">
                                Open WhatsApp
                            </a>

                            <a x-show="contact.type === 'group'"
                               :href="contact.groupLink"
                               target="_blank"
                               class="bg-emerald-600 text-white px-4 py-2 rounded-lg">
                                Join Group
                            </a>

                            <button @click="contact = null"
                                class="text-sm text-gray-500 hover:text-gray-700">
                                Close
                            </button>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        @else
            <a href="{{ route('register') }}"
               class="inline-block bg-emerald-100 text-emerald-700 px-6 py-2 rounded-lg">
                Sign up to continue
            </a>
        @endauth

            <button
                onclick="navigator.share({ title: '{{ $promotion->name ?? $groupPromotion->name }}', url: '{{ url()->current() }}' })"
                class="border border-emerald-600 text-emerald-600 px-6 py-2 rounded-lg flex items-center gap-2"
            >
                <i class="fas fa-share-alt"></i>
                Share
            </button>
    </article>

    {{-- 🧩 Related --}}
    @if (($relatedPromotions ?? collect())->count())
        <section>
            <h2 class="text-lg font-semibold text-gray-800 mb-4">
                Related {{ $promotion->category->name ?? $groupPromotion->category->name ?? 'Listings' }}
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
