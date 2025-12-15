<x-admin-layout>

    @include('layouts.adminheader')

    <div class="d-flex align-items-stretch">
        @include('layouts.adminnav')

        <div class="page-content">
            <!-- Page Header -->
            <div class="page-header border-bottom mb-4">
                <div class="container-fluid d-flex justify-content-between align-items-center py-3">
                    <h2 class="h5 mb-0">Create New Promotion</h2>
                    <a href="{{ route('admin.promotions.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Back
                    </a>
                </div>
            </div>

            <!-- Breadcrumb -->
            <div class="container-fluid mb-3">
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin') }}">Home</a></li>
                    <li class="breadcrumb-item active">Create Promotion</li>
                </ul>
            </div>

            <!-- Create Form -->
            <div class="container py-10">
                <div class="bg-white shadow-lg rounded-2xl p-8 mx-auto max-w-3xl border border-gray-100">
                    <h1 class="text-3xl font-semibold mb-8 text-gray-800 flex items-center gap-2">
                        <i class="fas fa-bullhorn text-indigo-600"></i>
                        Add New Promotion
                    </h1>

                    {{-- Flash Messages --}}
                    @if (session('success'))
                        <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded mb-6">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded mb-6">
                            <ul class="list-disc list-inside space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.promotions.store') }}" enctype="multipart/form-data"
                        class="space-y-6">
                        @csrf
                        <input type="hidden" name="user_id" value="{{ auth()->id() }}">

                        {{-- Promotion Name --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Promotion Name <span class="text-red-600">*</span>
                            </label>
                            <input type="text" name="name"
                                class="w-full border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 rounded-lg px-4 py-2.5 shadow-sm"
                                placeholder="e.g. 50% Off Summer Sale" required>
                        </div>

                        {{-- Phone --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Phone Number</label>
                            <input type="text" name="phone"
                                class="w-full border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 rounded-lg px-4 py-2.5 shadow-sm"
                                placeholder="+234 812 345 6789">
                        </div>

                        {{-- Description --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
                            <textarea name="description" rows="3"
                                class="w-full border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 rounded-lg px-4 py-2.5 shadow-sm resize-none"
                                placeholder="Write a short description..."></textarea>
                        </div>

                        {{-- Image --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Promotion Image</label>
                            <input type="file" name="image" accept="image/*"
                                class="block w-full text-sm text-gray-700 border border-gray-300 rounded-lg cursor-pointer focus:outline-none file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        </div>

                        {{-- Gender --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Gender</label>
                            <select name="gender"
                                class="w-full border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 rounded-lg px-4 py-2.5 shadow-sm">
                                <option value="">-- Select Gender --</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="unisex">Unisex</option>
                            </select>
                        </div>

                        {{-- State --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">State</label>
                            <x-select-state-input name="state"
                                class="w-full border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 rounded-lg px-4 py-2.5 shadow-sm" />
                        </div>

                        {{-- Duration --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Duration (days)</label>
                            <input type="number" name="duration" min="1"
                                class="w-full border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 rounded-lg px-4 py-2.5 shadow-sm"
                                placeholder="e.g. 7">
                        </div>

                        {{-- Status --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                            <select name="status"
                                class="w-full border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 rounded-lg px-4 py-2.5 shadow-sm">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="pending">Pending</option>
                            </select>
                        </div>

                        {{-- Expiration --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Expires At</label>
                            <input type="date" name="expires_at"
                                class="w-full border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 rounded-lg px-4 py-2.5 shadow-sm">
                        </div>

                        {{-- Category --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Category <span class="text-red-600">*</span>
                            </label>
                            <div class="flex items-center gap-2">
                                <select name="category_id"
                                    class="flex-1 border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 rounded-lg px-4 py-2.5 shadow-sm"
                                    required>
                                    <option value="">-- Select Category --</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                <button type="button"
                                    class="bg-green-500 hover:bg-green-600 text-white px-4 py-2.5 rounded-lg shadow transition"
                                    data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                                    + New
                                </button>
                            </div>
                        </div>

                        {{-- Submit --}}
                        <div class="pt-6 flex justify-end">
                            <button
                                class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-2.5 rounded-lg shadow-md transition">
                                <i class="fas fa-save mr-1"></i> Save Promotion
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Adding Category -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-lg">
            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf

                <!-- Header -->
                <div class="modal-header bg-indigo-600 text-white">
                    <h5 class="modal-title fw-semibold" id="addCategoryModalLabel">
                        <i class="fas fa-folder-plus me-2"></i> Add New Category
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <!-- Body -->
                <div class="modal-body">
                    <!-- Category Name -->
                    <div class="mb-3">
                        <label class="form-label fw-medium">Category Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Clothing" required>
                    </div>

                    <!-- Icon -->
                    <div class="mb-3">
                        <label class="form-label fw-medium">Icon (optional)</label>
                        <input type="text" name="icon" class="form-control" placeholder="e.g. fas fa-tshirt or 🎨">
                        <div class="form-text text-muted">
                            You can use a <a href="https://fontawesome.com/icons" target="_blank">Font Awesome</a> icon class
                            (e.g. <code>fas fa-laptop</code>) or even an emoji.
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label class="form-label fw-medium">Description</label>
                        <textarea name="description" rows="3" class="form-control"
                            placeholder="Short description of this category..."></textarea>
                    </div>
                </div>

                <!-- Footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-indigo text-white">
                        <i class="fas fa-save me-1"></i> Save Category
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


</x-admin-layout>
