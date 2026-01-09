<x-app-layout>

    @if(session('registration_success'))
    <script>
        fbq('track', 'RegistrationSucccess', {
            value: {{ session('registration_success.value') }},
            currency: '{{ session('registration_success.currency') }}',
            content_name: '{{ session('registration_success.username') }}',
            event_id: '{{ session('registration_success.event_id') }}'
        });
    </script>
@endif

@if(session()->has('tiktok_purchase'))
<script>
  ttq.track('Purchase', {
    value: {{ session('tiktok_purchase.value') }},
    currency: '{{ session('tiktok_purchase.currency') }}',
    order_id: '{{ session('tiktok_purchase.order_id') }}',
    event_id: '{{ session('tiktok_purchase.event_id') }}'
  });
</script>
@endif


@if (session('debug'))
    <script>
        // Parse the debug data from session
        const debugData = @json(session('debug'));

        // Output to the browser console
        console.log('Debug Information:', debugData);
    </script>
@endif



     {{-- 💫 Hero Section --}}
    <section class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-emerald-600 via-green-500 to-lime-400 opacity-90"></div>
        <div class="relative max-w-7xl mx-auto px-4 py-20 text-center text-white">
            <h1 class="text-4xl sm:text-6xl font-extrabold leading-tight mb-3 animate-fadeIn">
                Connect, Promote, and Grow on <span class="text-white">WhatsApp</span>
            </h1>
            <p class="text-white/90 max-w-2xl mx-auto text-lg mb-8 animate-fadeIn delay-100">
                Discover verified groups, promote your services, and build meaningful WhatsApp communities—all in one place.
            </p>
            <div class="flex justify-center gap-3 animate-fadeIn delay-200">
                <a href="{{ route('promotion.index') }}" class="bg-white text-emerald-700 font-semibold px-6 py-3 rounded-xl hover:bg-emerald-50 transition">

                    🚀 Create a Promotion
                </a>
                <a href="{{ route('explore') }}" class="border border-white/70 text-white font-semibold px-6 py-3 rounded-xl hover:bg-white/10 transition">
                    🔍 Explore Ads
                </a>
            </div>
        </div>
    </section>

    {{-- 🔍 Search + Filter --}}
    <div class="max-w-6xl mx-auto px-4 py-10">
    <div class="flex flex-col sm:flex-row justify-between items-center gap-3">
        <!-- 🔍 Search Form -->
        <form action="{{ route('home') }}" method="GET" class="flex w-full sm:w-auto gap-2">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search promotions or groups..."
                class="w-full sm:w-80 border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500"
            >
            <button class="bg-emerald-600 text-white px-5 py-2 rounded-lg hover:bg-emerald-700 transition">
                Search
            </button>
        </form>

        <!-- 🏷️ Filters -->
        <div class="flex gap-2">
            <a href="{{ route('home', ['filter' => 'featured']) }}"
               class="px-3 py-2 text-sm rounded-lg {{ request('filter') === 'featured' ? 'bg-yellow-200 text-yellow-800 font-semibold' : 'bg-yellow-100 text-yellow-700 hover:bg-yellow-200' }} transition">
                Featured
            </a>

            <a href="{{ route('home', ['filter' => 'verified']) }}"
               class="px-3 py-2 text-sm rounded-lg {{ request('filter') === 'verified' ? 'bg-purple-200 text-purple-800 font-semibold' : 'bg-purple-100 text-purple-700 hover:bg-purple-200' }} transition">
                Verified
            </a>

            <a href="{{ route('home', ['filter' => 'groups']) }}"
               class="px-3 py-2 text-sm rounded-lg {{ request('filter') === 'groups' ? 'bg-emerald-200 text-emerald-800 font-semibold' : 'bg-emerald-100 text-emerald-700 hover:bg-emerald-200' }} transition">
                Groups
            </a>

            @if(request()->has('filter'))
        <a href="{{ route('home') }}"
           class="px-3 py-2 text-sm flex items-center gap-1 rounded-lg bg-red-500 text-white font-medium hover:bg-red-600 transition shadow-sm">
            <span class="text-sm">Clear</span>
            <span class="text-lg leading-none">✕</span>
        </a>
    @endif

        </div>
    </div>
</div>

@php
    $filter = request('filter');
@endphp

{{-- 💰 Featured / Group Promotions --}}
<section class="promotion-card bg-gray-50 dark:bg-gray-900 py-16 border-y border-gray-200 dark:border-gray-800" >
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center mb-10">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                @if($filter === 'groups')
                    👥 Featured Groups
                @elseif($filter === 'verified')
                    ✅ Verified Promotions
                @else
                    🔥 Featured Promotions
                @endif
            </h2>

            <a href="{{ route('explore', ['filter' => $filter ?? 'featured']) }}"
               class="text-emerald-600 hover:underline">View all</a>
        </div>

        @php
            $displayPromos = $filter === 'groups' ? $featuredGroups : $featuredPromotions;
        @endphp

        @if($displayPromos->isEmpty())
            <p class="text-gray-500 dark:text-gray-400 text-center">No promotions available right now.</p>
        @else
            {{-- 🎞️ Horizontal Netflix-style Carousel --}}
            <div class="flex gap-6 overflow-x-auto pb-4 snap-x snap-mandatory scrollbar-thin scrollbar-thumb-emerald-500/50 scrollbar-track-gray-100 dark:scrollbar-track-gray-800">
                @foreach($displayPromos as $promo)
                    <div class="group min-w-[280px] bg-white dark:bg-gray-950 border border-gray-200 dark:border-gray-800 rounded-2xl overflow-hidden hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 snap-start relative" data-promotion-id="{{ $promo->id }}">

                        {{-- 📸 Image --}}
                        <div class="relative">
                            <img loading="lazy" src="{{ asset('public/' . $promo->image) }}"
                                 alt="{{ $promo->name }}"
                                 class="h-48 w-full object-cover group-hover:scale-105 transition duration-300">

                            {{-- 🎯 Overlay Icons (unchanged) --}}
                        <div class="absolute bottom-2 left-2 flex gap-3 text-white text-xs">

    <!-- 👁 Views -->
    <div class="hidden flex items-center gap-1 bg-black/50 px-2 py-1 rounded-full">
        <i class="fa-solid fa-eye"></i>
                <span id="views-{{ $promo->id }}">{{ $promo->views_count ?? 0 }}</span>
    </div>

    <!-- ❤️ Like -->
<!--    <button -->
<!--  onclick="likePromotion({{ $promo->id }})"-->
<!--  class="text-sm text-white bg-black/50 px-2 py-1 rounded-full flex items-center gap-1">-->
<!--  <i class="fa-regular fa-heart"></i> <span id="like-count-{{ $promo->id }}">{{ $promo->likes_count ?? 0 }}</span>-->
<!--</button>-->

<!--<script>-->
<!--async function likePromotion(id) {-->
<!--  const response = await fetch(`/promotion/${id}/like`, {-->
<!--    method: 'POST',-->
<!--    headers: {-->
<!--      'X-CSRF-TOKEN': '{{ csrf_token() }}',-->
<!--      'Accept': 'application/json',-->
<!--    },-->
<!--  });-->
<!--  const data = await response.json();-->
<!--  if (data.success) {-->
<!--    document.getElementById(`like-count-${id}`).innerText = data.count;-->
<!--  }-->
<!--}-->
<!--</script>-->


    <!-- 🚩 Report button (per promotion) -->
<button
    @click="$dispatch('open-report', { id: {{ $promo->id }} })"
    class="flex items-center gap-1 bg-black/50 px-2 py-1 rounded-full text-white text-xs hover:bg-red-600 transition"
>
    <i class="fa-solid fa-flag"></i> Report
</button>

</div>

                        </div>

                        {{-- 📝 Details --}}
                        <div class="p-5">
                            <h3 class="font-semibold text-gray-900 dark:text-gray-100 truncate">{{ $promo->name }}</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400 line-clamp-2 mt-1">
                                {{ $promo->description }}
                            </p>

                            {{-- 🏷️ Tags --}}
                            @if($promo->tags)
                                <div class="flex flex-wrap gap-1 mt-3">
                                    @foreach(explode(',', $promo->tags) as $tag)
                                        <span class="text-[11px] bg-emerald-100 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-300 px-2 py-0.5 rounded-full">#{{ trim($tag) }}</span>
                                    @endforeach
                                </div>
                            @endif

                            {{-- 📅 Footer --}}

                             {{-- 🔗 Actions --}}
                        <div class="mt-5 flex justify-between items-center">
                            @if(!empty($promo->link))
                                <form method="POST" action="{{ route('join.group') }}" class="inline">
                                    @csrf
                                    <input type="hidden" name="grouppromotion_id" value="{{ $promo->id }}">
                                    <input type="hidden" name="external_link" value="{{ $promo->link }}">
                                    <button
  type="submit"
  class="join-btn inline-flex items-center justify-between gap-2 bg-yellow-500 text-white text-sm font-semibold px-4 py-2 rounded-full hover:bg-yellow-600 transition-all duration-200 shadow-sm"
>
  <span>Join +20</span>
  <span class="w-5 h-5 flex items-center justify-center">
    <img loading="lazy" src="https://wacontacts.com/assets/images/wacoin.webp" alt="Wacoin" class="w-full h-full rounded-full animate-pulse">
  </span>
</button>

                                </form>
                            @elseif(!empty($promo->phone))
                                <form method="POST" action="{{ route('add.contact') }}" class="inline">
                                    @csrf
                                    <input type="hidden" name="promotion_id" value="{{ $promo->id }}">
                                    <input type="hidden" name="external_link" value="https://wa.me/{{ preg_replace('/[^0-9]/', '', $promo->phone) }}">
<button
  type="submit"
  class="chat-btn inline-flex items-center justify-between gap-2 bg-emerald-600 text-white text-sm font-semibold px-4 py-2 rounded-full hover:bg-emerald-700 transition-all duration-200 shadow-sm"
>
  <span>Chat +10</span>
  <span class="w-5 h-5 flex items-center justify-center">
    <img loading="lazy" loading="lazy" src="https://wacontacts.com/assets/images/wacoin.webp" alt="Wacoin" class="w-full h-full rounded-full animate-pulse">
  </span>
</button>

                                </form>
                            @endif

                            <a href="{{ $filter === 'groups' ? route('showGroupPromotion', $promo->slug) : route('showPromotion', $promo->slug) }}"
                               class="text-sm text-emerald-600 hover:underline">View Details</a>
                        </div>


                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>



{{-- 🧩 All Promotions / Groups --}}
<section id="explore" class="promotion-card max-w-7xl mx-auto px-4 py-16">
    <div class="flex justify-between items-center mb-10">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
            @if($filter === 'groups')
                👥 All Group Promotions
            @elseif($filter === 'verified')
                ✅ Verified Promotions
            @else
                🧭 All Promotions
            @endif
        </h2>

        <a href="{{ route('explore', ['filter' => $filter ?? 'all']) }}" class="text-emerald-600 hover:underline">Explore more</a>
    </div>

    @php
        $displayPromos = $filter === 'groups' ? $groups : $promotions;
    @endphp

    @if($displayPromos->count() > 0)
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach($displayPromos as $promotion)
                <div class="group bg-white dark:bg-gray-950 border border-gray-200 dark:border-gray-800 rounded-2xl overflow-hidden hover:shadow-xl hover:-translate-y-1 transition relative" data-promotion-id="{{ $promotion->id }}">

                    {{-- 🏷 Plan Badge --}}
                    @if($promotion->plan === 'featured')
                        <span class="absolute top-3 left-3 bg-yellow-400 text-white text-xs font-semibold px-3 py-1 rounded-full shadow">Featured</span>
                    @elseif($promotion->plan === 'premium')
                        <span class="absolute top-3 left-3 bg-purple-600 text-white text-xs font-semibold px-3 py-1 rounded-full shadow">Premium</span>
                    @endif

                    {{-- 📸 Image --}}
                    <div class="relative">
                        <img loading="lazy" src="{{ asset('public/' . $promotion->image) }}"
                             alt="{{ $promotion->name }}"
                             class="w-full h-48 object-cover group-hover:scale-105 transition duration-300">

                        {{-- 🎯 Overlay Icons (unchanged) --}}
                        <div class="absolute bottom-2 left-2 flex gap-3 text-white text-xs">

    <!-- 👁 Views -->
    <div class="hidden flex items-center gap-1 bg-black/50 px-2 py-1 rounded-full">
        <i class="fa-solid fa-eye"></i>
                <span id="views-{{ $promotion->id }}">{{ $promotion->views_count ?? 0 }}</span>
    </div>


    <!-- 🚩 Report button (per promotion) -->
<button
    @click="$dispatch('open-report', { id: {{ $promotion->id }} })"
    class="flex items-center gap-1 bg-black/50 px-2 py-1 rounded-full text-white text-xs hover:bg-red-600 transition"
>
    <i class="fa-solid fa-flag"></i> Report
</button>

</div>

                    </div>

                    {{-- 📝 Card Content --}}
                    <div class="p-5">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 truncate">{{ $promotion->name }}</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1 line-clamp-2">{{ $promotion->description }}</p>

                        {{-- 📦 Category + State --}}
                        <div class="mt-3 flex flex-wrap gap-2 text-xs text-gray-500">
                            @if($promotion->category)
                                <span class="bg-gray-100 dark:bg-gray-800 px-2 py-1 rounded">{{ $promotion->category->name }}</span>
                            @endif
                            @if($promotion->state)
                                <span class="bg-gray-100 dark:bg-gray-800 px-2 py-1 rounded">{{ $promotion->state }}</span>
                            @endif
                        </div>

                        {{-- 🏷️ Tags --}}
                        @if($promotion->tags)
                            <div class="mt-2 flex flex-wrap gap-1">
                                @foreach(explode(',', $promotion->tags) as $tag)
                                    <span class="text-xs bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 px-2 py-0.5 rounded-full">#{{ trim($tag) }}</span>
                                @endforeach
                            </div>
                        @endif

                        {{-- 🔗 Actions --}}
                        <div class="mt-5 flex justify-between items-center">
                            @if(!empty($promotion->link))
                                <form method="POST" action="{{ route('join.group') }}" class="inline">
                                    @csrf
                                    <input type="hidden" name="grouppromotion_id" value="{{ $promotion->id }}">
                                    <input type="hidden" name="external_link" value="{{ $promotion->link }}">
                                    <button
  type="submit"
  class="join-btn inline-flex items-center justify-between gap-2 bg-yellow-500 text-white text-sm font-semibold px-4 py-2 rounded-full hover:bg-yellow-600 transition-all duration-200 shadow-sm"
>
  <span>Join +20</span>
  <span class="w-5 h-5 flex items-center justify-center">
    <img loading="lazy" src="https://wacontacts.com/assets/images/wacoin.webp" alt="Wacoin" class="w-full h-full rounded-full animate-pulse">
  </span>
</button>

                                </form>
                            @elseif(!empty($promotion->phone))
                                <form method="POST" action="{{ route('add.contact') }}" class="inline">
                                    @csrf
                                    <input type="hidden" name="promotion_id" value="{{ $promotion->id }}">
                                    <input type="hidden" name="external_link" value="https://wa.me/{{ preg_replace('/[^0-9]/', '', $promotion->phone) }}">
<button
  type="submit"
  class="chat-btn inline-flex items-center justify-between gap-2 bg-emerald-600 text-white text-sm font-semibold px-4 py-2 rounded-full hover:bg-emerald-700 transition-all duration-200 shadow-sm"
>
  <span>Chat +10</span>
  <span class="w-5 h-5 flex items-center justify-center">
    <img loading="lazy" loading="lazy" src="https://wacontacts.com/assets/images/wacoin.webp" alt="Wacoin" class="w-full h-full rounded-full animate-pulse">
  </span>
</button>

                                </form>
                            @endif

                            <a href="{{ $filter === 'groups' ? route('showGroupPromotion', $promotion->slug) : route('showPromotion', $promotion->slug) }}"
                               class="text-sm text-emerald-600 hover:underline">View Details</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    @else
        <div class="text-center py-20">
            <img loading="lazy" src="{{ asset('assets/images/wacontacts.webp') }}" alt="No promotions" class="mx-auto w-48 opacity-70">
            <h3 class="mt-6 text-gray-600 dark:text-gray-400 font-medium">No promotions yet</h3>
            <p class="text-gray-500 text-sm">Be the first to create one!</p>
            <a href="{{ route('promotion.index') }}"
               class="mt-5 inline-block bg-emerald-600 text-white px-5 py-2 rounded-lg hover:bg-emerald-700 transition">
               Create Promotion
            </a>
        </div>
    @endif
</section>


<!--{{-- 🕓 Previously Viewed Promotions --}}-->
<!--@if(isset($usedPromotions) && $usedPromotions->count() > 0)-->
<!--<section class="max-w-6xl mx-auto px-4 py-16 border-t border-gray-200 dark:border-gray-800">-->
<!--    <div class="flex justify-between items-center mb-10">-->
<!--        <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">-->
<!--            🕓 Recently Viewed-->
<!--        </h2>-->
<!--        <a href="{{ route('explore', ['filter' => 'used']) }}"-->
<!--           class="text-emerald-600 hover:underline text-sm">-->
<!--           View all-->
<!--        </a>-->
<!--    </div>-->

<!--    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">-->
<!--        @foreach($usedPromotions as $promotion)-->
<!--            <div class="bg-white dark:bg-gray-950 border border-gray-200 dark:border-gray-800 rounded-2xl overflow-hidden hover:shadow-lg hover:-translate-y-1 transition relative">-->

<!--                {{-- Badge for Plan --}}-->
<!--                @if($promotion->plan === 'featured')-->
<!--                    <span class="absolute top-3 left-3 bg-yellow-400 text-white text-xs font-semibold px-3 py-1 rounded-full shadow">Featured</span>-->
<!--                @elseif($promotion->plan === 'premium')-->
<!--                    <span class="absolute top-3 left-3 bg-purple-600 text-white text-xs font-semibold px-3 py-1 rounded-full shadow">Premium</span>-->
<!--                @endif-->

<!--                {{-- Image --}}-->
<!--                <div class="relative">-->
<!--                    <img src="{{ asset('public/' . $promotion->image) }}"-->
<!--                         alt="{{ $promotion->name }}"-->
<!--                         class="w-full h-48 object-cover">-->

<!--                    {{-- Overlay icons --}}-->
<!--                    <div class="absolute bottom-2 left-2 flex gap-3 text-white text-xs">-->
<!--                                    <div class="flex items-center gap-1 bg-black/50 px-2 py-1 rounded-full">-->
<!--                                        <i class="fa-solid fa-eye"></i> {{ $promo->views ?? 0 }}-->
<!--                                    </div>-->
<!--                                    <div class="flex items-center gap-1 bg-black/50 px-2 py-1 rounded-full">-->
<!--                                        <i class="fa-regular fa-heart"></i>-->
<!--                                    </div>-->
<!--                                    <div class="flex items-center gap-1 bg-black/50 px-2 py-1 rounded-full">-->
<!--                                        <i class="fa-solid fa-flag"></i>-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                </div>-->

<!--                {{-- Details --}}-->
<!--                <div class="p-5">-->
<!--                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 truncate">-->
<!--                        {{ $promotion->name }}-->
<!--                    </h3>-->
<!--                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1 line-clamp-2">-->
<!--                        {{ $promotion->description }}-->
<!--                    </p>-->

<!--                    {{-- Tags --}}-->
<!--                    @if($promotion->tags)-->
<!--                        <div class="mt-2 flex flex-wrap gap-1">-->
<!--                            @foreach(explode(',', $promotion->tags) as $tag)-->
<!--                                <span class="text-xs bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 px-2 py-0.5 rounded-full">-->
<!--                                    #{{ trim($tag) }}-->
<!--                                </span>-->
<!--                            @endforeach-->
<!--                        </div>-->
<!--                    @endif-->

<!--                    {{-- Link --}}-->
<!--                    <div class="mt-4 flex justify-between items-center">-->
<!--                        <a href="{{ route('showPromotion', $promotion->slug) }}" class="text-emerald-600 text-sm font-medium hover:underline">-->
<!--                            View Details-->
<!--                        </a>-->
<!--                        <span class="text-xs font-semibold text-gray-400 dark:text-gray-500">-->
<!--                            Last viewed: -->

<!--                        </span>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--        @endforeach-->
<!--    </div>-->


<!--</section>-->
<!--@endif-->
{{-- 🕓 Previously Viewed Promotions / Groups --}}
@if(
    (isset($usedPromotions) && $usedPromotions->count() > 0) ||
    (isset($usedGroups) && $usedGroups->count() > 0)
)
<section class="promotion-card max-w-6xl mx-auto px-4 py-16 border-t border-gray-200 dark:border-gray-800">
    <div class="flex justify-between items-center mb-10">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
            @if($filter === 'groups')
                👥 Recently Joined
            @else
                🕓 Recently Viewed
            @endif
        </h2>

        <a href="{{ route('explore', ['filter' => $filter ?? 'used']) }}"
           class="text-emerald-600 hover:underline text-sm">
           View all
        </a>
    </div>

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        {{-- 🔸 Show Group Promotions if Filter = Groups --}}
        @if($filter === 'groups')
            @foreach($usedGroups as $promotion)
                <div class="group bg-white dark:bg-gray-950 border border-gray-200 dark:border-gray-800
                            rounded-2xl overflow-hidden hover:shadow-lg hover:-translate-y-1 transition relative" data-promotion-id="{{ $promotion->id }}">

                    {{-- 📸 Image --}}
                    <div class="relative">
                        <img loading="lazy" src="{{ asset('public/' . $promotion->image) }}"
                             alt="{{ $promotion->name }}"
                             class="w-full h-48 object-cover">

                        {{-- 🎯 Overlay Icons (unchanged) --}}
                        <div class="absolute bottom-2 left-2 flex gap-3 text-white text-xs">

    <!-- 👁 Views -->
    <div class="hidden flex items-center gap-1 bg-black/50 px-2 py-1 rounded-full">
        <i class="fa-solid fa-eye"></i>
                <span id="views-{{ $promotion->id }}">{{ $promotion->views_count ?? 0 }}</span>
    </div>


    <!-- 🚩 Report button (per promotion) -->
<button
    @click="$dispatch('open-report', { id: {{ $promotion->id }} })"
    class="flex items-center gap-1 bg-black/50 px-2 py-1 rounded-full text-white text-xs hover:bg-red-600 transition"
>
    <i class="fa-solid fa-flag"></i> Report
</button>

</div>

                    </div>

                    {{-- 📝 Details --}}
                    <div class="p-5">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 truncate">
                            {{ $promotion->name }}
                        </h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1 line-clamp-2">
                            {{ $promotion->description }}
                        </p>

                        {{-- 🔗 Link --}}
                        <div class="mt-4 flex justify-between items-center">
                            <a href="{{ route('showGroupPromotion', $promotion->slug) }}"
                               class="text-emerald-600 text-sm font-medium hover:underline">
                                View Details
                            </a>
                            <span class="text-xs font-semibold text-gray-400 dark:text-gray-500">
                                {{ $promotion->state }}
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach

        {{-- 🔹 Otherwise, show used normal promotions --}}
        @else
            @foreach($usedPromotions as $promotion)
                <div class="promotion-card group bg-white dark:bg-gray-950 border border-gray-200 dark:border-gray-800
                            rounded-2xl overflow-hidden hover:shadow-lg hover:-translate-y-1 transition relative" data-promotion-id="{{ $promotion->id }}">

                    {{-- 🏷 Plan Badge --}}
                    @if($promotion->plan === 'featured')
                        <span class="absolute top-3 left-3 bg-yellow-400 text-white text-xs font-semibold px-3 py-1 rounded-full shadow">Featured</span>
                    @elseif($promotion->plan === 'premium')
                        <span class="absolute top-3 left-3 bg-purple-600 text-white text-xs font-semibold px-3 py-1 rounded-full shadow">Premium</span>
                    @endif

                    {{-- 📸 Image --}}
                    <div class="relative">
                        <img loading="lazy" src="{{ asset('public/' . $promotion->image) }}"
                             alt="{{ $promotion->name }}"
                             class="w-full h-48 object-cover">

                        {{-- 🎯 Overlay Icons (kept exactly as you had) --}}
                        <div class="absolute bottom-2 left-2 flex gap-3 text-white text-xs">

    <!-- 👁 Views -->
    <div class="hidden flex items-center gap-1 bg-black/50 px-2 py-1 rounded-full">
        <i class="fa-solid fa-eye"></i>
                <span id="views-{{ $promotion->id }}">{{ $promotion->views_count ?? 0 }}</span>
    </div>


    <!-- 🚩 Report button (per promotion) -->
<button
    @click="$dispatch('open-report', { id: {{ $promotion->id }} })"
    class="flex items-center gap-1 bg-black/50 px-2 py-1 rounded-full text-white text-xs hover:bg-red-600 transition"
>
    <i class="fa-solid fa-flag"></i> Report
</button>

</div>

                    </div>

                    {{-- 📝 Details --}}
                    <div class="p-5">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 truncate">
                            {{ $promotion->name }}
                        </h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1 line-clamp-2">
                            {{ $promotion->description }}
                        </p>

                        {{-- 🏷 Tags --}}
                        @if($promotion->tags)
                            <div class="mt-2 flex flex-wrap gap-1">
                                @foreach(explode(',', $promotion->tags) as $tag)
                                    <span class="text-xs bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 px-2 py-0.5 rounded-full">
                                        #{{ trim($tag) }}
                                    </span>
                                @endforeach
                            </div>
                        @endif

                        {{-- 🔗 Link --}}
                        <div class="mt-4 flex justify-between items-center">
                            <a href="{{ route('showPromotion', $promotion->slug) }}"
                               class="text-emerald-600 text-sm font-medium hover:underline">
                                View Details
                            </a>
                            <span class="text-xs font-semibold text-gray-400 dark:text-gray-500">
                                {{ $promotion->state }}
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</section>
@endif


    {{-- 📞 CTA Section --}}
    <section class="bg-gradient-to-br from-emerald-600 via-green-500 to-lime-400 text-white py-16 text-center">
        <h2 class="text-3xl sm:text-4xl font-extrabold mb-3">Ready to grow your WhatsApp business?</h2>
        <p class="text-white/90 max-w-xl mx-auto mb-8">
            Join thousands of creators, entrepreneurs, and community leaders using WaContacts to reach more people and build stronger connections.
        </p>
        <a href="{{ route('promotion.index') }}" class="bg-white text-emerald-700 font-semibold px-6 py-3 rounded-xl hover:bg-emerald-50 transition shadow">
            🚀 Create Your First Promotion
        </a>
    </section>


</x-app-layout>
