<x-main-layout>
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Post Details: {{ $post->title }}</div>

                    <div class="card-body">
                        @if ($post->picture)
                            <div class="mb-3 text-center">
                                <img src="{{ asset('storage/' . $post->picture) }}" alt="Post Image" class="img-fluid rounded" style="max-height: 300px;">
                            </div>
                        @endif

                        <p><strong>Title:</strong> {{ $post->title }}</p>
                        <p><strong>Content:</strong></p>
                        <p>{{ $post->content }}</p>
                        <p><strong>Created At:</strong> {{ $post->created_at->format('Y-m-d H:i') }}</p>
                        <p><strong>Last Updated:</strong> {{ $post->updated_at->format('Y-m-d H:i') }}</p>

                        <a href="{{ route('user.posts.edit', $post->id) }}" class="btn btn-primary">Edit Post</a>
                        <a href="{{ route('user.dashboard') }}" class="btn btn-secondary">Back to Dashboard</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-main-layout>