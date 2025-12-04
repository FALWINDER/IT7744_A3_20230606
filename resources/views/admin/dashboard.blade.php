<x-main-layout>
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Admin Dashboard</div>

                    <div class="card-body">
                        <p>Welcome, Admin!</p>
                        <p>From here you can manage users and posts.</p>

                        <ul>
                            <li><a href="{{ route('admin.users.index') }}">Manage Users</a></li>
                            <li><a href="{{ route('admin.posts.index') }}">Manage Posts</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-main-layout>