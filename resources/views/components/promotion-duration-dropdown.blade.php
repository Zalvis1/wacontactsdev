<!-- resources/views/components/promotion-duration-dropdown.blade.php -->
<div
    x-data="{ open: false, selected: '', value: '' }"
    class="relative w-full"
>
    <!-- Trigger -->
    <button
        type="button"
        @click="open = !open"
        class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 text-left shadow-sm hover:shadow-md transition flex justify-between items-center focus:outline-none focus:ring-2 focus:ring-green-500"
    >
        <div class="flex items-center space-x-2 text-gray-700 font-medium">
            <template x-if="selected">
                <span class="flex items-center">
                    <span x-text="selected"></span>
                    <img
                        src="{{ asset('assets/images/wacoin.webp') }}"
                        alt="WaCoin"
                        class="h-5 w-5 ml-2"
                    >
                </span>
            </template>
            <template x-if="!selected">
                <span class="text-gray-500">Select Promotion Duration</span>
            </template>
        </div>
        <svg
            class="w-5 h-5 text-gray-400 transition-transform duration-200"
            :class="open ? 'rotate-180' : ''"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
        >
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M19 9l-7 7-7-7"
            />
        </svg>
    </button>

    <!-- Dropdown list -->
    <ul
        x-show="open"
        @click.away="open = false"
        x-transition
        class="absolute z-20 mt-2 w-full bg-white border border-gray-200 rounded-xl shadow-lg max-h-64 overflow-y-auto"
    >
        @foreach ($options as $option)
            <li
                @click.prevent="
                    selected = '{{ $option['label'] }}';
                    value = '{{ $option['value'] }}';
                    open = false
                "
                class="px-4 py-3 hover:bg-green-50 cursor-pointer flex items-center justify-between transition"
            >
                <span class="text-gray-700 font-medium">{{ $option['label'] }}</span>
                <img
                    src="{{ asset('assets/images/wacoin.webp') }}"
                    alt="WaPoint"
                    class="h-5 w-5"
                >
            </li>
        @endforeach
    </ul>

    <input type="hidden" name="duration" x-model="value" required>
    <p class="text-xs text-gray-500 mt-2 italic">💡 Use WaPoints to promote — only for Basic plan</p>
</div>
