<x-layouts.app title="Posts">
    <div class="container px-4 mt-3">
        <div class="card p-2">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="h4 mb-5">Posts</h1>

                    <div class="d-flex gap-3">
                        <a href="{{ route('posts.index', ['platform' => 'reddit']) }}" class="btn btn-warning">Reddit</a>
                        <a href="{{ route('posts.index', ['platform' => 'hacker_news']) }}" class="btn btn-warning">Hacker News</a>
                        <a href="{{ route('posts.index', ['platform' => 'x']) }}" class="btn btn-warning">X (Twitter)</a>
                    </div>
                </div>

                @foreach($posts as $post)
                    @include('posts._post')
                @endforeach

                <div class="mt-3">
                    {{ $posts->links() }}
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>