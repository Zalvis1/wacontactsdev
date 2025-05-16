@if ($message)
    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 10000)" x-show="show"
        x-transition:enter="transition ease-out duration-300" 
        x-transition:enter-start="opacity-0 transform -translate-y-4"
        x-transition:enter-end="opacity-100 transform translate-y-0" 
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 transform translate-y-0"
        x-transition:leave-end="opacity-0 transform -translate-y-4"
        class="fixed top-4 right-4 bg-white border border-success text-success px-6 py-4 rounded-lg shadow-lg flex items-center space-x-4 z-[9999]"
        role="alert">
        <span>{{ $message }}</span>
        <button @click="show = false"
            class="p-1 hover:bg-success hover:bg-opacity-25 rounded-full transition-colors duration-200">
            <svg class="w-10 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                    d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                    clip-rule="evenodd" />
            </svg>
        </button>
    </div>
@endif
