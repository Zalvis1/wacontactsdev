<x-admin-layout>
    {{-- Admin Header --}}
    @include('layouts.adminheader')

    <div class="d-flex align-items-stretch">
        {{-- Sidebar Navigation --}}
        @include('layouts.adminnav')

        {{-- Main Content --}}
        <div class="page-content w-100">
            
            {{-- Page Header --}}
            <div class="page-header border-bottom mb-4">
                <div class="container-fluid d-flex justify-content-between align-items-center py-3">
                    <h2 class="h5 mb-0">Edit Group Promotion</h2>

                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.grouppromotions.index') }}" 
                           class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-left me-1"></i> Back
                        </a>

                        {{-- Delete button --}}
                        <form method="POST" 
                              action="{{ route('admin.grouppromotions.destroy', $grouppromotion->id) }}"
                              onsubmit="return confirm('Are you sure you want to delete this group promotion?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash me-1"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Breadcrumb --}}
            <div class="container-fluid mb-3">
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.grouppromotions.index') }}">Group Promotions</a></li>
                    <li class="breadcrumb-item active">Edit Group Promotion</li>
                </ul>
            </div>

            {{-- Edit Form --}}
            <div class="container-fluid">
                <div class="bg-white rounded shadow-sm p-5 mx-auto" style="max-width: 700px;">
                    <h1 class="text-2xl font-bold mb-5 text-gray-800">Edit Group Promotion</h1>

                    {{-- Flash message --}}
                    @if(session('success'))
                        <div class="alert alert-success mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Validation errors --}}
                    @if($errors->any())
                        <div class="alert alert-danger mb-4">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Form --}}
                    <form method="POST" 
                          action="{{ route('admin.grouppromotions.update', $grouppromotion->id) }}" 
                          enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- Name --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Name</label>
                            <input type="text" name="name" class="form-control" 
                                   value="{{ old('name', $grouppromotion->name) }}" required>
                        </div>

                        {{-- Category --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Category</label>
                            <select name="category_id" class="form-select">
                                <option value="">-- None --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}"
                                        @selected($grouppromotion->category_id == $category->id)>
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
                                        @selected($grouppromotion->location_id == $location->id)>
                                        {{ $location->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Description --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea name="description" class="form-control" rows="4">{{ old('description', $grouppromotion->description) }}</textarea>
                        </div>

                        {{-- Image Upload --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Image</label>
                            @if($grouppromotion->image)
                                <div class="mb-2">
                                    <img src="{{ asset($grouppromotion->image) }}" 
                                         alt="Current Image" 
                                         class="img-thumbnail" width="150">
                                </div>
                            @endif
                            <input type="file" name="image" class="form-control">
                            <small class="text-muted">Leave blank to keep the current image.</small>
                        </div>

                        {{-- Price --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Price</label>
                            <input type="number" name="price" class="form-control"
                                   value="{{ old('price', $grouppromotion->price) }}" 
                                   min="0" step="0.01">
                        </div>

                        {{-- Status --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="status" class="form-select">
                                <option value="active" @selected($grouppromotion->status == 'active')>Active</option>
                                <option value="inactive" @selected($grouppromotion->status == 'inactive')>Inactive</option>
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
