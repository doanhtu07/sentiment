@props([
    'title',
    'metaDescription',
])

<x-layouts.app :navigation="false" :title="$title ?? null" :meta-description="$metaDescription ?? null">
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-8 col-lg-6 col-xl-5 col-xxl-4">
                <x-application-logo/>

                <div class="card mt-4 mt-md-5 p-2 border-0 shadow bg-white">
                    <div class="card-body">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>