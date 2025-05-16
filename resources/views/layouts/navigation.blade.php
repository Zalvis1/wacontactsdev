<nav x-data="{ open: false }" class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800 dark:text-gray-200" />
                    </a>
                    
                    <div x-data="{ open: false }" class="relative">
                        <!-- Notification Bell Button -->
                        <button @click="open = !open"
                            class="relative text-2xl w-10 h-10 flex items-center justify-center">
                            🔔
                            @if (auth()->user()->unreadNotifications->count())
                                <span id="notification-count"
                                    class="absolute top-0 right-0 transform translate-x-1/4 -translate-y-1/4
                       bg-red-600 text-white text-[10px] rounded-full
                       min-w-[1rem] h-4 px-1 flex items-center justify-center leading-none">
                                    {{ auth()->user()->unreadNotifications->count() }}
                                </span>
                            @endif
                        </button>

                        <!-- Notification Dropdown -->
                        <div x-show="open" @click.away="open = false"
                            class="absolute left-0 top-12 w-80 max-w-sm mt-2 bg-white border rounded shadow-lg z-50 p-2 transition-all"
                            style="min-width: 300px;">

                            <h3 class="text-base font-semibold mb-2 text-gray-800">Notifications</h3>

                            @forelse(auth()->user()->unreadNotifications as $notification)
                                <div class="p-2 border-b bg-white hover:bg-gray-50 transition-colors"
                                    id="notification-{{ $notification->id }}">
                                    <div class="font-semibold">{{ $notification->data['short'] }}</div>
                                    <div class="hidden full-message mt-1 text-gray-700">
                                        {{ $notification->data['full'] }}
                                    </div>

                                    <div class="mt-2 flex justify-between text-sm text-blue-600">
                                        <button onclick="markAsRead('{{ $notification->id }}')"
                                            class="text-green-600">Read</button>
                                        <button onclick="dismissNotification('{{ $notification->id }}')"
                                            class="text-red-600">Dismiss</button>
                                    </div>
                                </div>
                            @empty
                                <div class="p-2 text-gray-500">No new notifications</div>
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
                        {{ __('Point') }}
                    </x-nav-link>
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
    <img src="{{ asset('assets/images/wacoin.webp') }}" alt="WaPoints" style="height: 28px; margin-left: 5px;">
</div>

                
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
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
    <button type="button" class="btn btn-secondary" data-bs-toggle="modal"
            data-bs-target="#paymentModal">+</button>
</div>
<div class="points ml_10 text-success d-flex align-items-center">
{{ number_format($wallet->balance, 0) }}
    <img src="{{ asset('assets/images/wacoin.webp') }}" alt="WaPoints" style="height: 28px; margin-left: 5px;">
</div>
                
                
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 dark:text-gray-500 hover:text-gray-500 dark:hover:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-900 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-900 focus:text-gray-500 dark:focus:text-gray-400 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            


        </div>

    </div>
    <div>
 <!-- Payment Modal -->
        <div id="paymentModal" class="modal" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Payment Details</h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        @php
    $user = auth()->user();
@endphp

<form id="paymentForm">
    @csrf

    {{-- Hidden fields --}}
    <input type="hidden" id="apiKey" value="{{ config('services.transactpay.api_key') }}">
    <input type="hidden" id="encryptionKey" value="{{ config('services.transactpay.encryption_key') }}">
    <input type="hidden" id="currency" value="NGN">
    <input type="hidden" id="reference" value="{{ uniqid() }}">
    <input type="hidden" id="description" value="Wallet Topup">
    <input type="hidden" id="mobile" value="{{ $user->phone ?? '' }}">
    <input type="hidden" id="country" value="NG">
    <input type="hidden" id="email" value="{{ $user->email ?? '' }}">

    {{-- Visible fields --}}
    <div class="form-group">
        <label for="amount">
            Amount (₦1 = 1₱)
            <span class="text-danger">Note: Transfer only the EXACT amount you input here!</span>
        </label>
        <input type="number" class="form-control rounded-md" id="amount" required>
    </div><br>

    <div class="form-group">
        <label for="firstName">First Name</label>
        <input type="text" class="form-control rounded-md" id="firstName" required>
    </div><br>

    <div class="form-group">
        <label for="lastName">Last Name</label>
        <input type="text" class="form-control rounded-md" id="lastName" required>
    </div><br>

    <button type="button" onclick="makePayment()" class="btn btn-success">Pay Now</button>
</form>

                    </div>
                </div>
            </div>
        </div>
        
                <script>
            // Initialize TransactPay payment
            const makePayment = async () => {
                // First save payment details
                const paymentData = {
                    amount: document.getElementById('amount').value,
                    currency: document.getElementById('currency').value,
                    reference: document.getElementById('reference').value,
                    description: document.getElementById('description').value
                };

                try {
                    const response = await fetch('/save-payment', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                                'content')
                        },
                        body: JSON.stringify(paymentData)
                    });

                    const responseText = await response.text();
                    let result;
                    try {
                        result = JSON.parse(responseText);
                    } catch (jsonError) {
                        console.error('Failed to parse JSON response:', jsonError);
                        console.log('Response text:', responseText);
                        throw new Error('Invalid server response. Please try again.');
                    }

                    if (!result?.success) {
                        throw new Error(result?.message || 'Failed to save payment details');
                    }

                    // Proceed with payment if save was successful
                    const Checkout = new window.CheckoutNS.PaymentCheckout({
                        firstName: document.getElementById('firstName').value,
                        lastName: document.getElementById('lastName').value,
                        mobile: document.getElementById('mobile').value,
                        country: document.getElementById('country').value,
                        email: document.getElementById('email').value,
                        currency: document.getElementById('currency').value,
                        amount: document.getElementById('amount').value,
                        reference: document.getElementById('reference').value,
                        merchantReference: document.getElementById('reference').value,
                        description: document.getElementById('description').value,
                        apiKey: document.getElementById('apiKey').value,
                        encryptionKey: document.getElementById('encryptionKey').value,
                        onCompleted: (data) => {
                            console.log('Payment response:', data);
                            if (data && typeof data === 'object' && data.status) {
                                const status = data.status.toLowerCase();
                                if (status === "successful") {
                                    // Verify we have required data
                                    const params = new URLSearchParams();

                                    // Add deposit ID and other payment details
                                    if (result?.deposit_id) {
                                        params.set('deposit_id', result.deposit_id);
                                        ['amount', 'currency', 'status'].forEach(key => {
                                            if (data[key] !== undefined && data[key] !== null) {
                                                params.set(key, data[key]);
                                            }
                                        });
                                    } else {
                                        console.error('Payment successful but missing deposit ID:', data);
                                        alert(
                                            'Payment successful but missing deposit ID. Please contact support.');
                                        return;
                                    }

                                    window.location.href = `/transactpay-callback?${params.toString()}`;
                                } else {
                                    console.error('Payment failed with status:', status);
                                    alert('Payment failed with status: ' + status);
                                }
                            } else {
                                console.error('Invalid payment response:', data);
                                alert('Invalid payment response received. Please try again.');
                            }
                        },
                        // onClose: () => {
                        //     // Handle payment closure
                        //     alert('Wallet Funded.')
                        // },
                        onError: (error) => {
                            // Handle payment error
                            console.error('Payment error:', error);
                            alert('Payment error occurred');
                        }
                    });
                    Checkout.init();
                } catch (error) {
                    console.error('Payment initialization failed:', error);
                    console.log('Payment data:', paymentData);
                    console.log('Form fields:', {
                        firstName: document.getElementById('firstName').value,
                        lastName: document.getElementById('lastName').value,
                        mobile: document.getElementById('mobile').value,
                        country: document.getElementById('country').value,
                        email: document.getElementById('email').value,
                        currency: document.getElementById('currency').value,
                        amount: document.getElementById('amount').value,
                        reference: document.getElementById('reference').value,
                        description: document.getElementById('description').value,
                        apiKey: document.getElementById('apiKey').value,
                        encryptionKey: document.getElementById('encryptionKey').value
                    });
                    alert('Payment initialization failed: ' + error.message);
                }
            }
        </script>
        
        <!-- Payment Button -->
        {{-- <button type="button" class="btn btn-success" data-bs-toggle="modal"
            data-bs-target="#paymentModal">Buy Point</button> --}}
            
            <!-- TransactPay integration -->
        <script src="https://payment-web-sdk.transactpay.ai/v1/checkout"></script>

        <!--<script src="https://js.paystack.co/v1/inline.js"></script>-->
        <!--<script>-->
        <!--    const paymentForm = document.getElementById('paymentForm');-->
        <!--    paymentForm.addEventListener("submit", payWithPaystack, false);-->

        <!--    function payWithPaystack(e) {-->
        <!--        e.preventDefault();-->
        <!--        let handler = PaystackPop.setup({-->
        <!--            key: "{{ env('PAYSTACK_PUBLIC_KEY') }}",-->
        <!--            email: document.getElementById('email').value,-->
                    <!--amount: document.getElementById('amount').value * 100, -->
                    <!--// Paystack expects amount in kobo-->
        <!--            onClose: function() {-->
        <!--                alert('Window closed.');-->
        <!--            },-->
        <!--            callback: function(response) {-->
        <!--                window.location.href = "{{ route('callback') }}" + response.redirecturl;-->
        <!--            }-->
        <!--        });-->
        <!--        handler.openIframe();-->
        <!--    }-->
        <!--</script>-->

    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')">
                {{ __('Home') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('ads')" :active="request()->routeIs('ads')">
                {{ __('Promotion') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('point')" :active="request()->routeIs('point')">
                {{ __('Points') }}
            </x-responsive-nav-link>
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
                <div class="font-medium text-sm text-gray-800 dark:text-gray-200">{{ Auth::user()->name }}</div>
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
