<!-- 🌙 Wallet Funding Modal -->
<div x-show="openPaymentModal" x-cloak>
    <div x-transition.opacity @click.self="openPaymentModal = false"
        class="fixed inset-0 bg-black/40 backdrop-blur-sm z-50 flex items-center justify-center"
    x-init="
    if ('{{ session('payment_state') }}' === 'awaiting_payment') {
        openPaymentModal = true;
    } else {
        openPaymentModal = false;
    }
"

>
        <div x-transition.scale class="bg-white dark:bg-gray-900 rounded-2xl shadow-2xl w-full max-w-md p-6 relative"
            x-data="{ paymentMethod: 'paystack' }">
            {{-- <button @click="openPaymentModal = false"
                class="absolute top-3 right-3 text-gray-400 hover:text-gray-600 text-xl">&times;</button> --}}

<button
    @click="
        fetch('{{ route('promotions.cancel-resume') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            }
        }).then(() => {
            openPaymentModal = false;
        });
    "
    class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 text-2xl"
>
    &times;
</button>



                @if(session('payment_state') === 'awaiting_payment')
    <div class="alert alert-warning mb-3 text-gray-400">
        You need to deposit
        <strong>₦{{ number_format(session('shortfall')) }}</strong>
        to continue with your promotion.
    </div>
@endif


            <h2 class="text-lg font-semibold text-green-700 mb-1">Fund Your Wallet</h2>
            <p class="text-sm text-gray-500 mb-5">₦1 = 1 WaContact Point</p>

            <form id="paymentForm" class="space-y-4">
                @csrf

                <!-- Payment Method Selector -->
                <div>
                    <label class="text-sm font-medium text-gray-600">Choose Payment Method</label>
                    <select name="paymentMethod" x-model="paymentMethod"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 outline-none">
                        <option value="paystack" selected>Paystack</option>
                        <option value="flutterwave">Flutterwave</option>
                        <option value="transactpay">TransactPay</option>
                    </select>
                </div>

                <!-- Amount -->
                <div>
                    <label class="text-sm font-medium text-gray-600">Amount</label>
                    <input type="number" name="amount" min="100" required         value="{{ session('shortfall') ?? '' }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 outline-none">
                </div>



                <!-- 🧍 Only show for TransactPay -->
                <div x-show="paymentMethod === 'transactpay'" x-transition>
                    <div class="grid grid-cols-2 gap-4 mt-2">
                        <div>
                            <label class="text-sm font-medium text-gray-600">First Name</label>
                            <input type="text" name="firstName" required
                                value="{{ auth()->user()->first_name ?? '' }}"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 outline-none">
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-600">Last Name</label>
                            <input type="text" name="lastName" required value="{{ auth()->user()->last_name ?? '' }}"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 outline-none">
                        </div>
                    </div>
                </div>

                <!-- Submit -->
                <button type="button" onclick="handlePaymentSelection()"
                    class="w-full bg-green-600 text-white font-semibold py-2 rounded-lg hover:bg-green-700 transition">
                    Proceed to Payment
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Payment SDK -->
<script src="https://payment-web-sdk.transactpay.ai/v1/checkout"></script>

<script>
    async function handlePaymentSelection() {

        // 🔥 TikTok AddPaymentInfo event
  if (typeof ttq !== 'undefined') {
    ttq.track('AddPaymentInfo', {
      content_type: 'deposit',
      description: 'User proceeded to payment'
    });
  }

        const form = document.getElementById('paymentForm');
        const fd = new FormData(form);
        const amount = parseFloat(fd.get('amount'));
        const paymentMethod = fd.get('paymentMethod');

        if (isNaN(amount) || amount < 100) {
            window.dispatchEvent(new CustomEvent('toast', {
                detail: {
                    message: 'Minimum amount is ₦100',
                    type: 'warning'
                }
            }));
            return;
        }

        if (paymentMethod === 'paystack') {
            return handlePaystack(fd);
        } else if (paymentMethod === 'flutterwave') {
            return handleFlutterwave(fd);
        } else {
            return handleTransactPay(fd);
        }
    }

    /* 🟢 PAYSTACK PAYMENT */
 async function handlePaystack(fd) {
        const response = await fetch("{{ route('paystack.initialize') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: fd
    })

        const data = await response.json();
        if (data.authorization_url) {
            window.location.href = data.authorization_url;
        } else {
            window.dispatchEvent(new CustomEvent('toast', {
                detail: {
                    message: 'Paystack init failed',
                    type: 'error'
                }
            }));
        }
    }


    /* 🟡 FLUTTERWAVE PAYMENT */
    async function handleFlutterwave(fd) {
        const response = await fetch("{{ route('flutterwave.initialize') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: fd
        });

        const data = await response.json();
        if (data.authorization_url) {
            window.location.href = data.authorization_url;
        } else {
            window.dispatchEvent(new CustomEvent('toast', {
                detail: {
                    message: 'Flutterwave init failed',
                    type: 'error'
                }
            }));
        }
    }

    /* 🏦 TRANSACTPAY PAYMENT */
    async function handleTransactPay(fd) {
        const form = document.getElementById('paymentForm');
        const amount = parseFloat(fd.get('amount'));

        const response = await fetch("{{ route('wallet.deposits') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: fd
        });

        const {
            reference
        } = await response.json();

        const Checkout = new window.CheckoutNS.PaymentCheckout({
            firstName: fd.get('firstName'),
            lastName: fd.get('lastName'),
            email: "{{ auth()->user()->email }}",
            country: "NG",
            currency: "NGN",
            amount,
            reference,
            apiKey: "{{ config('services.transactpay.api_key') }}",
            encryptionKey: "{{ config('services.transactpay.encryption_key') }}",
            onCompleted: async () => {
                window.dispatchEvent(new CustomEvent('toast', {
                    detail: {
                        message: 'Payment completed successfully!',
                        type: 'success'
                    }
                }));
                form.reset();
                document.getElementById('wallet-balance').textContent = (
                    parseInt(document.getElementById('wallet-balance').textContent) + amount
                ).toLocaleString();
                // Dispatch payment success event for resubmitting promotion
                window.dispatchEvent(new CustomEvent('paymentSuccess'));
            },
            onError: err => window.dispatchEvent(new CustomEvent('toast', {
                detail: {
                    message: err.message,
                    type: 'error'
                }
            }))
        });

        Checkout.init();
    }
</script>
