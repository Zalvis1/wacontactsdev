<!-- resources/views/components/promotion-duration-dropdown.blade.php -->
<div
    x-data="{ open: false, selected: '', value: '' }"
    class="relative w-full"
>
    {{--
        🔹 MODIFIED: Use a real input as trigger instead of a button for proper HTML validation
        🔹 Input is readonly, visually styled like the button, participates in validation
        🔹 SR-only input (tabindex=-1) is still included to satisfy form requirements
    --}}
    <input
        type="text"
        name="duration"
        x-model="selected"
        readonly
        required
        placeholder="Select Promotion Duration"
        @click="open = !open"
        class="w-full bg-white border border-black-200 rounded-xl px-4 py-3 shadow-sm hover:shadow-md transition focus:outline-none focus:ring-2 focus:ring-green-500 cursor-pointer text-left flex justify-between items-center"
    >

    {{-- Dropdown list --}}
    <ul
        x-show="open"
        @click.away="open = false"
        x-transition
        class="absolute z-20 mt-2 w-full bg-white border border-black-200 rounded-xl shadow-lg max-h-64 overflow-y-auto"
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
                <span class="text-black-700 font-medium">{{ $option['label'] }}</span>
                <img
                    src="{{ asset('assets/images/wacoin.webp') }}"
                    alt="WaPoint"
                    class="h-5 w-5"
                >
            </li>
        @endforeach
    </ul>

    {{--
        🔹 MODIFIED: Removed hidden input, replaced with sr-only input for validation
        🔹 Browser will enforce required, invisible to user
    --}}
    <input
        name="duration"
        x-model="value"
        type="text"
        required
        class="sr-only"
        tabindex="-1"
    >

    <p class="text-xs text-black-500 mt-2 italic">
        💡 Use WaPoints to promote — only for Basic plan
    </p>
</div>
