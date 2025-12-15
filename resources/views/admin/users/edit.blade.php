<x-admin-layout>

    @include('layouts.adminheader')

    <div class="d-flex align-items-stretch">
        @include('layouts.adminnav')

        <div class="page-content">
            <div class="page-header border-bottom mb-4">
                <div class="container-fluid d-flex justify-content-between align-items-center py-3">
                    <h2 class="h5 mb-0">Edit User</h2>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Back
                    </a>
                </div>
            </div>

            <div class="container-fluid">
                <ul class="breadcrumb mb-4">
                    <li class="breadcrumb-item"><a href="{{ route('admin') }}">Home</a></li>
                    <li class="breadcrumb-item active">Edit User</li>
                </ul>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="bg-white shadow-sm rounded-3 p-5 mx-auto" style="max-width: 700px;">
                    <form method="POST" action="{{ route('admin.users.update', $user) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Full Name</label>
                            <input type="text" name="name" value="{{ old('username', $user->username) }}"
                                   class="form-control border-gray-300 rounded shadow-sm" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}"
                                   class="form-control border-gray-300 rounded shadow-sm" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                                   class="form-control border-gray-300 rounded shadow-sm">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Role</label>
                            <select name="role" class="form-select border-gray-300 rounded shadow-sm">
                                <option value="user" @selected($user->role === 'user')>User</option>
                                <option value="admin" @selected($user->role === 'admin')>Admin</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="status" class="form-select border-gray-300 rounded shadow-sm">
                                <option value="active" @selected($user->status === 'active')>Active</option>
                                <option value="pending" @selected($user->status === 'pending')>Pending</option>
                                <option value="banned" @selected($user->status === 'banned')>Banned</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button class="btn btn-primary px-4 py-2">
                                <i class="fas fa-save me-1"></i> Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</x-admin-layout>
