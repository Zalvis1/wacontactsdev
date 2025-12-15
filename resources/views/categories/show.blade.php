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

                <!-- Balance -->
                <!--<div class="flex items-center font-medium text-emerald-500 bg-emerald-100 px-3 py-1.5 rounded-lg">-->
                <!--    ₦ {{ number_format($wallet->balance, 0) }}-->
                <!--</div>-->

                <!-- Desktop Search -->
                <div class="hidden sm:flex items-center space-x-2">
                    <input type="text" placeholder="Search promotions, services, or communities..."
                        class="border border-gray-300 rounded-lg px-3 py-2 w-64 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    <button
                        class="bg-gradient-to-r from-green-500 to-emerald-600 shadow-md hover:shadow-lg hover:from-green-600 hover:to-emerald-700 text-white px-4 py-2 rounded-lg text-sm">Search</button>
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
                        <input type="text" placeholder="Search promotions..."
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

@include('promotions')


        <!-- 🔒 Guest Modal -->
        <div x-show="modalOpen" x-transition class="fixed inset-0 flex items-center justify-center bg-black/60 z-50">
            <div class="bg-white rounded-lg shadow-xl w-11/12 max-w-sm p-6 text-center">
                <h2 class="text-lg font-semibold text-gray-800 mb-2">Sign up to Continue</h2>
                <p class="text-gray-500 text-sm mb-5">
                    You need to create an account to view promotions or start a chat.
                </p>
                <div class="flex justify-center gap-3">
                    <button @click="modalOpen = false"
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

</x-guest-explore>
