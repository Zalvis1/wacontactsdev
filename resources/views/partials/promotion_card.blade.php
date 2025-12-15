<div class="bg-white dark:bg-gray-950 border border-gray-200 dark:border-gray-800 rounded-2xl overflow-hidden hover:shadow-lg hover:-translate-y-1 transition relative group">
    {{-- Badge --}}
    @if($promotion->plan === 'featured')
        <span class="absolute top-3 left-3 bg-yellow-400 text-white text-xs font-semibold px-3 py-1 rounded-full shadow">Featured</span>
    @elseif($promotion->plan === 'premium')
        <span class="absolute top-3 left-3 bg-purple-600 text-white text-xs font-semibold px-3 py-1 rounded-full shadow">Premium</span>
    @endif

    {{-- Three dots menu --}}
    <div class="absolute top-3 right-3">
        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open" class="p-1 hover:bg-gray-200 dark:hover:bg-gray-700 rounded-full transition">
                <i class="fas fa-ellipsis-v text-gray-500"></i>
            </button>
            <div x-show="open" @click.away="open = false" x-transition class="absolute right-0 mt-2 w-36 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded shadow-lg z-50">
                <ul class="py-1 text-sm text-gray-700 dark:text-gray-200">
                    <li><a href="#" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700">Like</a></li>
                    <li><a href="#" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700">Report</a></li>
                    <li><a href="#" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700">Save</a></li>
                </ul>
            </div>
        </div>
    </div>

    <img src="{{ asset('public/' . $promotion->image) }}" alt="{{ $promotion->name }}" class="w-full h-48 object-cover group-hover:scale-105 transition">
    <div class="p-5">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 truncate">{{ $promotion->name }}</h3>
        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1 line-clamp-2">{{ $promotion->description }}</p>

        {{-- Tags --}}
        @if($promotion->tags)
            <div class="mt-2 flex flex-wrap gap-1">
                @foreach(explode(',', $promotion->tags) as $tag)
                    <span class="text-xs bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 px-2 py-0.5 rounded-full">#{{ trim($tag) }}</span>
                @endforeach
            </div>
        @endif

        <div class="mt-5 flex justify-between items-center">
            <a href="{{ route('showPromotion', $promotion->slug) }}" class="text-sm text-emerald-600 hover:underline">View Details</a>
        </div>
    </div>
</div>
