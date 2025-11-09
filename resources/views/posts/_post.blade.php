<div class="rounded-3 bg-body-tertiary border p-3 mt-3">
    <span class="badge text-uppercase bg-secondary-subtle text-body-emphasis">{{ $post->platform }}</span>
    <span class="text-secondary small ms-3">{{ $post->name ?? $post->username }}</span> •
    <span class="text-secondary small">{{ $post->posted_at->timezone('America/Chicago')->format('M d H-i A') }}</span>

    <div class="text-black mt-3">
        {{ $post->content }}
    </div>

    <div class="mt-3">
        <a href="{{ $post->platformLink() }}" class="btn btn-outline-dark btn-sm me-3">See Post / Reply</a>

        <x-sentiment-badge :sentiment="$post->sentiment"/>
    </div>
</div>