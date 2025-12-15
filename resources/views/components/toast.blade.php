<!-- 🌿 Wacontacts Toast Notifications -->
<div
    x-data="{ show: false, message: '', type: 'success' }"
    x-show="show"
    x-transition.duration.300ms
    @toast.window="message = $event.detail.message; type = $event.detail.type; show = true; setTimeout(() => show = false, 4000)"
    class="fixed top-5 right-5 w-80 bg-white shadow-lg rounded-xl border-l-4 z-[9999]"
    :class="{
        'border-green-500': type === 'success',
        'border-yellow-500': type === 'warning',
        'border-red-500': type === 'error'
    }"
>
    <div class="flex items-center space-x-3 p-3">
        <div>
            <template x-if="type === 'success'">
                <i class="fa-solid fa-circle-check text-green-500 text-xl"></i>
            </template>
            <template x-if="type === 'warning'">
                <i class="fa-solid fa-triangle-exclamation text-yellow-500 text-xl"></i>
            </template>
            <template x-if="type === 'error'">
                <i class="fa-solid fa-circle-xmark text-red-500 text-xl"></i>
            </template>
        </div>
        <p class="text-sm font-medium text-gray-800" x-text="message"></p>
    </div>
</div>
