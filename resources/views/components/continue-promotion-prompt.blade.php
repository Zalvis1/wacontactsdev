@if (session('payment_state') === 'paid')
    <div x-data="{ show: true }" x-show="show" x-cloak
        class="fixed inset-0 z-40 flex items-center justify-center bg-black/40 backdrop-blur-sm">
        <div x-transition
            class="relative bg-white rounded-2xl shadow-xl max-w-md w-full p-6 text-center animate-fade-in">
            <!-- Close Button -->
            <button
                @click="
        fetch('{{ route('promotions.cancel-resume') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        }).then(() => {
            show = false
        })
    "
                class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 transition" title="Cancel promotion">
                ✕
            </button>


            <div class="flex justify-center mb-4">
                <div class="h-14 w-14 rounded-full bg-green-100 flex items-center justify-center">
                    <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
            </div>

            <h2 class="text-xl font-semibold text-gray-800 mb-2">
                Payment Successful 🎉
            </h2>

            <p class="text-gray-600 mb-6">
                Your wallet has been funded. You can now continue creating your promotion.
            </p>

            <!-- Continue -->
            <form method="POST" action="{{ route('promotions.resume') }}" x-data="{ submitting: false }" @submit="submitting = true">
    @csrf
    <button type="submit"
        class="w-full bg-green-600 text-white px-6 py-3 rounded-xl text-lg font-medium shadow hover:bg-green-700 transition"
        :disabled="submitting"
    >
        <span x-text="submitting ? 'Resuming…' : '🚀 Continue Promotion'"></span>
    </button>
</form>


            <p class="text-sm text-gray-400 mt-4">
                Closing this will cancel the current promotion setup.
            </p>
        </div>
    </div>
@endif
