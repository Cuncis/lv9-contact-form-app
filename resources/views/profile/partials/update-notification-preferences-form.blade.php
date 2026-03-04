<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Notification Preferences') }}
        </h2>
        <p class="mt-1 text-sm text-gray-600">
            {{ __('Control whether you receive an email notification when a new contact message is submitted.') }}
        </p>
    </header>

    <form method="post" action="{{ route('profile.notification-preferences') }}" class="mt-6 space-y-6">
        @csrf
        @method('PATCH')

        <div class="flex items-center gap-3">
            <input
                id="notify_on_contact"
                name="notify_on_contact"
                type="checkbox"
                value="1"
                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                {{ $user->notify_on_contact ? 'checked' : '' }}
            >
            <label for="notify_on_contact" class="text-sm text-gray-700">
                {{ __('Notify me by email when a new contact message arrives') }}
            </label>
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'notification-preferences-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
