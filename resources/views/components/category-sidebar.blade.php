{{-- resources/views/components/category-sidebar.blade.php --}}

<aside
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    class="fixed md:relative z-30 w-72 bg-white border-r shadow-lg transform transition-transform duration-300 md:translate-x-0"
>
    <div class="flex justify-between items-center px-5 py-4 bg-emerald-600 text-white">
        <h2 class="font-semibold text-lg">Categories</h2>
        <button @click="sidebarOpen = false" class="md:hidden">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <nav class="p-4 space-y-2 overflow-y-auto">
        <a href="{{ route('explore') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-emerald-50 font-medium">
            <i class="fas fa-layer-group text-emerald-600"></i>
            All Categories
        </a>

        @foreach($categories as $category)
            <a href="{{ route('category.show', $category->slug) }}"
               class="flex justify-between items-center px-3 py-2 rounded-lg hover:bg-emerald-50">
                <span class="flex items-center gap-2">
                    <i class="{{ $category->icon ?? 'fas fa-tag' }} text-emerald-600"></i>
                    {{ $category->name }}
                </span>

                @if($category->promotions_count)
                    <span class="text-xs bg-emerald-100 text-emerald-700 px-2 rounded-full">
                        {{ $category->promotions_count }}
                    </span>
                @endif
            </a>
        @endforeach
    </nav>
</aside>
