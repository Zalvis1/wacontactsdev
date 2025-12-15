<div class="bg-white dark:bg-gray-950 border border-gray-200 dark:border-gray-800 rounded-2xl overflow-hidden hover:shadow-lg hover:-translate-y-1 transition relative group">
    <img src="{{ asset('public/' . $promotion->image) }}" alt="{{ $promotion->name }}" class="w-full h-48 object-cover group-hover:scale-105 transition">
    <div class="p-5">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 truncate">{{ $promotion->name }}</h3>
        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1 line-clamp-2">{{ $promotion->description }}</p>

        <div class="mt-5 flex justify-between items-center">
            <form method="POST" action="{{ route('join.group') }}">
                @csrf
                <input type="hidden" name="grouppromotion_id" value="{{ $promotion->id }}">
                <button type="submit" class="text-emerald-600 text-sm font-medium hover:underline">Join Group</button>
            </form>
            <a href="{{ route('showGroupPromotion', $promotion->slug) }}" class="text-sm text-emerald-600 hover:underline">View Details</a>
        </div>
    </div>
</div>
