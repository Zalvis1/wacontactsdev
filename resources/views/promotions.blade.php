<!-- 🌟 Promotions Grid -->
<div x-data="{ contact: {}, imageModal: null, guestChatModal: false }"
     class="p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

    @forelse($promotions as $index => $promotion)
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-md transition overflow-hidden relative group">
            
            <!-- Promotion Image -->
            <button @click="imageModal = '{{ asset($promotion->image) }}'"
                    class="relative w-full h-48 overflow-hidden focus:outline-none">
                <img src="{{ asset('public/'.$promotion->image) }}" 
                     alt="{{ $promotion->name }}" 
                     class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
            </button>

            <!-- Badges -->
            @if ($promotion->featured)
                <span class="absolute top-2 left-2 bg-yellow-500 text-white text-xs px-2 py-1 rounded-full shadow">
                    Featured
                </span>
            @endif
            @if ($promotion->verified)
                <span class="absolute top-2 right-2 bg-green-600 text-white text-xs px-2 py-1 rounded-full shadow">
                    <i class="fa-regular fa-star"></i> Verified
                </span>
            @endif

            <!-- Content -->
            <div class="p-4 space-y-2">
                @php
                    $color = $promotion->category->color ?? 'emerald';
                    $icon = $promotion->category->icon ?? 'fas fa-tags';
                    $name = $promotion->category->name ?? 'Uncategorized';
                @endphp

                <div class="mt-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold capitalize
                        bg-{{ $color }}-100 text-{{ $color }}-700 border border-{{ $color }}-200 shadow-sm
                        hover:bg-{{ $color }}-200 hover:text-{{ $color }}-900 transition-all duration-200 ease-in-out">
                        <i class="{{ $icon }} text-{{ $color }}-600 text-sm"></i>
                        {{ $name }}
                    </span>
                </div>

                <h3 class="font-semibold text-gray-800 text-sm truncate">{{ $promotion->name }}</h3>
                <p class="text-gray-500 text-xs line-clamp-2">{{ $promotion->description }}</p>

                <!-- Meta Info -->
                <div class="flex items-center justify-between text-xs text-gray-400 mt-3">
                    <span><i class="fas fa-map-marker-alt mr-1"></i> {{ $promotion->state ?? 'N/A' }}</span>
                    <!--<span>{{ $promotion->created_at->diffForHumans() }}</span>-->
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-between mt-3">
                    <!-- View: always allowed -->
                    <a href="{{ route('promotion.show', $promotion->slug ?? '#') }}"
                       class="text-sm font-medium text-emerald-600 hover:underline">
                        View
                    </a>

                    <!-- Chat: restricted for guests -->
                    @guest
                        <button @click="guestChatModal = true"
                                class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs px-3 py-1.5 rounded-md flex items-center">
                            <i class="fab fa-whatsapp mr-1"></i> Chat
                        </button>
                    @else
                        <button
                            @click="contact = {
                                id: '{{ $promotion->id }}',
                                name: '{{ $promotion->name }}',
                                image: '{{ asset($promotion->image) }}',
                                phone: '{{ $promotion->phone }}',
                                user: '{{ Auth::user()->username }}'
                            }"
                            @click.prevent="$dispatch('open-contact-modal', contact)"
                            class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs px-3 py-1.5 rounded-md flex items-center">
                            <i class="fab fa-whatsapp mr-1"></i> Chat
                        </button>
                    @endguest
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full text-center py-12 text-gray-500">No promotions available.</div>
    @endforelse
     <!--Pagination -->
<div class="px-6 py-4">
    {{ $promotions->links() }}
</div>

    <!-- Guest Modal -->
    <div x-show="guestChatModal" x-transition
         class="fixed inset-0 flex items-center justify-center bg-black/60 z-50">
        <div class="bg-white rounded-lg shadow-xl w-11/12 max-w-sm p-6 text-center">
            <h2 class="text-lg font-semibold text-gray-800 mb-2">Sign up to Continue</h2>
            <p class="text-gray-500 text-sm mb-5">
                You need to create an account to start chatting with sellers.
            </p>
            <div class="flex justify-center gap-3">
                <button @click="guestChatModal = false"
                        class="border border-gray-300 px-4 py-2 rounded-lg text-gray-600 hover:bg-gray-100">
                    Cancel
                </button>
                <a href="{{ route('register') }}"
                   class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg">
                    Sign Up
                </a>
            </div>
        </div>
    </div>
</div>
