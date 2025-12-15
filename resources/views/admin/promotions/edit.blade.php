<x-admin-layout>
    @include('layouts.adminheader')

    <div class="d-flex align-items-stretch">
        @include('layouts.adminnav')

        <div class="page-content">
            <!-- Page Header -->
            <div class="page-header border-bottom mb-4">
                <div class="container-fluid d-flex justify-content-between align-items-center py-3">
                    <h2 class="h5 mb-0">
                        Edit {{ isset($groupPromotion) ? 'Group Promotion' : 'Promotion' }}
                    </h2>

                    <div class="d-flex gap-2">
                        <a href="{{ isset($groupPromotion) 
                                    ? route('admin.grouppromotions.index') 
                                    : route('admin.promotions.index') }}" 
                           class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-left me-1"></i> Back
                        </a>

                        {{-- Delete button --}}
                        <form method="POST" 
                              action="{{ isset($groupPromotion)
                                            ? route('admin.grouppromotions.destroy', $groupPromotion->id)
                                            : route('admin.promotions.destroy', $promotion->id) }}"
                              onsubmit="return confirm('Are you sure you want to delete this item?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash me-1"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Breadcrumb -->
            <div class="container-fluid mb-3">
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin') }}">Home</a></li>
                    <li class="breadcrumb-item">
                        <a href="{{ isset($groupPromotion)
                                    ? route('admin.grouppromotions.index')
                                    : route('admin.promotions.index') }}">
                            {{ isset($groupPromotion) ? 'Group Promotions' : 'Promotions' }}
                        </a>
                    </li>
                    <li class="breadcrumb-item active">Edit</li>
                </ul>
            </div>

            <!-- Edit Form -->
            <div class="container-fluid">
                <div class="bg-white rounded shadow-sm p-5 mx-auto" style="max-width: 700px;">
                    <h1 class="text-2xl font-bold mb-5 text-gray-800">
                        Edit {{ isset($groupPromotion) ? 'Group Promotion' : 'Promotion' }}
                    </h1>

                    {{-- Success message --}}
                    @if(session('success'))
                        <div class="alert alert-success mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Error messages --}}
                    @if($errors->any())
                        <div class="alert alert-danger mb-4">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Determine model type --}}
                    @php
                        $model = $groupPromotion ?? $promotion;
                    @endphp

                    <form method="POST"
                          action="{{ isset($groupPromotion)
                                    ? route('admin.grouppromotions.update', $groupPromotion->id)
                                    : route('admin.promotions.update', $promotion->id) }}"
                          enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- Name --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Name</label>
                            <input type="text" name="name" class="form-control"
                                   value="{{ old('name', $model->name) }}" required>
                        </div>

                        {{-- Category --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Category</label>
                            <select name="category_id" class="form-select">
                                <option value="">-- None --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}"
                                        @selected($model->category_id == $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Location --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Location</label>
                            <select name="location_id" class="form-select">
                                <option value="">-- None --</option>
                                @foreach($locations as $location)
                                    <option value="{{ $location->id }}"
                                        @selected($model->location_id == $location->id)>
                                        {{ $location->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Description --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea name="description" class="form-control" rows="4">{{ old('description', $model->description) }}</textarea>
                        </div>

                        {{-- Image upload (if exists) --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Image</label>
                            @if($model->image)
                                <div class="mb-2">
                                    <img src="{{ asset($model->image) }}" alt="Current Image" class="img-thumbnail" width="150">
                                </div>
                            @endif
                            <input type="file" name="image" class="form-control">
                            <small class="text-muted">Leave blank to keep current image</small>
                        </div>

                        {{-- Price (only for group promotions) --}}
                        @if(isset($groupPromotion))
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Price</label>
                                <input type="number" name="price" class="form-control"
                                       value="{{ old('price', $groupPromotion->price) }}" min="0" step="0.01">
                            </div>
                        @endif

                        {{-- Status --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="status" class="form-select">
                                <option value="active" @selected($model->status == 'active')>Active</option>
                                <option value="inactive" @selected($model->status == 'inactive')>Inactive</option>
                            </select>
                        </div>

                        {{-- Submit --}}
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save me-1"></i> Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
