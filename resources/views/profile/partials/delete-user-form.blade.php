<section class="space-y-6">
    <header>
        <h2 class="font-serif text-3xl text-[#2d2d2d]" style="font-family: 'DM Serif Display', Georgia, serif;">Delete account</h2>
        <p class="mt-2 text-sm leading-6 text-[#6b6b6b]">Once your account is deleted, all of its resources and data will be permanently deleted.</p>
    </header>

    <x-danger-button x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')">{{ __('Delete Account') }}</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6 md:p-8">
            @csrf
            @method('delete')

            <h2 class="font-serif text-3xl text-[#2d2d2d]" style="font-family: 'DM Serif Display', Georgia, serif;">Are you sure?</h2>
            <p class="mt-2 text-sm leading-6 text-[#6b6b6b]">Enter your password to confirm account deletion.</p>

            <div class="mt-6">
                <x-input-label for="password" value="{{ __('Password') }}" class="sr-only" />
                <x-text-input id="password" name="password" type="password" class="mt-2 block w-full" placeholder="{{ __('Password') }}" />
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-3" />
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <x-secondary-button x-on:click="$dispatch('close')">{{ __('Cancel') }}</x-secondary-button>
                <x-danger-button>{{ __('Delete Account') }}</x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
