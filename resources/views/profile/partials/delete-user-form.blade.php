<section>
    <header>
        <h2 class="h5 fw-medium">
            {{ __('Delete Account') }}
        </h2>

        <p class="small text-secondary">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
        </p>
    </header>

    <button class="btn btn-danger px-4" data-bs-toggle="modal" data-bs-target="#confirm-user-deletion">{{ __('Delete Account') }}</button>

    <div class="modal fade" id="confirm-user-deletion" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body">
                    <form id="delete-account-form" method="post" action="{{ route('profile.destroy') }}">
                        @csrf
                        @method('delete')

                        <h2 class="h5 fw-medium">
                            {{ __('Are you sure you want to delete your account?') }}
                        </h2>

                        <p class="small text-secondary">
                            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
                        </p>

                        <div class="mt-3">
                            <x-input-label for="password" value="{{ __('Password') }}" />

                            <x-text-input id="password" name="password" type="password" placeholder="{{ __('Password') }}" required />

                            <x-input-error :messages="$errors->userDeletion->get('password')" />
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                    <button form="delete-account-form" type="submit" class="btn btn-danger">Delete Account</button>
                </div>
            </div>
        </div>
    </div>
</section>
