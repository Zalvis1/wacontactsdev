<x-app-layout>
    <div class="max-w-5xl mx-auto px-4 py-8">
        <!-- Breadcrumb -->
        <nav class="flex items-center space-x-2 text-sm text-gray-600 mb-4">
            <a href="{{ route('home') }}" class="hover:text-emerald-600 font-medium">Home</a>
            <span>/</span>
            <span class="text-emerald-600 font-semibold">Transactions</span>
        </nav>

        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Points & Transactions</h1>
                <p class="text-gray-500 mt-1 text-sm">
                    Earn more points by adding friends and joining groups.
                </p>
            </div>

            <button onclick="history.back()"
                class="inline-flex items-center gap-2 bg-emerald-600 text-white px-4 py-2 rounded-lg shadow-sm hover:bg-emerald-700 transition">
                <i class="fas fa-arrow-left"></i> Go Back
            </button>
        </div>

        <!-- Search & Filter Bar -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-3 mb-6">
            <div class="relative w-full sm:w-1/2">
                <input type="text" placeholder="Search by ID or reason..."
                    class="w-full rounded-lg border-gray-300 focus:border-emerald-500 focus:ring-emerald-500 px-4 py-2 text-sm dark:bg-gray-800 dark:border-gray-700 dark:text-white">
                <i class="fas fa-search absolute right-3 top-2.5 text-gray-400"></i>
            </div>

            <div class="flex items-center gap-2">
                <select class="rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white">
                    <option value="">All Types</option>
                    <option value="credit">Credit</option>
                    <option value="debit">Debit</option>
                </select>
                <select class="rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white">
                    <option value="">All Status</option>
                    <option value="completed">Completed</option>
                    <option value="pending">Pending</option>
                    <option value="failed">Failed</option>
                </select>
            </div>
        </div>

        <!-- Transactions List -->
        @if ($merged->count())
            <div class="space-y-4">
                @foreach ($merged as $data)
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:shadow-md transition">
                        <!-- Left: Details -->
                        <div class="flex-1">
                            <p class="text-sm text-gray-500">Transaction ID</p>
                            <h3 class="text-gray-800 dark:text-gray-100 font-semibold">{{ $data->id }}</h3>
                            <p class="text-xs text-gray-400 mt-1">
                                {{ \Carbon\Carbon::parse($data->created_at)->format('Y-m-d H:i') }}
                            </p>
                        </div>

                        <!-- Middle: Amount -->
                        <div class="text-center">
                            <span class="block text-lg font-semibold text-gray-800 dark:text-gray-100">
                                ₦{{ number_format($data->amount, 2) }}
                            </span>
                        </div>

                        <!-- Right: Status & Type -->
                        <div class="flex flex-col sm:items-end gap-2">
                            @if($data->source == 'transaction')
                                <span class="
                                    inline-flex items-center px-2.5 py-1 text-xs font-semibold rounded-full
                                    @if ($data->status == 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($data->status == 'completed' || $data->status == 'successfull') bg-green-100 text-green-800
                                    @elseif($data->status == 'declined') bg-red-100 text-red-800
                                    @endif
                                ">
                                    {{ ucfirst($data->status) ?? 'N/A' }}
                                </span>
                                <span class="
                                    inline-flex items-center px-2.5 py-1 text-xs font-semibold rounded-full
                                    @if ($data->transaction_type == 'credit') bg-emerald-100 text-emerald-800
                                    @elseif($data->transaction_type == 'debit') bg-red-100 text-red-800
                                    @endif
                                ">
                                    {{ ucfirst($data->transaction_type) }}
                                </span>
                            @elseif($data->source == 'wallet')
                                <span class="
                                    inline-flex items-center px-2.5 py-1 text-xs font-semibold rounded-full
                                    @if (isset($data->transaction_type) && $data->transaction_type == 'credit') bg-emerald-100 text-emerald-800
                                    @elseif (isset($data->transaction_type) && $data->transaction_type == 'debit') bg-red-100 text-red-800
                                    @elseif (isset($data->type) && $data->type == 'credit') bg-emerald-100 text-emerald-800
                                    @elseif (isset($data->type) && $data->type == 'debit') bg-red-100 text-red-800
                                    @endif
                                ">
                                    {{ ucfirst($data->transaction_type ?? $data->type ?? 'N/A') }}
                                </span>
                                @if ($data->reason)
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        {{ $data->reason }}
                                    </p>
                                @endif
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination (optional if paginated) -->
            <div class="mt-8">
                {{ $merged->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-16 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                <i class="fas fa-receipt text-5xl text-gray-300 mb-4"></i>
                <p class="text-gray-500 text-lg font-medium">No transactions found.</p>
                <p class="text-gray-400 text-sm mt-1">You haven't made or received any transactions yet.</p>
                <a href="{{ route('home') }}"
                   class="inline-flex items-center gap-2 mt-6 bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 transition">
                    <i class="fas fa-home"></i> Go to Home
                </a>
            </div>
        @endif
    </div>
</x-app-layout>
