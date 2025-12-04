<x-main-layout>
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">User Details: {{ $user->username }}</div>

                    <div class="card-body">
                        <p><strong>ID:</strong> {{ $user->id }}</p>
                        <p><strong>Username:</strong> {{ $user->username }}</p>
                        <p><strong>Email:</strong> {{ $user->email }}</p>
                        <p><strong>Admin:</strong> {{ $user->is_admin ? 'Yes' : 'No' }}</p>
                        <p><strong>Created At:</strong> {{ $user->created_at }}</p>
                        <p><strong>Updated At:</strong> {{ $user->updated_at }}</p>

                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-primary">Edit User</a>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Back to Users</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-main-layout>
