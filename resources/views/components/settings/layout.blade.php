<div class="grid gap-6 md:grid-cols-12 md:auto-rows-max">
    <aside class="md:col-span-3 md:row-span-2 px-5">
        @include('partials.settings-heading')
        <div class="border border-gray-200 dark:border-gray-700 rounded-lg shadow-sm p-4 text-gray-900">
            <flux:navlist class="settings-navlist space-y-1 text-gray-900">
                <flux:navlist.item :href="route('settings.profile')" :current="request()->routeIs('settings.profile')" wire:navigate class="!text-gray-900 hover:!text-gray-900 focus:!text-gray-900">{{ __('settings.profile') }}</flux:navlist.item>
                <flux:navlist.item :href="route('settings.password')" :current="request()->routeIs('settings.password')" wire:navigate class="!text-gray-900 hover:!text-gray-900 focus:!text-gray-900">{{ __('settings.password') }}</flux:navlist.item>
                {{-- <flux:navlist.item :href="route('settings.appearance')" :current="request()->routeIs('settings.appearance')" wire:navigate class="!text-gray-900 hover:!text-gray-900 focus:!text-gray-900">{{ __('settings.appearance') }}</flux:navlist.item> --}}
                <flux:navlist.item :href="route('settings.notifications')" :current="request()->routeIs('settings.notifications')" wire:navigate class="!text-gray-900 hover:!text-gray-900 focus:!text-gray-900">{{ __('settings.notifications') }}</flux:navlist.item>
            </flux:navlist>
        </div>
    </aside>

    <div class="md:col-span-9">
        <div class="bg-white rounded-lg shadow p-6 h-full">
            <div class="flex flex-col h-full">
                <flux:heading class="text-3xl font-bold text-gray-900">{{ $heading ?? '' }}</flux:heading>
                <flux:subheading class="text-gray-600">{{ $subheading ?? '' }}</flux:subheading>
            </div>
        </div>
    </div>

    <main class="md:col-span-9">
        <div class="w-full {{ $maxWidth ?? 'max-w-lg' }}">
            {{ $slot }}
        </div>
    </main>
</div>
