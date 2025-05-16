<!-- resources/views/components/promotion-duration-dropdown.blade.php -->
<div x-data="{ open: false, selected: '', value: '' }" class="relative w-full">
    <div @click="open = !open" class="w-full bg-white border border-gray-300 rounded-lg shadow-sm px-4 py-2 text-left cursor-pointer flex justify-between items-center">
        <div class="flex items-center space-x-2">
            <template x-if="selected">
                <span class="flex items-center">
                    <span x-text="selected"></span>
                    <img src="{{ asset('assets/images/wacoin.webp') }}" alt="WaCoin" class="h-5 w-5 ml-2">
                </span>
            </template>
            <template x-if="!selected">
                <span>Select Promotion Duration</span>
            </template>
        </div>
        <svg class="w-5 h-5 ml-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </div>

    <ul x-show="open" @click.away="open = false" class="absolute z-10 mt-2 w-full bg-white border border-gray-300 rounded-lg shadow-lg max-h-60 overflow-y-auto">
        @foreach ($options as $option)
            <li @click.prevent="
                    selected = '{{ $option['label'] }}';
                    value = '{{ $option['value'] }}';
                    open = false
                "
                class="px-4 py-2 hover:bg-gray-100 cursor-pointer flex items-center justify-between">
                <span>{{ $option['label'] }}</span>
                <img src="{{ asset('assets/images/wacoin.webp') }}" alt="WaPoint" class="h-5 w-5">
            </li>
        @endforeach
    </ul>

    <input type="hidden" name="duration" x-model="value" required>
    <p class="text-sm text-gray-500 mt-1">💡 Use WaPoints to promote</p>
</div>
