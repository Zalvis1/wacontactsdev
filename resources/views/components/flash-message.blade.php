@props(['duration' => 4000, 'persistent' => false])

@php
    $closeIcon = '
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd"
                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                clip-rule="evenodd" />
        </svg>';
@endphp

@php
    $messages = [];
    $types = [];
    if ($errors->any()) {
        $messages = $errors->all();
        $types = array_fill(0, count($messages), 'error');
    }
    if (session('error')) {
        $errArray = (array) session('error');
        $messages = array_merge($messages, $errArray);
        $types = array_merge($types, array_fill(0, count($errArray), 'error'));
    }
    if (session('success')) {
        $successArray = (array) session('success');
        $messages = array_merge($messages, $successArray);
        $types = array_merge($types, array_fill(0, count($successArray), 'success'));
    }
@endphp

@foreach ($messages as $index => $msg)
<div
    x-data="{ show: true }"
    @if(!$persistent)x-init="setTimeout(() => show = false, {{ $duration }})"@endif
    x-show="show"
    x-transition:enter="transform ease-out duration-300"
    x-transition:enter-start="opacity-0 translate-y-3"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transform ease-in duration-300"
    x-transition:leave-start="opacity-100 translate-y-0"
    x-transition:leave-end="opacity-0 translate-y-3"
    class="fixed top-5 right-5 w-80 z-[9999] rounded-lg shadow-xl border-l-4 overflow-hidden
           bg-white text-gray-900 dark:bg-[#1d1f21] dark:text-gray-200"
    :class="{
        'border-green-500': '{{ $types[$index] }}' === 'success',
        'border-red-500': '{{ $types[$index] }}' === 'error',
        'border-yellow-500': '{{ $types[$index] }}' === 'warning',
    }"
>
    <div class="flex items-start space-x-3 px-4 py-3 relative break-words">

        <!-- Icons -->
        <template x-if="'{{ $types[$index] }}' === 'success'">
            <i class="fa-solid fa-circle-check text-green-500 text-lg"></i>
        </template>

        <template x-if="'{{ $types[$index] }}' === 'error'">
            <i class="fa-solid fa-circle-xmark text-red-500 text-lg"></i>
        </template>

        <template x-if="'{{ $types[$index] }}' === 'warning'">
            <i class="fa-solid fa-triangle-exclamation text-yellow-500 text-lg"></i>
        </template>

        <!-- Message -->
        <p class="text-[14px] font-medium leading-snug break-words">{{ $msg }}</p>

        <!-- Close button -->
        <button
            @click="show = false"
            class="absolute right-3 top-2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300"
        >
            {!! $closeIcon !!}
        </button>
    </div>
</div>
@endforeach
