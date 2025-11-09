<x-layouts.app>
    <x-slot:header>
        <h1 class="h4 fw-bold mb-0">
            {{ __('Profile') }}
        </h1>
    </x-slot:header>

    <div class="container px-4 mb-5">
        <div class="card mt-4 p-1 border-0 shadow-sm bg-white">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8 col-lg-6 col-xl-5">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-4 p-1 border-0 shadow-sm bg-white">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8 col-lg-6 col-xl-5">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>
            </div>
        </div>

        {{--<div class="card mt-4 p-1 border-0 shadow-sm bg-white">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8 col-lg-6 col-xl-5">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>--}}
    </div>
</x-layouts.app>
