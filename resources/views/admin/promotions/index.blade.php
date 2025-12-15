<x-admin-layout>

    {{-- Admin Header --}}
    @include('layouts.adminheader')

    <div class="d-flex align-items-stretch">
        {{-- Sidebar Navigation --}}
        @include('layouts.adminnav')

        {{-- Page Content --}}
        <div class="page-content w-100">
            {{-- Page Header --}}
            <div class="page-header border-bottom bg-white shadow-sm mb-4">
                <div class="container-fluid py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h5 mb-0">Manage Promotions</h2>
                    <a href="{{ route('admin.promotions.index') }}" class="btn btn-sm btn-outline-primary">
                        Refresh List
                    </a>
                </div>
            </div>

            {{-- Breadcrumb --}}
            <div class="container-fluid">
                <ul class="breadcrumb mb-4">
                    <li class="breadcrumb-item"><a href="{{ route('admin') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Promotions</li>
                </ul>
            </div>

            {{-- Table Section --}}
            <div class="container-fluid">
                <!--<div class="card shadow-sm border-0">-->
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-bullhorn me-2"></i> Promotions List</span>
                        <a href="{{ route('admin.promotions.create') ?? '#' }}" class="btn btn-light btn-sm">
                            <i class="fas fa-plus me-1"></i> Add New
                        </a>
                    </div>
<div class="card shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Promotions</h5>
    <a href="{{ route('admin.grouppromotions.index') }}" class="btn btn-outline-secondary btn-sm">
        View Group Promotions
    </a>
</div>


    <div class="card-body p-0 tab-content">

        {{-- Regular Promotions --}}
        <div class="tab-pane fade show active" id="promotions" role="tabpanel">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle text-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Description</th>
                            <th>State</th>
                            <th>Category</th>
                            <th>Location</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($promotions as $promotion)
                            <tr>
                                <td class="fw-semibold">{{ $promotion->name }}</td>
                                <td class="text-muted">{{ Str::limit($promotion->description, 50) }}</td>
                                <td>
                                    <span class="badge bg-{{ $promotion->state === 'active' ? 'success' : 'secondary' }}">
                                        {{ ucfirst($promotion->state ?? 'unknown') }}
                                    </span>
                                </td>
                                <td>{{ $promotion->category->name ?? '—' }}</td>
                                <td>{{ $promotion->location->name ?? '—' }}</td>
                                <td class="text-center">
                                    <a href="{{ route('admin.promotions.edit', $promotion) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-edit me-1"></i> Edit
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    <i class="fas fa-info-circle me-1"></i> No promotions found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($promotions->hasPages())
                <div class="card-footer bg-light d-flex justify-content-center">
                    {{ $promotions->links() }}
                </div>
            @endif
        </div>

                </div>
            </div>
        </div>
    </div>

</x-admin-layout>
