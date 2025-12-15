<x-admin-layout>
    @include('layouts.adminheader')
    <div class="d-flex align-items-stretch">
        @include('layouts.adminnav')

        <div class="page-content">
            <div class="page-header border-bottom mb-4">
                <div class="container-fluid d-flex justify-content-between align-items-center py-3">
                    <h2 class="h5 mb-0">User Management</h2>
                </div>
            </div>

            <div class="container-fluid">
                <ul class="breadcrumb mb-4">
                    <li class="breadcrumb-item"><a href="{{ route('admin') }}">Home</a></li>
                    <li class="breadcrumb-item active">Users</li>
                </ul>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="bg-white shadow-sm rounded-3 p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold text-gray-700">All Users</h5>
                        <form method="GET" class="d-flex">
                            <input type="text" name="search" placeholder="Search users..."
                                value="{{ request('search') }}"
                                class="form-control form-control-sm me-2 border-gray-300 rounded">
                            <button class="btn btn-sm btn-primary">Search</button>
                        </form>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle text-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Joined</th>
                                    <th>Feature</th>
                                    <th>Verify</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $user)
                                    <tr>
                                        <td>{{ $user->username }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->phone ?? '—' }}</td>
                                        <td class="text-white">
                                            <span
                                                class="badge bg-{{ $user->role === 'admin' ? 'primary' : 'secondary' }}">
                                                {{ ucfirst($user->role) }}
                                            </span>
                                        </td>
                                        <td class="text-white">
                                            <span
                                                class="badge bg-{{ $user->status === 'banned' ? 'danger' : ($user->status === 'pending' ? 'warning' : 'success') }}">
                                                {{ ucfirst($user->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $user->created_at->format('M d, Y') }}</td>
                                        {{-- resources/views/admin/users/index.blade.php (inside each row) --}}
                                        <td>
                                            <span
                                                class="badge {{ $user->is_verified ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $user->is_verified ? 'Verified' : 'Unverified' }}
                                            </span>
                                            <span
                                                class="badge {{ $user->is_featured ? 'bg-primary' : 'bg-secondary' }}">
                                                {{ $user->is_featured ? 'Featured' : 'Not Featured' }}
                                            </span>
                                        </td>

                                        <td class="text-end">
                                            <div class="d-flex gap-2">
                                                @if (!$user->is_verified)
                                                    <form method="POST"
                                                        action="{{ route('admin.users.verify', $user) }}">
                                                        @csrf @method('PATCH')
                                                        <button class="btn btn-sm btn-success">Verify</button>
                                                    </form>
                                                @else
                                                    <form method="POST"
                                                        action="{{ route('admin.users.unverify', $user) }}">
                                                        @csrf @method('PATCH')
                                                        <button
                                                            class="btn btn-sm btn-outline-secondary">Unverify</button>
                                                    </form>
                                                @endif

                                                @if (!$user->is_featured)
                                                    <form method="POST"
                                                        action="{{ route('admin.users.feature', $user) }}">
                                                        @csrf @method('PATCH')
                                                        <button class="btn btn-sm btn-primary">Feature</button>
                                                    </form>
                                                @else
                                                    <form method="POST"
                                                        action="{{ route('admin.users.unfeature', $user) }}">
                                                        @csrf @method('PATCH')
                                                        <button
                                                            class="btn btn-sm btn-outline-secondary">Unfeature</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>

                                        <td class="text-end">
                                            <div class="btn-group">
                                                <a href="{{ route('admin.users.edit', $user) }}"
                                                    class="btn btn-sm btn-outline-secondary">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form method="POST"
                                                    action="{{ route('admin.users.toggle-ban', $user) }}"
                                                    class="d-inline">
                                                    @csrf @method('PATCH')
                                                    <button type="submit"
                                                        class="btn btn-sm {{ $user->status === 'banned' ? 'btn-success' : 'btn-warning' }}">
                                                        {{ $user->status === 'banned' ? 'Unban' : 'Ban' }}
                                                    </button>
                                                </form>
                                                @if ($user->role === 'admin')
                                                    <form method="POST"
                                                        action="{{ route('admin.users.demote', $user) }}"
                                                        class="d-inline">
                                                        @csrf @method('PATCH')
                                                        <button type="submit"
                                                            class="btn btn-sm btn-outline-danger">Demote</button>
                                                    </form>
                                                @else
                                                    <form method="POST"
                                                        action="{{ route('admin.users.promote', $user) }}"
                                                        class="d-inline">
                                                        @csrf @method('PATCH')
                                                        <button type="submit"
                                                            class="btn btn-sm btn-outline-primary">Promote</button>
                                                    </form>
                                                @endif
                                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                                    class="d-inline" onsubmit="return confirm('Delete this user?');">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $users->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
