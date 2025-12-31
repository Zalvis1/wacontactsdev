{{-- resources/views/components/category-pill.blade.php --}}

@if($slug)
    <a
        href="{{ route('category.show', $slug) }}"
        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold
               bg-emerald-100 text-emerald-700 border border-emerald-200
               hover:bg-emerald-200 transition"
    >
        <i class="fas fa-tags text-emerald-600 text-xs"></i>
        {{ $name }}
    </a>
@else
    <span
        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold
               bg-gray-100 text-gray-700 border border-gray-200"
    >
        <i class="fas fa-tags text-gray-500 text-xs"></i>
        {{ $name }}
    </span>
@endif
