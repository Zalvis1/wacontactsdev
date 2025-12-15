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
                    <h2 class="h5 mb-0">Manage Group Promotions</h2>
                    <a href="{{ route('admin.grouppromotions.index') }}" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-sync-alt me-1"></i> Refresh List
                    </a>
                </div>
            </div>

            {{-- Breadcrumb --}}
            <div class="container-fluid">
                <ul class="breadcrumb mb-4">
                    <li class="breadcrumb-item"><a href="{{ route('admin') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Group Promotions</li>
                </ul>
            </div>

            {{-- Main Table Section --}}
            <div class="container-fluid">
                <div class="card shadow-sm border-0">
                    
                    {{-- Header --}}
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-users me-2"></i> Group Promotions List</span>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.promotions.index') }}" class="btn btn-light btn-sm">
                                <i class="fas fa-bullhorn me-1"></i> View Regular Promotions
                            </a>
                            <a href="{{ route('admin.grouppromotions.create') }}" class="btn btn-light btn-sm">
                                <i class="fas fa-plus me-1"></i> Add New
                            </a>
                        </div>
                    </div>

                    {{-- Table --}}
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle mb-0">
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
                                    @forelse($grouppromotions as $group)
                                        <tr>
                                            <td class="fw-semibold">{{ $group->name }}</td>
                                            <td class="text-muted">{{ Str::limit($group->description, 60) }}</td>
                                            <td>
                                                <span class="badge bg-{{ $group->state === 'active' ? 'success' : 'secondary' }}">
                                                    {{ ucfirst($group->state ?? 'unknown') }}
                                                </span>
                                            </td>
                                            <td>{{ $group->category->name ?? '—' }}</td>
                                            <td>{{ $group->location->name ?? '—' }}</td>
                                            <td class="text-center">
                                                <a href="{{ route('admin.grouppromotions.edit', $group) }}"
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-edit me-1"></i> Edit
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted">
                                                <i class="fas fa-info-circle me-1"></i> No group promotions found.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Pagination --}}
                    @if($grouppromotions->hasPages())
                        <div class="card-footer bg-light d-flex justify-content-center">
                            {{ $grouppromotions->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

</x-admin-layout>
