<x-app-layout>
    <x-ui.card>
        <h2 class="text-xl font-semibold text-slate-900">Profile settings</h2>
        <p class="mt-1 text-sm text-slate-500">Update account details, password and account deletion.</p>
    </x-ui.card>

    <div class="grid gap-6">
        <x-ui.card>
            <div class="max-w-2xl">
                <livewire:profile.update-profile-information-form />
            </div>
        </x-ui.card>

        <x-ui.card>
            <div class="max-w-2xl">
                <livewire:profile.update-password-form />
            </div>
        </x-ui.card>

        <x-ui.card>
            <div class="max-w-2xl">
                <livewire:profile.delete-user-form />
            </div>
        </x-ui.card>
    </div>
</x-app-layout>
