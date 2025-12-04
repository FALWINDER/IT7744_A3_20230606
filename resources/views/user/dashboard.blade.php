<x-main-layout>
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">User Dashboard</div>

                    <div class="card-body">
                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif

                        <p>Welcome, {{ Auth::user()->username }}!</p>
                        <p>This is your personal dashboard.</p>

                        <h3>Your Posts</h3>
                        <a href="{{ route('user.posts.create') }}" class="btn btn-primary mb-3">Create New Post</a>

                        @if (session('success'))
                            <div class="alert alert-success" role="alert">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if ($posts->isEmpty())
                            <p>You haven't created any posts yet.</p>
                        @else
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Picture</th>
                                        <th>Title</th>
                                        <th>Created At</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($posts as $post)
                                        <tr>
                                            <td>
                                                @if ($post->picture)
                                                    <img src="{{ asset('storage/' . $post->picture) }}" alt="Post Image" style="max-width: 50px; max-height: 50px;">
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                            <td>{{ $post->title }}</td>
                                            <td>{{ $post->created_at->format('Y-m-d H:i') }}</td>
                                            <td>
                                                <a href="{{ route('user.posts.show', $post->id) }}" class="btn btn-sm btn-info">View</a>
                                                <a href="{{ route('user.posts.edit', $post->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                                <form action="{{ route('user.posts.destroy', $post->id) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-main-layout>