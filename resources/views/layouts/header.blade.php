<header
    x-data="{ open: false, dark: false }"
    class="sticky top-0 z-50 bg-white/80 dark:bg-gray-900/80 backdrop-blur-lg border-b border-gray-200 dark:border-gray-800 transition-all duration-300"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex justify-between items-center">

        <!-- Left: Notification & Logo -->
        <div class="flex items-center gap-3">
            <!-- âœ… Notification Bell Dropdown -->
<div class="relative" x-data="{ open: false }">
    <!-- ðŸ”” Bell Icon Button -->
    <button 
        @click="open = !open"
        class="relative p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-800 transition"
        aria-label="Notifications"
    >
        <i class="fas fa-bell text-gray-700 dark:text-gray-200 text-xl"></i>

        <!-- ðŸ”´ Unread Count Badge -->
        @if(auth()->user()->unreadNotifications->count())
            <span
                id="notif-count"
                class="absolute -top-0.5 -right-0.5 bg-red-600 text-white text-[10px] font-semibold rounded-full w-4 h-4 flex items-center justify-center animate-pulse"
            >
                {{ auth()->user()->unreadNotifications->count() }}
            </span>
        @endif
    </button>

    <!-- ðŸ”½ Dropdown Panel -->
    <div
        x-show="open"
        x-cloak
        x-transition.origin.top.right
        @click.away="open = false"
        class="absolute left-0 mt-2 w-80 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl shadow-xl overflow-hidden z-50"
    >
        <!-- Header -->
        <div class="px-4 py-3 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center">
            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-200">Notifications</h3>
            
            @if(auth()->user()->unreadNotifications->count())
                <button 
                    type="button"
                    onclick="markAllAsRead()"
                    class="text-xs text-emerald-600 hover:underline"
                >
                    Mark all read
                </button>
            @endif
        </div>

        <!-- Notifications List -->
        <div id="notif-list" class="max-h-80 overflow-y-auto divide-y divide-gray-100 dark:divide-gray-700">
            @forelse(auth()->user()->unreadNotifications as $notification)
                <div 
                    class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700 transition flex flex-col gap-1 notification-item"
                    id="notification-{{ $notification->id }}"
                >
                    <div class="flex justify-between items-center">
                        <span class="font-medium text-gray-800 dark:text-gray-200 text-sm">
                            {{ $notification->data['short'] }}
                        </span>
                        <span class="text-xs text-gray-500">
                            {{ $notification->created_at->diffForHumans() }}
                        </span>
                    </div>

                    <p class="text-xs text-gray-600 dark:text-gray-400">
                        {{ $notification->data['full'] }}
                    </p>

                    <div class="flex justify-end gap-3 mt-2 text-xs">
                        <button 
                            onclick="markAsRead('{{ $notification->id }}')" 
                            class="text-emerald-600 hover:underline"
                        >
                            Read
                        </button>
                        <button 
                            onclick="dismissNotification('{{ $notification->id }}')" 
                            class="text-red-600 hover:underline"
                        >
                            Dismiss
                        </button>
                    </div>
                </div>
            @empty
                <p class="p-4 text-center text-sm text-gray-500 dark:text-gray-400">
                    No new notifications
                </p>
            @endforelse
        </div>
    </div>
</div>



            <!-- Logo -->
            <a href="/" class="flex items-center gap-2">
                <img src="{{ asset('assets/images/logo_mow.webp') }}" alt="Wacontacts" class="h-8 w-auto transition-transform group-hover:scale-110">
                <span class="hidden md:inline font-extrabold text-lg text-emerald-600 dark:text-emerald-400 tracking-tight">Wacontacts</span>
            </a>
        </div>

        <!-- Desktop Nav -->
        <nav class="hidden md:flex items-center gap-8 font-medium">
            <a href="{{ route('home') }}" class="text-gray-700 dark:text-gray-300 hover:text-emerald-600 dark:hover:text-emerald-400 transition">Home</a>
            <a href="{{ route('explore') }}" class="text-gray-700 dark:text-gray-300 hover:text-emerald-600 dark:hover:text-emerald-400 transition">Explore</a>
            <a href="{{ route('promotion.index') }}" class="text-gray-700 dark:text-gray-300 hover:text-emerald-600 dark:hover:text-emerald-400 transition">Create Ad</a>
            <a href="{{ route('profile') }}" class="text-gray-700 dark:text-gray-300 hover:text-emerald-600 dark:hover:text-emerald-400 transition">Profile</a>
        </nav>

        <!-- Right Actions -->
        <div class="flex items-center gap-3">
            <div class="flex items-center text-emerald-600 dark:text-emerald-400 font-semibold text-sm">
                    {{ number_format($wallet->balance, 0) }}
                    <img src="{{ asset('assets/images/wacoin.webp') }}" alt="WaPoints" class="h-5 ml-1">
                </div>

                 <!-- Fund Wallet Button (Triggers Global Modal) -->
            <button
                @click="openPaymentModal = true"
                class="hidden sm:inline-flex items-center gap-1 bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 transition font-semibold shadow-sm">
                💳 Fund Wallet
            </button>

            <!-- Mobile Wallet & Balance (always visible on mobile) -->
<div class="flex items-center gap-2 md:hidden">
    <button @click="openPaymentModal = true"
        class="relative flex items-center justify-center p-2 rounded-lg bg-white dark:bg-gray-800 shadow hover:bg-gray-100 dark:hover:bg-gray-700 transition">
        <i class="fas fa-wallet text-green-600 fa-lg"></i>
        <span class="absolute top-0 right-0 w-4 h-4 bg-red-500 text-white text-xs flex items-center justify-center rounded-full">+</span>
    </button>

    <!-- Balance Display -->
    <!--<div class="text-emerald-600 dark:text-emerald-400 font-semibold text-sm">-->
    <!--    {{ number_format($wallet->balance, 0) }}-->
    <!--    <img src="{{ asset('assets/images/wacoin.webp') }}" alt="WaPoints" class="h-5 ml-1 inline">-->
    <!--</div>-->
</div>


            <!-- User Dropdown Desktop -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->username }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                     viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                          d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                          clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Edit Profile') }}
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                             onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Dark Mode Toggle -->
            <button @click="dark = !dark"
                    class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-800 transition"
                    aria-label="Toggle dark mode">
                <template x-if="!dark">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z" />
                    </svg>
                </template>
                <template x-if="dark">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 3v1m0 16v1m9-9h1M4 12H3m16.364 6.364l.707.707M6.343 6.343l-.707-.707m12.728 0l.707-.707M6.343 17.657l-.707.707M12 5a7 7 0 000 14a7 7 0 000-14z" />
                    </svg>
                </template>
            </button>

            <!-- Mobile Menu Button -->
            <button @click="open = !open" class="md:hidden focus:outline-none p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-700 dark:text-gray-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="open" x-transition class="md:hidden bg-white dark:bg-gray-900 border-t border-gray-100 dark:border-gray-800 shadow-md">
        <nav class="flex flex-col px-6 py-4 space-y-2 font-medium text-gray-700 dark:text-gray-300">
            <a href="{{ route('home') }}" class="block hover:text-emerald-600 dark:hover:text-emerald-400">Home</a>
            <a href="{{ route('explore') }}" class="block hover:text-emerald-600 dark:hover:text-emerald-400">Explore</a>
            <a href="{{ route('promotion.index') }}" class="block hover:text-emerald-600 dark:hover:text-emerald-400">Create Ad</a>
            <a href="{{ route('profile') }}" class="block hover:text-emerald-600 dark:hover:text-emerald-400">Profile</a>
<form method="POST" action="{{ route('logout') }}" id="logout-form">
    @csrf
    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
       class="block hover:text-emerald-600 dark:hover:text-emerald-400">
        Log Out
    </a>
</form>

            <button
                @click="openPaymentModal = true"
                class="mt-3 bg-emerald-600 text-white text-center px-4 py-2 rounded-lg hover:bg-emerald-700 transition"
            > 💳 Fund Wallet
            </button>
        </nav>
    </div>
</header>
<script>
    const csrfToken = '{{ csrf_token() }}';

    async function markAsRead(id) {
        await fetch(`{{ route('notifications.read', ':id') }}`.replace(':id', id), {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken },
        });
        const item = document.querySelector(`#notification-${id}`);
        if (item) {
            item.classList.add('opacity-50');
            setTimeout(() => item.remove(), 400);
        }
        updateNotifCount(-1);
    }

    async function dismissNotification(id) {
        await fetch(`{{ route('notifications.dismiss', ':id') }}`.replace(':id', id), {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken },
        });
        const item = document.querySelector(`#notification-${id}`);
        if (item) item.remove();
        updateNotifCount(-1);
    }

    async function markAllAsRead() {
        await fetch(`{{ route('notifications.markAllRead') }}`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken },
        });

        document.querySelectorAll('.notification-item').forEach(el => {
            el.classList.add('opacity-50');
            setTimeout(() => el.remove(), 400);
        });
        updateNotifCount(0, true);
    }

    // ðŸ§® Update unread badge dynamically
    function updateNotifCount(change = 0, reset = false) {
        const badge = document.getElementById('notif-count');
        if (!badge) return;

        let count = parseInt(badge.textContent) || 0;
        count = reset ? 0 : Math.max(0, count + change);
        
        if (count <= 0) {
            badge.remove();
        } else {
            badge.textContent = count;
        }
    }
</script>

