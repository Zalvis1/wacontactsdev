<x-app-layout>
    <div class="p-6 max-w-4xl mx-auto">
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-emerald-600">Edit Group Promotion</h2>
            <a href="{{ route('ads') }}"
               class="flex items-center gap-2 text-gray-600 hover:text-emerald-600 transition">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Promotions</span>
            </a>
        </div>

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="bg-red-50 border border-red-300 text-red-700 p-4 rounded-lg mb-4">
                <h3 class="font-semibold mb-2">Please fix the following:</h3>
                <ul class="list-disc list-inside space-y-1 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <x-success-message :message="session('success')" />
        <x-error-message :message="session('error')" />

        <!-- Group Promotion Form -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
            <form action="{{ route('groupromotion.update', $groupPromotion->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Group Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Group Promotion Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="name" name="name" required
                           value="{{ old('name', $groupPromotion->name) }}"
                           class="mt-1 block w-full rounded-lg border-gray-300 focus:border-emerald-500 focus:ring-emerald-500 dark:bg-gray-900 dark:border-gray-700 dark:text-white">
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Description <span class="text-gray-400 text-sm">(optional)</span>
                    </label>
                    <textarea id="description" name="description" rows="4"
                              class="mt-1 block w-full rounded-lg border-gray-300 focus:border-emerald-500 focus:ring-emerald-500 dark:bg-gray-900 dark:border-gray-700 dark:text-white"
                              placeholder="Describe your group...">{{ old('description', $groupPromotion->description) }}</textarea>
                </div>

                <!-- Link -->
                <div>
                    <label for="link" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Group Link <span class="text-gray-400 text-sm">(optional)</span>
                    </label>
                    <input type="url" id="link" name="link"
                           value="{{ old('link', $groupPromotion->link) }}"
                           placeholder="https://chat.whatsapp.com/..."
                           class="mt-1 block w-full rounded-lg border-gray-300 focus:border-emerald-500 focus:ring-emerald-500 dark:bg-gray-900 dark:border-gray-700 dark:text-white">
                </div>

                <!-- Image Upload -->
                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Group Image <span class="text-gray-400 text-sm">(optional)</span>
                    </label>
                    <input type="file" id="image" name="image" accept="image/*"
                           class="mt-1 block w-full text-sm text-gray-700 dark:text-gray-300 file:mr-4 file:py-2 file:px-4
                                  file:rounded-full file:border-0 file:text-sm file:font-semibold
                                  file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100
                                  dark:file:bg-gray-700 dark:file:text-gray-200 dark:hover:file:bg-gray-600">

                    @if ($groupPromotion->image)
                        <div class="mt-4">
                            <label class="block text-sm text-gray-600 dark:text-gray-400 mb-2">Current Image:</label>
                            <img src="{{ \App\Helpers\CdnUrlHelper::uploadUrl($groupPromotion->image) }}" 
                                 alt="Current Image"
                                 class="w-40 h-40 object-cover rounded-lg border border-gray-200 dark:border-gray-700">
                        </div>
                    @endif
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-between pt-4 border-t border-gray-100 dark:border-gray-700">
                    <button type="submit"
                            class="inline-flex items-center gap-2 bg-emerald-600 text-white px-5 py-2.5 rounded-lg
                                   hover:bg-emerald-700 focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition">
                        <i class="fas fa-save"></i>
                        <span>Update Group</span>
                    </button>

                    <a href="{{ route('ads') }}"
                       class="inline-flex items-center gap-2 text-red-600 hover:text-red-700 font-medium">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
