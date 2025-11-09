<x-layouts.app title="T-Mobile Sentiment Dashboard">
    <script src="https://cdn.jsdelivr.net/npm/echarts@6.0.0/dist/echarts.min.js" integrity="sha256-uqjf5+HZM2uY6Jhrp+IOoV582+oe9CpZ1ZR4Yy+kWh0=" crossorigin="anonymous"></script>

    <div class="container px-4 mt-3">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="h2 fw-bold mb-0">Happiness Index Dashboard</h1>
            <div class="d-flex gap-2">
                <a href="{{ route('posts.index', ['platform' => 'reddit']) }}" class="btn btn-warning">Reddit</a>
                <a href="{{ route('posts.index', ['platform' => 'hacker_news']) }}" class="btn btn-warning">Hacker News</a>
                <a href="{{ route('posts.index', ['platform' => 'x']) }}" class="btn btn-warning">X (Twitter)</a>
                <a href="{{ route('posts.index') }}" class="btn btn-dark">Latest Mentions</a>
            </div>
        </div>

        <div class="card border border-secondary-subtle shadow mt-3">
            <div class="card-body">
                <div class="row g-4 pt-2">
                    <div class="col-md-4">
                        <h2 class="fs-4 text-center fw-bold mt-3">OVERALL SENTIMENT</h2>

                        @include('dashboard._overall-sentiment')
                    </div>

                    <div class="col-md-4">
                        <h2 class="fs-4 text-center fw-bold mt-3">SENTIMENT BREAKDOWN</h2>

                        @include('dashboard._sentiment-breakdown')
                    </div>

                    <div class="col-md-4">
                        <h2 class="fs-4 text-center fw-bold mt-3">WEEKLY MENTIONS</h2>

                        <div class="display-3 fw-bold text-center mt-4 pt-2">
                            12,398
                        </div>

                        <div class="text-center mt-4">
                            <i class="fa-solid fa-arrow-up fs-2 text-success"></i>
                        </div>

                        <div class="display-5 fw-medium text-center mt-2">
                            18%
                        </div>

                        <div class="text-center text-secondary mt-3">
                            INCREASE FROM LAST WEEK
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <div class="card border-secondary-subtle shadow">
                <div class="card-body">
                    <h2 class="fs-4 text-center fw-bold mt-4 pt-1">SENTIMENT TIMELINE</h2>

                    @include('dashboard._30-day-v2')
                </div>
            </div>
        </div>

        <div class="row g-3 mt-0">
            <div class="col-md-8">
                <div class="card border-secondary-subtle shadow mt-3">
                    <div class="card-body">
                        <h2 class="fs-4 text-center fw-bold mt-4">GEOGRAPHIC PUBLIC PERCEPTION</h2>

                        @include('dashboard._map')
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
