<div class="grid gap-6 md:grid-cols-12">
    <aside class="md:col-span-3">
        <div class="bg-white border border-gray-200 dark:border-gray-700 rounded-lg shadow-sm p-4">
            <flux:navlist class="settings-navlist space-y-1">
                <flux:navlist.item :href="route('settings.profile')" :current="request()->routeIs('settings.profile')" wire:navigate>{{ __('settings.profile') }}</flux:navlist.item>
                <flux:navlist.item :href="route('settings.password')" :current="request()->routeIs('settings.password')" wire:navigate>{{ __('settings.password') }}</flux:navlist.item>
                <flux:navlist.item :href="route('settings.appearance')" :current="request()->routeIs('settings.appearance')" wire:navigate>{{ __('settings.appearance') }}</flux:navlist.item>
                <flux:navlist.item :href="route('settings.notifications')" :current="request()->routeIs('settings.notifications')" wire:navigate>{{ __('settings.notifications') }}</flux:navlist.item>
            </flux:navlist>
        </div>
    </aside>

    
    <main class="md:col-span-9">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex flex-col">
                <flux:heading class="text-3xl font-bold text-gray-900">{{ $heading ?? '' }}</flux:heading>
                <flux:subheading class="text-gray-600">{{ $subheading ?? '' }}</flux:subheading>
            </div>
        </div>
        
        <div class="mt-3 w-full {{ $maxWidth ?? 'max-w-lg' }}">
            {{ $slot }}
        </div>
    </main>
</div>
