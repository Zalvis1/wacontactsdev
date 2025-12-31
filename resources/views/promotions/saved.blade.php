@php
    $seoTitle = 'Saved Promotions | WaContacts';
    $seoDescription = 'View and manage your saved WhatsApp business listings on WaContacts.';
@endphp

<x-guest-explore
    :title="$seoTitle"
    :metaDescription="$seoDescription"
>

<div class="min-h-screen bg-gray-50">

    {{-- HEADER --}}
    <div class="bg-white border-b px-4 py-4">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <h1 class="text-xl font-semibold text-gray-800 flex items-center gap-2">
                <i class="fas fa-bookmark text-emerald-600"></i>
                Saved Promotions
            </h1>

            <a href="{{ route('explore') }}"
                class="text-sm bg-emerald-100 text-emerald-700 px-3 py-2 rounded-lg hover:bg-emerald-200">
                Browse More
            </a>
        </div>
    </div>

    {{-- CONTENT --}}
    <div class="max-w-7xl mx-auto p-6">

        @if ($promotions->count())

            {{-- REUSE EXISTING PROMOTION CARDS --}}
            @include('partials.explore-cards', [
                'promotions' => $promotions
            ])

            {{-- PAGINATION --}}
            <div class="mt-6">
                {{ $promotions->links() }}
            </div>

        @else
            {{-- EMPTY STATE --}}
            <div class="text-center py-20">
                <i class="fas fa-bookmark text-5xl text-gray-300 mb-4"></i>
                <h2 class="text-lg font-semibold text-gray-700 mb-2">
                    No saved promotions yet
                </h2>
                <p class="text-gray-500 mb-6">
                    Save listings to quickly find them later.
                </p>

                <a href="{{ route('explore') }}"
                    class="inline-block bg-emerald-600 text-white px-6 py-3 rounded-lg hover:bg-emerald-700">
                    Explore Listings
                </a>
            </div>
        @endif

    </div>
</div>

</x-guest-explore>
