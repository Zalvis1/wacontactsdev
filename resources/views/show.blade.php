<x-guest-explore
    :title="$promotion->name . ' – WaContacts'"
    :metaDescription="Str::limit($promotion->description, 150)"
    :metaImage="asset('public/'.$promotion->image) ?? asset('assets/images/logo_mow.webp')">


<div class="max-w-5xl mx-auto px-4 py-10 space-y-10">

    <!-- 🖼️ Hero Image -->
    <div class="relative rounded-2xl overflow-hidden shadow-md">
        <img src="{{ asset('public/'.$promotion->image) ?? asset('assets/images/wacontacts.webp') }}"
             alt="{{ $promotion->name }}"
             class="w-full h-72 object-cover">
        @if ($promotion->featured )
            <span class="absolute top-4 left-4 bg-yellow-500 text-white text-xs px-3 py-1 rounded-full shadow">
                Featured
            </span>
        @endif
        @if ($promotion->verified)
            <span class="absolute top-4 right-4 bg-green-600 text-white text-xs px-3 py-1 rounded-full shadow">
                Verified
            </span>
        @endif
    </div>

    <!-- 📝 Promotion Details -->
    <div class="bg-white rounded-xl shadow p-6 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <h1 class="text-2xl font-bold text-gray-900">{{ $promotion->name }}</h1>
            <!--<span class="text-gray-500 text-sm">{{ $promotion->created_at->format('M d, Y') }}</span>-->
        </div>

        <div class="flex flex-wrap items-center gap-3 text-sm text-gray-500">
            <span><i class="fas fa-map-marker-alt mr-1"></i>{{ $promotion->state ?? 'N/A' }}</span>
            <span><i class="fas fa-tags mr-1"></i>{{ $promotion->category->name ?? 'Uncategorized' }}</span>
        </div>

        <p class="text-gray-700 leading-relaxed">{{ $promotion->description }}</p>

        <!-- CTA Buttons -->
        <div class="flex flex-wrap items-center gap-3 mt-6">
            @auth
                <!--<a href="https://wa.me/{{ $promotion->phone }}?text=Hi,+I'm+interested+in+{{ urlencode($promotion->name) }}+on+WaContacts"-->
                <!--   target="_blank"-->
                <!--   class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2 rounded-lg flex items-center gap-2">-->
                <!--    <i class="fab fa-whatsapp"></i> Chat on WhatsApp-->
                <!--</a>-->
                <form method="POST" action="{{ route('add.contact') }}" class="inline">
    @csrf
    <input type="hidden" name="promotion_id" value="{{ $promotion->id }}">
    <input type="hidden" name="external_link"
           value="https://wa.me/{{ $promotion->phone }}?text=Hi,+I'm+interested+in+{{ urlencode($promotion->name) }}+on+WaContacts">

    <button type="submit"
            class="relative bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2 rounded-lg flex items-center gap-2 transition-all duration-300 ease-in-out shadow-md hover:shadow-lg">
        
        <i class="fab fa-whatsapp text-lg"></i>
        <span>Chat on WhatsApp</span>

        {{-- Wacoin Reward Badge --}}
        <div class="absolute -top-2 -right-2 flex items-center justify-center">
            <div class="relative">
                <img src="https://wacontacts.com/assets/images/wacoin.webp"
                     alt="Wacoin"
                     class="w-6 h-6 animate-pulse drop-shadow-lg">
                <span class="absolute inset-0 flex items-center justify-center text-xs font-bold text-yellow-300">+</span>
            </div>
        </div>
    </button>
</form>

            @else
                <button @click="modalOpen = true"
                        class="bg-emerald-200 hover:bg-emerald-700 text-white px-6 py-2 rounded-lg flex items-center gap-2">
                    <i class="fab fa-whatsapp"></i> Signup required to Chat on WhatsApp
                </button>
            @endauth

            <button onclick="navigator.share({ title: '{{ $promotion->name }}', url: '{{ url()->current() }}' })"
                    class="border border-emerald-600 text-emerald-600 px-6 py-2 rounded-lg hover:bg-emerald-50 flex items-center gap-2">
                <i class="fas fa-share-alt"></i> Share
            </button>
        </div>
    </div>

    <!-- 🧩 Related Promotions -->
    @if ($relatedPromotions->count())
    <div>
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Related Promotions</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
            @foreach ($relatedPromotions as $rel)
                <a href="{{ route('showPromotion', $rel->slug) }}"
                   class="block bg-white rounded-lg shadow hover:shadow-md overflow-hidden">
                    <img src="{{ asset('public/'.$rel->image) ?? asset('assets/images/wacontacts.webp') }}"
                         alt="{{ $rel->name }}"
                         class="h-32 w-full object-cover">
                    <div class="p-3">
                        <h3 class="text-sm font-semibold text-gray-800 truncate">{{ $rel->name }}</h3>
                        <p class="text-xs text-gray-500">{{ $rel->state ?? 'N/A' }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
    @endif

</div>

</x-guest-explore>
