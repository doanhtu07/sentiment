<x-layouts.app title="Critical Posts">
    <div class="container px-3 mt-3">
        <div class="card">
            <div class="card-body">
                <div class="mb-4">
                    <h1 class="h3 fw-bold">Critical Post</h1>

                    <div class="text-secondary mt-3">Posts containing critical keywords such as "hacked", "outage", "down", etc. Total: {{ $posts->total() }}.</div>
                </div>

                @foreach ($posts as $post)
                    @include('posts._post')
                @endforeach

                <div class="mt-6">
                    {{ $posts->links() }}
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>