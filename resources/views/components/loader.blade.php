<!-- 🌿 Wacontacts Global Loader -->
<div
    x-data="{ show: true }"
    x-show="show"
    x-transition.opacity.duration.400ms
    id="page-loader" 
    class="fixed inset-0 flex items-center justify-center bg-white/90 z-[9999]"
    x-init="setTimeout(() => show = false, 1200)"
>
    <div class="flex flex-col items-center space-y-3">
        <img src="{{ asset('assets/images/logo_mow.webp') }}" width="80"
    height="80"  class="w-14 h-14 animate-pulse" alt="Loading...">
        <div class="w-32 h-2 bg-gray-200 rounded-full overflow-hidden">
            <div class="w-1/3 h-full bg-green-500 rounded-full animate-loader-bar"></div>
        </div>
        <p class="text-sm text-gray-600 font-medium">Preparing Wacontacts...</p>
    </div>
</div>
<style>
@keyframes loader-bar {
  0%, 100% { transform: translateX(0); }
  50% { transform: translateX(200%); }
}
.animate-loader-bar {
  animation: loader-bar 1.8s ease-in-out infinite;
}
</style>
