<div>
    <x-action-section>
        <x-slot name="title">
            {{ __('Deactivate Account') }}
        </x-slot>

        <x-slot name="description">
            {{ __('Temporarily deactivate your account.') }}
        </x-slot>

        <x-slot name="content">
            <div class="max-w-xl text-sm text-gray-600">
                {{ __('Once your account is deactivated, you will not be able to log in until you reactivate it. Your data and resources will remain safe and can be restored later.') }}
            </div>

            <div class="mt-5">
                <x-warning-button wire:click="confirmUserDeactivation" wire:loading.attr="disabled">
                    {{ __('Deactivate Account') }}
                </x-warning-button>
            </div>

            <!-- Deactivate User Confirmation Modal -->
            <x-dialog-modal wire:model.live="confirmingUserDeactivation">
                <x-slot name="title">
                    {{ __('Deactivate Account') }}
                </x-slot>

                <x-slot name="content">
                    {{ __('Are you sure you want to deactivate your account? You can reactivate it later. Please enter your password to confirm.') }}

                    <div class="mt-4" 
                        x-data="{}" 
                        x-on:confirming-deactivate-user.window="setTimeout(() => $refs.password.focus(), 250)">
                        <x-input 
                            type="password" 
                            class="mt-1 block w-3/4"
                            autocomplete="current-password"
                            placeholder="{{ __('Password') }}"
                            x-ref="password"
                            wire:model="password"
                            wire:keydown.enter="deactivateUser" />

                        <x-input-error for="password" class="mt-2" />
                    </div>
                </x-slot>

                <x-slot name="footer">
                    <x-secondary-button wire:click="$toggle('confirmingUserDeactivation')" wire:loading.attr="disabled">
                        {{ __('Cancel') }}
                    </x-secondary-button>

                    <x-warning-button class="ms-3" wire:click="deactivateUser" wire:loading.attr="disabled">
                        {{ __('Deactivate Account') }}
                    </x-warning-button>
                </x-slot>
            </x-dialog-modal>
        </x-slot>
    </x-action-section>
</div>
