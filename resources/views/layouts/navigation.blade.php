    <nav x-data="{ open: false }" class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700">
        @php use App\Helpers\CdnUrlHelper; @endphp

        <!-- Primary Navigation Menu -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex">
                    <!-- Logo -->
                    <div class="shrink-0 flex items-center">
                        <a href="{{ route('home') }}">
                            <x-application-logo class="block h-9 w-auto fill-current text-gray-800 dark:text-gray-200" />
                        </a>

                        <!-- Add this to your global styles (e.g. in <head> or main layout) -->
                        <style>
                            [x-cloak] {
                                display: none !important;
                            }
                        </style>

                        <!-- Notification Bell -->
                        <div class="relative" x-data="{ notifOpen: false }">
                            <button @click="notifOpen = !notifOpen"
                                class="relative w-10 h-10 flex items-center justify-center text-2xl rounded-full dark:hover:bg-gray-700 transition aria-label="Alerts
                                Feed - 0 unseen alerts" type="button" aria-controls="alerts-dropdown"
                                aria-owns="alerts-dropdown" aria-expanded="false" data-state="closed"
                                class="relative p-2 rounded-full hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                                <!-- Notification Icon (SVG similar to Shopify) -->
                                <svg class="w-7 h-7 text-green-700" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 17h5l-1.405-1.405C18.79 14.79 18 13.42 18 12V9a6 6 0 10-12 0v3c0 1.42-.79 2.79-1.595 3.595L3 17h5m7 0a3 3 0 01-6 0h6z" />
                                </svg>

                                @if (auth()->user()->unreadNotifications->count())
                                    <span
                                        class="absolute top-0 right-0 bg-red-600 text-white text-xs rounded-full min-w-[1.1rem] h-5 px-1 flex items-center justify-center leading-none">
                                        {{ auth()->user()->unreadNotifications->count() }}
                                    </span>
                                @endif
                            </button>

                            <!-- Notification Dropdown -->
                            <div x-show="notifOpen" x-cloak @click.away="notifOpen = false" x-transition
                                class="absolute left-0 top-full mt-2 w-80 max-w-sm bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded shadow-lg z-50 p-4 overflow-auto max-h-96"
                                style="min-width: 300px;">
                                <h3 class="text-lg font-semibold mb-3">Notifications</h3>

                                @forelse(auth()->user()->unreadNotifications as $notification)
                                    <div id="notification-{{ $notification->id }}"
                                        class="p-3 border-b border-gray-100 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-600 rounded transition">
                                        <div class="flex justify-between items-center font-semibold">
                                            <span>{{ $notification->data['short'] }}</span>
                                            <span
                                                class="text-xs text-gray-500 ml-2">{{ $notification->created_at->diffForHumans() }}</span>
                                        </div>
                                        <p
                                            class="mt-1 text-sm text-gray-600 dark:text-gray-400 bg-white hidden full-message">
                                            {{ $notification->data['full'] }}
                                        </p>
                                        <div class="mt-2 flex justify-between text-sm">
                                            <button onclick="markAsRead('{{ $notification->id }}')"
                                                class="text-green-600 hover:underline">
                                                Read
                                            </button>
                                            <button onclick="dismissNotification('{{ $notification->id }}')"
                                                class="text-red-600 hover:underline">
                                                Dismiss
                                            </button>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-center text-gray-500 dark:text-gray-400">No new notifications</p>
                                @endforelse
                            </div>
                        </div>

                    </div>


                    <!-- Navigation Links -->
                    <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                        <x-nav-link :href="route('home')" :active="request()->routeIs('home')">
                            {{ __('Home') }}
                        </x-nav-link>
                        <x-nav-link :href="route('ads')" :active="request()->routeIs('ads')">
                            {{ __('Promotion') }}
                        </x-nav-link>
                        <x-nav-link :href="route('point')" :active="request()->routeIs('point')">
                            {{ __('Transactions') }}
                        </x-nav-link>
                        <!--<a class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out"-->
                        <!--    href="https://waboostplug.com" target="_blank" rel="noopener">-->
                        <!--    Boost All Socials-->
                        <!--</a>-->

                        <x-nav-link :href="route('profile')" :active="request()->routeIs('profile')">
                            {{ __('Profile') }}
                        </x-nav-link>
                    </div>
                </div>

                <!-- Settings Dropdown -->
                <div class="hidden sm:flex sm:items-center sm:ms-6">
                    <div>
                        <!-- Payment Button -->
                        <button type="button" class="btn btn-success" data-bs-toggle="modal"
                            data-bs-target="#paymentModal">Buy Point</button>
                    </div>
                    <div class="points ml_10 text-success d-flex align-items-center">
                        {{ number_format($wallet->balance, 0) }}
                        <img src="{{ asset('assets/images/wacoin.webp') }}" alt="WaPoints"
                            style="height: 28px; margin-left: 5px;">
                    </div>


                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button
                                class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition ease-in-out duration-150">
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

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>


                <div class="-me-2 flex items-center sm:hidden">
                    <div>
                        <!-- Payment Button -->
                        <button type="button" class="btn hover:bg-gray-100 dark:hover:bg-gray-700 transition"
                            data-bs-toggle="modal" data-bs-target="#paymentModal">
                            <style>
                                .icon-wrapper {
                                    position: relative;
                                    display: inline-block;
                                }

                                .icon-badge {
                                    position: absolute;
                                    top: -4px;
                                    right: -4px;
                                    background: red;
                                    color: white;
                                    border-radius: 50%;
                                    padding: 2px 4px;
                                    font-size: 0.6em;
                                    line-height: 1;
                                }
                            </style>

                            <div class="icon-wrapper">
                                <i class="fas fa-wallet fa-2x text-green-600"></i>
                                <span class="icon-badge">+</span>
                            </div>
                        </button>
                    </div>
                    <div class="points ml_10 text-success d-flex align-items-center">
                        {{ number_format($wallet->balance, 0) }}
                        <img src="{{ asset('assets/images/wacoin.webp') }}" alt="WaPoints"
                            style="height: 28px; margin-left: 5px;">
                    </div>


                    <button @click="open = ! open"
                        class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 dark:text-gray-500 hover:text-gray-500 dark:hover:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-900 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-900 focus:text-gray-500 dark:focus:text-gray-400 transition duration-150 ease-in-out">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>



            </div>

        </div>
        <div>
            <div id="paymentModal" class="modal fade" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title">Payment Details</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            @php $user = auth()->user(); @endphp

                            <form id="paymentForm">
                                @csrf
                                {{-- visible inputs --}}
                                <div class="form-group mb-3">
                                    <label for="amount" class="form-label">
                                        Amount (₦1 = 1WaPoint)
                                        <span class="text-danger">Transfer **only** the exact amount you enter!</span>
                                    </label>
                                    <input name="amount" id="amount" type="number" min="100"
                                        class="form-control" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="firstName" class="form-label">First Name</label>
                                    <input name="firstName" id="firstName" type="text" class="form-control"
                                        required>
                                </div>

                                <div class="form-group mb-4">
                                    <label for="lastName" class="form-label">Last Name</label>
                                    <input name="lastName" id="lastName" type="text" class="form-control"
                                        required>
                                </div>

                                <script src="https://payment-web-sdk.transactpay.ai/v1/checkout"></script>

                                <button id="payBtn" type="button" class="btn btn-success w-100"
                                    onclick="makePayment()" data-bs-dismiss="modal">Pay Now</button>

                            </form>

                            <!--                            <form id="paystack-form" method="POST" action="{{ route('paystack.initialize') }}">-->
                            <!--    @csrf-->
                            <!--    <input type="number" name="amount" min="100" required placeholder="Enter amount (NGN)">-->
                            <!--    <button type="submit" class="btn btn-primary">Pay Now</button>-->
                            <!--</form>-->

                            <!--<form id="flutterwave-form" method="POST" action="{{ route('flutterwave.initialize') }}">-->
                            <!--    @csrf-->
                            <!--    <input type="number" name="amount" min="100" required placeholder="Enter amount (NGN)">-->
                            <!--    <button type="submit" class="btn btn-primary">Pay with Flutterwave</button>-->
                            <!--</form>-->


                            <!--                        </div>-->
                            <!--                    </div>-->
                            <!--                </div>-->
                            <!--            </div>-->
                            <!-- ✧ Optional alert placeholder  -->
                            <div id="paymentAlert" class="alert d-none" role="alert"></div>

                            <script>
                                document.getElementById('flutterwave-form').addEventListener('submit', async (e) => {
                                    e.preventDefault();

                                    const formData = new FormData(e.target);
                                    const response = await fetch(e.target.action, {
                                        method: 'POST',
                                        headers: {
                                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                        },
                                        body: formData
                                    });

                                    const data = await response.json();

                                    if (data.authorization_url) {
                                        window.location.href = data.authorization_url;
                                    } else {
                                        alert('Payment initialization failed. Please try again.');
                                        console.error(data);
                                    }
                                });
                            </script>


                            <script>
                                document.getElementById('paystack-form').addEventListener('submit', async (e) => {
                                    e.preventDefault();

                                    const formData = new FormData(e.target);
                                    const response = await fetch(e.target.action, {
                                        method: 'POST',
                                        headers: {
                                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                        },
                                        body: formData
                                    });

                                    const data = await response.json();

                                    if (data.authorization_url) {
                                        // Redirect user to Paystack checkout
                                        window.location.href = data.authorization_url;
                                    } else {
                                        alert('Payment initialization failed. Please try again.');
                                        console.error(data);
                                    }
                                });
                            </script>

                            <script>
                                // —————————————————————————————————————
                                // Helpers
                                // —————————————————————————————————————
                                function makeULID() {
                                    // ULID = 26‑char, sortable, URL‑safe ID; tiny collision chance
                                    // Good enough for client‑side reference generation
                                    const ts = Date.now().toString(36).padStart(10, '0'); // time part
                                    const rnd = Array.from(crypto.getRandomValues(new Uint8Array(8)))
                                        .map(b => b.toString(36).padStart(2, '0'))
                                        .join('')
                                        .slice(0, 16);
                                    return ts + rnd.toUpperCase();
                                }

                                function showAlert(message, type = 'success') {
                                    const box = document.getElementById('paymentAlert');
                                    box.textContent = message;
                                    box.className = `alert alert-${type} alert-dismissible fade show`;
                                    box.classList.remove('d-none');

                                    // auto‑dismiss after 5
                                    setTimeout(() => box.classList.add('d-none'), 10000);
                                }

                                // —————————————————————————————————————
                                // Main flow
                                // —————————————————————————————————————
                                async function makePayment() {
                                    const form = document.getElementById('paymentForm');
                                    const fd = new FormData(form);

                                    // 0. Validate amount
                                    const amountN = parseFloat(fd.get('amount'));
                                    if (isNaN(amountN) || amountN < 100) {
                                        showAlert('Enter a valid amount (₦100+)', 'danger');
                                        return;
                                    }

                                    const amountK = amountN;

                                    // Fallback logic
                                    let firstName = fd.get('firstName')?.trim();
                                    let lastName = fd.get('lastName')?.trim();
                                    const username = {!! json_encode($user->username ?? 'User') !!};

                                    if (!firstName) firstName = username;
                                    if (!lastName) lastName = username;

                                    const response = await fetch("{{ route('wallet.deposits') }}", {
                                        method: 'POST',
                                        headers: {
                                            "X-CSRF-TOKEN": '{{ csrf_token() }}'
                                        },
                                        body: fd
                                    });

                                    const {
                                        reference
                                    } = await response.json();

                                    if (!reference) {
                                        alert("Error initiating payment. Please try again.");
                                        return;
                                    }


                                    // 2.  Launch TransactPay modal
                                    const Checkout = new window.CheckoutNS.PaymentCheckout({
                                        firstName: firstName,
                                        lastName: lastName,
                                        email: {!! json_encode($user->email ?? '') !!},
                                        mobile: {!! json_encode($user->phone ?? '') !!},
                                        country: "NG",
                                        currency: "NGN",
                                        amount: amountK,
                                        reference: reference,
                                        merchantReference: reference,
                                        description: {!! json_encode('Wallet Top-up for ' . ($user->username ?? '')) !!},

                                        apiKey: "{{ config('services.transactpay.api_key') }}",
                                        encryptionKey: "{{ config('services.transactpay.encryption_key') }}",

                                        onCompleted: async (resp) => {
                                            // 3.  Verify & update wallet
                                            const vrfy = await fetch("{{ route('wallet.verify') }}", {
                                                method: 'POST',
                                                headers: {
                                                    "Content-Type": "application/json",
                                                    "X-CSRF-TOKEN": '{{ csrf_token() }}',
                                                },
                                                body: JSON.stringify({
                                                    reference
                                                })
                                            });

                                            // if (vrfy.ok) {
                                            //     showAlert('Payment successful! Wallet credited. Ref: ' + reference, 'success');
                                            //     form.reset();            // optional: clear form
                                            //     Livewire.emit('refreshWalletBalance'); // Emit event to refresh wallet balance component
                                            if (vrfy.ok) {
                                                showAlert('Payment successful! Wallet credited. Kindly Refresh Ref: ' + reference,
                                                    'success');
                                                form.reset(); // optional: clear form
                                            } else {
                                                showAlert('Verification failed – please contact support.', 'danger');
                                            }
                                        },

                                        onCompleted: async (resp) => {
                                            let maxRetries = 5;
                                            let delay = 2000; // 2 seconds between each retry
                                            let referenceFound = false;

                                            for (let attempt = 1; attempt <= maxRetries; attempt++) {
                                                console.log(`Verifying payment... Attempt ${attempt}`);

                                                const vrfy = await fetch("{{ route('wallet.verify') }}", {
                                                    method: 'POST',
                                                    headers: {
                                                        "Content-Type": "application/json",
                                                        "X-CSRF-TOKEN": '{{ csrf_token() }}',
                                                    },
                                                    body: JSON.stringify({
                                                        reference
                                                    })
                                                });

                                                if (vrfy.ok) {
                                                    const result = await vrfy.json();

                                                    if (result.status === 'success') {
                                                        showAlert('Payment successful! Wallet credited. Ref: ' + reference,
                                                            'success');
                                                        form.reset(); // Optional: clear form
                                                        setTimeout(() => location.reload(),
                                                        3000); // Full page reload after 2 seconds
                                                        referenceFound = true;
                                                        break;
                                                    }
                                                }


                                                // Wait before retrying
                                                await new Promise(resolve => setTimeout(resolve, delay));
                                            }

                                            if (!referenceFound) {
                                                showAlert(
                                                    'Payment received, but verification failed. Please contact support with Ref: ' +
                                                    reference, 'warning');
                                            }
                                        },


                                        onClose: () => console.log('Payment modal closed'),
                                        onError: err => showAlert('Checkout error: ' + err.message, 'danger'),
                                    });

                                    Checkout.init();
                                }
                            </script>

                            <!-- Responsive Navigation Menu -->
                            <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden">
                                <div class="pt-2 pb-3 space-y-1">
                                    <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')">
                                        {{ __('Home') }}
                                    </x-responsive-nav-link>
                                    <x-responsive-nav-link :href="route('ads')" :active="request()->routeIs('ads')">
                                        {{ __('Promotion') }}
                                    </x-responsive-nav-link>
                                    <x-responsive-nav-link :href="route('point')" :active="request()->routeIs('point')">
                                        {{ __('Transactions') }}
                                    </x-responsive-nav-link>
                                    <!--<x-responsive-nav-link href="https://waboostplug.com" target="_blank" rel="noopener">-->
                                    <!--    {{ __('Boost All Socials') }}-->
                                    <!--</x-responsive-nav-link>-->

                                    <x-responsive-nav-link :href="route('profile')" :active="request()->routeIs('profile')">
                                        {{ __('Profile') }}
                                    </x-responsive-nav-link><br>
                                    <div class="ml_50 ">
                                        <!-- Payment Button -->
                                        <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                            data-bs-target="#paymentModal">Buy Point</button>
                                    </div>
                                </div>

                                <!-- Responsive Settings Options -->
                                <div class="pt-4 pb-1 border-t border-gray-200 dark:border-gray-600">
                                    <div class="px-4">
                                        <div class="font-medium text-sm text-gray-800 dark:text-gray-200">
                                            {{ Auth::user()->username }}
                                        </div>
                                        <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                                    </div>

                                    <div class="mt-3 space-y-1">
                                        <x-responsive-nav-link :href="route('profile.edit')">
                                            {{ __('Edit Profile') }}
                                        </x-responsive-nav-link>

                                        <!-- Authentication -->
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf

                                            <x-responsive-nav-link :href="route('logout')"
                                                onclick="event.preventDefault();
                                        this.closest('form').submit();">
                                                {{ __('Log Out') }}
                                            </x-responsive-nav-link>
                                        </form>
                                    </div>
                                </div>
                            </div>
    </nav>
