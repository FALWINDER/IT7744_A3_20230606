<x-main-layout>
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Post Details: {{ $post->title }}</div>

                    <div class="card-body">
                        <p><strong>ID:</strong> {{ $post->id }}</p>
                        <p><strong>Title:</strong> {{ $post->title }}</p>
                        <p><strong>Slug:</strong> {{ $post->slug }}</p>
                        <p><strong>Content:</strong></p>
                        <p>{{ $post->content }}</p>
                        <p><strong>Author:</strong> {{ $post->user->username ?? 'N/A' }}</p>
                        <p><strong>Created At:</strong> {{ $post->created_at }}</p>
                        <p><strong>Updated At:</strong> {{ $post->updated_at }}</p>

                        <a href="{{ route('admin.posts.edit', $post->id) }}" class="btn btn-primary">Edit Post</a>
                        <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary">Back to Posts</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-main-layout>