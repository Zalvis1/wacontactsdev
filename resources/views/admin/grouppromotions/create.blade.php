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
                    <h2 class="h5 mb-0">Create Group Promotion</h2>

                    <a href="{{ route('admin.grouppromotions.index') }}" 
                       class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Back
                    </a>
                </div>
            </div>

            {{-- Breadcrumb --}}
            <div class="container-fluid mb-3">
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.grouppromotions.index') }}">Group Promotions</a></li>
                    <li class="breadcrumb-item active">Create</li>
                </ul>
            </div>

            {{-- Create Form --}}
            <div class="container-fluid">
                <div class="bg-white rounded shadow-sm p-5 mx-auto" style="max-width: 700px;">
                    <h1 class="text-2xl font-bold mb-5 text-gray-800">New Group Promotion</h1>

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

                    {{-- Form --}}
                    <form method="POST" 
                          action="{{ route('admin.grouppromotions.store') }}" 
                          enctype="multipart/form-data">
                        @csrf

                        {{-- Name --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Name</label>
                            <input type="text" name="name" class="form-control" 
                                   value="{{ old('name') }}" required>
                        </div>

                        {{-- Category --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Category</label>
                            <select name="category_id" class="form-select">
                                <option value="">-- None --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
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
                                    <option value="{{ $location->id }}" @selected(old('location_id') == $location->id)>
                                        {{ $location->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Description --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
                        </div>

                        {{-- Image --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Image</label>
                            <input type="file" name="image" class="form-control">
                            <small class="text-muted">Supported formats: JPG, PNG, JPEG (max: 2MB)</small>
                        </div>

                        {{-- Price --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Price</label>
                            <input type="number" name="price" class="form-control"
                                   value="{{ old('price') }}" min="0" step="0.01">
                        </div>

                        {{-- Status --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="status" class="form-select">
                                <option value="active" @selected(old('status') == 'active')>Active</option>
                                <option value="inactive" @selected(old('status') == 'inactive')>Inactive</option>
                            </select>
                        </div>

                        {{-- Submit --}}
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save me-1"></i> Create Group Promotion
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-admin-layout>
