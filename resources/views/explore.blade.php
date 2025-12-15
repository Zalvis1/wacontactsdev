<x-guest-explore :title="'Explore Marketplace – WaContacts'" :metaDescription="'The easiest way to get discovered, grow visibility, and connect instantly through WhatsApp.'">

    <!-- Main Explore Section -->
    <div x-data="{ sidebarOpen: false, modalOpen: false }" class="flex flex-col md:flex-row min-h-screen bg-gray-50">

        <!-- 🧭 Sidebar -->
        <div :class="sidebarOpen ? 'translate-x-0 ease-out' : '-translate-x-full ease-in'"
            class="fixed z-30 inset-y-0 left-0 w-72 bg-white border-r shadow-xl transform transition-transform duration-300 md:translate-x-0 md:relative md:flex md:flex-col">
            <!-- Sidebar Header -->
            <div
                class="flex items-center justify-between px-5 py-4 border-b bg-green-500 shadow-md hover:shadow-lg hover:from-green-600 hover:to-emerald-700">
                <h2 class="text-lg font-semibold text-white">Categories</h2>
                <button @click="sidebarOpen = false" class="md:hidden text-white hover:text-gray-200">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <!-- Category List -->
            <div class="overflow-y-auto flex-1 px-4 py-4 space-y-2">
                <!-- All Categories -->
                <a href="{{ route('explore') }}"
                    class="flex items-center gap-3 text-gray-700 font-medium px-3 py-2 rounded-lg hover:bg-emerald-50 hover:text-emerald-700 transition">
                    <div class="flex items-center justify-center w-8 h-8 bg-emerald-100 text-emerald-600 rounded-lg">
                        <i class="fas fa-th-large"></i>
                    </div>
                    <span>All Categories</span>
                </a>

                <!-- Dynamic Categories -->
                @foreach ($categories as $category)
                    @guest
                        <!-- If user is a guest, open modal -->
                        <button @click="modalOpen = true; selectedCategory = '{{ $category->name }}';" type="button"
                            class="w-full flex justify-between items-center px-3 py-2 rounded-lg text-gray-600 hover:bg-emerald-50 hover:text-emerald-700 transition">
                            <div class="flex items-center gap-3">
                                <div
                                    class="flex items-center justify-center w-8 h-8 bg-emerald-100 text-emerald-500 rounded-lg">
                                    <i class="{{ $category->icon ?? 'fas fa-tag' }}"></i>
                                </div>
                                <span class="font-medium truncate">{{ $category->name }}</span>
                            </div>
                            @if ($category->promotions_count ?? false)
                                <span class="text-xs bg-emerald-100 text-emerald-700 px-2 py-1 rounded-full font-semibold">
                                    {{ $category->promotions_count }}
                                </span>
                            @endif
                        </button>
                    @else
                        <!-- Logged-in users go directly to category -->
                        <a href="{{ route('category.show', $category->slug) }}"
                            class="flex justify-between items-center px-3 py-2 rounded-lg text-gray-600 hover:bg-emerald-50 hover:text-emerald-700 transition">
                            <div class="flex items-center gap-3">
                                <div
                                    class="flex items-center justify-center w-8 h-8 bg-emerald-100 text-emerald-500 rounded-lg">
                                    <i class="{{ $category->icon ?? 'fas fa-tag' }}"></i>
                                </div>
                                <span class="font-medium truncate">{{ $category->name }}</span>
                            </div>
                            @if ($category->promotions_count ?? false)
                                <span class="text-xs bg-emerald-100 text-emerald-700 px-2 py-1 rounded-full font-semibold">
                                    {{ $category->promotions_count }}
                                </span>
                            @endif
                        </a>
                    @endguest
                @endforeach
            </div>
        </div>

        <!-- 🌫️ Overlay for Mobile -->
        <div x-show="sidebarOpen" @click="sidebarOpen = false"
            class="fixed inset-0 backdrop-blur-sm bg-black/40 z-20 md:hidden" x-transition.opacity></div>

        <!-- 🌍 Main Content -->
        <div class="flex-1 flex flex-col">

            <!-- Header -->
            <div x-data="{ searchOpen: false }"
                class="flex items-center justify-between bg-white px-4 py-3 border-b shadow-sm relative">
                <div class="flex items-center space-x-3">
                    <button @click="sidebarOpen = true" class="md:hidden text-gray-700 text-xl">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1 class="text-xl font-semibold text-gray-800">
                        Explore
                    </h1>
                </div>


                <!-- Desktop Search -->
                <div class="hidden sm:flex items-center space-x-2">
                    <!-- 🔍 Search Form -->
        <form action="{{ route('explore') }}" method="GET" class="flex w-full sm:w-auto gap-2">
                     <input
                type="text"
                name="search"
                value="{{ request('search') }}" placeholder="Search promotions, services, or communities..."
                        class="border border-gray-300 rounded-lg px-3 py-2 w-64 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    <button
                        class="bg-gradient-to-r from-green-500 to-emerald-600 shadow-md hover:shadow-lg hover:from-green-600 hover:to-emerald-700 text-white px-4 py-2 rounded-lg text-sm">Search</button>
                        </form>
                </div>

                <!-- Mobile Icons -->
                <div class="flex items-center sm:hidden space-x-3">
                    <button @click="searchOpen = !searchOpen" class="text-gray-600 hover:text-emerald-600 text-lg">
                        <i class="fas fa-search"></i>
                    </button>
                </div>

                <!-- Mobile Search Dropdown -->
                <div x-show="searchOpen" x-transition @click.away="searchOpen = false"
                    class="absolute top-full left-0 w-full bg-white border-t border-gray-200 shadow-md sm:hidden p-3">
                    <div class="flex items-center gap-2">
                                <form action="{{ route('explore') }}" method="GET" class="flex w-full sm:w-auto gap-2">
                     <input
                type="text"
                name="search"
                value="{{ request('search') }}" placeholder="Search promotions..."
                            class="flex-1 border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                        <button
                            class="bg-gradient-to-r from-green-500 to-emerald-600 shadow-md hover:shadow-lg hover:from-green-600 hover:to-emerald-700 text-white px-4 py-2 rounded-lg text-sm">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-white px-4 py-3 border-b flex flex-wrap items-center justify-between">
                <form method="GET" action="{{ route('explore') }}" class="flex items-center space-x-2 text-gray-600">
                    <span class="font-medium">Filters:</span>

                    <!-- Location Filter -->
                    <select name="location" onchange="this.form.submit()"
                        class="border border-gray-300 rounded-lg px-2 py-1 text-sm focus:ring-2 focus:ring-emerald-500">
                        <option value="">All Locations</option>
                        @foreach ($locations as $loc)
                            <option value="{{ $loc->state }}"
                                {{ request('location') == $loc->state ? 'selected' : '' }}>
                                {{ $loc->state }}
                            </option>
                        @endforeach
                    </select>

                    <!-- Sort Filter -->
                    <select name="sort" onchange="this.form.submit()"
                        class="border border-gray-300 rounded-lg px-2 py-1 text-sm focus:ring-2 focus:ring-emerald-500">
                        <option value="recent" {{ request('sort') == 'recent' ? 'selected' : '' }}>Most Recent</option>
                        <option value="featured" {{ request('sort') == 'featured' ? 'selected' : '' }}>Featured
                        </option>
                        <option value="verified" {{ request('sort') == 'verified' ? 'selected' : '' }}>Verified
                        </option>
                    </select>
                </form>
            </div>


           
<!-- 🌟 Promotions Grid -->
<div x-data="{ contact: {}, imageModal: null, guestChatModal: false }"
     class="p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

    @forelse($promotions as $index => $promotion)
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-md transition overflow-hidden relative group">
            
            <!-- Promotion Image -->
            <button @click="imageModal = '{{ asset('public/'.$promotion->image) }}'"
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

                <div class="mt-2 flex items-center justify-between">
    
    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold capitalize
        bg-{{ $color }}-100 text-{{ $color }}-700 border border-{{ $color }}-200 shadow-sm
        hover:bg-{{ $color }}-200 hover:text-{{ $color }}-900 transition-all duration-200 ease-in-out">
        <i class="{{ $icon }} text-{{ $color }}-600 text-sm"></i>
        {{ $name }}
    </span>

    <div class="flex items-center text-xs text-gray-400 ml-3">
        <i class="fas fa-map-marker-alt mr-1"></i> 
        {{ $promotion->state ?? 'N/A' }}
    </div>

</div>


                <h3 class="font-semibold text-gray-800 text-sm truncate">{{ $promotion->name }}</h3>
                <p class="text-gray-500 text-xs line-clamp-2">{{ $promotion->description }}</p>

                

                <!-- Actions -->
                <div class="flex items-center justify-between mt-3">
                    <!-- View: always allowed -->
                    <a href="{{ route('showPromotion', $promotion->slug) }}"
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
                                image: '{{ asset('public/'.$promotion->image) }}',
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




    <!-- ðŸ“¸ Image Preview Modal -->
    <template x-if="imageModal">
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm"
         @click.self="imageModal = null"
         x-transition>
        <div class="bg-white p-4 rounded-xl shadow-lg max-w-md w-11/12 relative">
            <button @click="imageModal = null" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
                <i class="fas fa-times"></i>
            </button>
            <img 
                :src="imageModal" 
                class="rounded-lg w-full object-contain max-h-[90vh]"
            >
        </div>
    </div>
</template>

    <!--<template x-if="imageModal">-->
    <!--    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm"-->
    <!--         @click.self="imageModal = null"-->
    <!--         x-transition>-->
    <!--        <div class="bg-white p-4 rounded-xl shadow-lg max-w-md w-11/12 relative">-->
    <!--            <button @click="imageModal = null" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">-->
    <!--                <i class="fas fa-times"></i>-->
    <!--            </button>-->
    <!--            <img :src="imageModal" class="rounded-lg w-full object-cover">-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</template>-->


    <!-- ðŸ’¬ Contact Modal (For Logged-in Users) -->
    <div
        x-data
        x-on:open-contact-modal.window="contact = $event.detail; $refs.chatModal.showModal()"
        x-ref="chatModal"
        x-cloak>
        <dialog x-ref="chatModal" class="backdrop:bg-black/40 p-0 rounded-2xl shadow-xl w-11/12 max-w-md">
            <form method="POST" action="{{ route('add.contact') }}" class="p-6 space-y-4">
                @csrf
                <div class="flex items-center gap-3">
                    <img :src="contact.image" alt="" class="w-12 h-12 rounded-full object-cover">
                    <div>
                        <h3 class="font-semibold text-gray-800" x-text="contact.name"></h3>
                        <p class="text-sm text-gray-500">WhatsApp Contact</p>
                    </div>
                </div>

                <input type="hidden" name="promotion_id" :value="contact.id">
                <input type="hidden" name="external_link"
                       :value="'https://wa.me/' + contact.phone + '?text=Hi+from+WaContacts,+save+as+' + contact.user">

                <label class="text-sm font-medium text-gray-700">Message</label>
                <input type="text" 
       id="whatsappMessage" 
       name="message"
       value="Hi from WaContacts, save as {{ Auth::check() ? Auth::user()->username : 'guest' }}"
       class="w-full border-gray-300 rounded-lg text-sm p-2 focus:ring-2 focus:ring-emerald-500 focus:outline-none">


                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="$refs.chatModal.close()"
                            class="px-4 py-2 border rounded-lg text-gray-600 hover:bg-gray-100">Cancel</button>
                    <button type="submit"
                            class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 flex items-center gap-2">
                        <i class="fab fa-whatsapp"></i> Send
                    </button>
                </div>
            </form>
        </dialog>
    </div>

</div>

<!-- Pagination -->
<div class="px-6 py-4">
    {{ $promotions->links() }}
</div>

        <!-- 🔒 Guest Modal -->
    <!--    <div x-show="modalOpen" x-transition-->
    <!--     class="fixed inset-0 flex items-center justify-center bg-black/60 z-50">-->
    <!--    <div class="bg-white rounded-lg shadow-xl w-11/12 max-w-sm p-6 text-center">-->
    <!--        <h2 class="text-lg font-semibold text-gray-800 mb-2">Sign up to Continue</h2>-->
    <!--        <p class="text-gray-500 text-sm mb-5">-->
    <!--            You need to create an account to start chatting with sellers.-->
    <!--        </p>-->
    <!--        <div class="flex justify-center gap-3">-->
    <!--            <button @click="guestChatModal = false"-->
    <!--                    class="border border-gray-300 px-4 py-2 rounded-lg text-gray-600 hover:bg-gray-100">-->
    <!--                Cancel-->
    <!--            </button>-->
    <!--            <a href="{{ route('register') }}"-->
    <!--               class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg">-->
    <!--                Sign Up-->
    <!--            </a>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->

    </div>

</x-guest-explore>