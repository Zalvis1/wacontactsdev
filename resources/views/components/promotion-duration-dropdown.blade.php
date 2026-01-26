<!-- resources/views/components/promotion-duration-dropdown.blade.php -->
<div x-data="{ open: false, selected: '6 hours', value: '6 hours' }" class="relative w-full">
    <button type="button" @click="open = !open"
        class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 shadow-sm hover:shadow-md transition focus:outline-none focus:ring-2 focus:ring-green-500 cursor-pointer text-left flex justify-between items-center">
        <span x-text="selected || 'Select Promotion Duration'" class="text-gray-700"></span>
        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
        </svg>
    </button>

    {{-- Dropdown list --}}
    <ul x-show="open" @click.away="open = false" x-transition
        class="absolute z-20 mt-2 w-full bg-white border border-gray-200 rounded-xl shadow-lg max-h-64 overflow-y-auto">
        @foreach ($options as $option)
            <li @click.prevent="
                    selected = '{{ $option['label'] }}';
                    value = '{{ $option['value'] }}';
                    open = false
                "
                class="px-4 py-3 hover:bg-green-50 cursor-pointer flex items-center justify-between transition">
                <span class="text-gray-700 font-medium">{{ $option['label'] }}</span>
                <img src="{{ asset('assets/images/wacoin.webp') }}" alt="WaPoint" class="h-5 w-5">
            </li>
        @endforeach
    </ul>

    <input name="duration" x-model="value" type="hidden" required
        x-watch="$dispatch('duration-changed', { value: value })">

    <p class="text-xs text-gray-500 mt-2 italic">
        💡 Use WaPoints to promote — only for Basic plan
    </p>
</div>
