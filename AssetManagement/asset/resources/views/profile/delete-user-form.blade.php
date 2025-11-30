<div>
    <x-action-section>
        <x-slot name="title">
            {{ __('Deactivate Account') }}
        </x-slot>

        <x-slot name="description">
            {{ __('Temporarily deactivate your account (you can reactivate anytime).') }}
        </x-slot>

        <x-slot name="content">
            <div class="max-w-xl text-sm text-gray-600">
                {{ __('Your account will be deactivated. You can reactivate it anytime by logging in again. No data will be deleted.') }}
            </div>

            <div class="mt-5">
                <x-danger-button wire:click="confirmDeactivation" wire:loading.attr="disabled">
                    {{ __('Deactivate Account') }}
                </x-danger-button>
            </div>

            <!-- Deactivate Confirmation Modal -->
            <x-dialog-modal wire:model.live="confirmingDeactivation">
                <x-slot name="title">
                    {{ __('Deactivate Account') }}
                </x-slot>

                <x-slot name="content">
                    {{ __('Are you sure you want to deactivate your account? You can log in again anytime to reactivate it.') }}

                    <div class="mt-4" x-data="{}" x-on:confirming-deactivate-user.window="setTimeout(() => $refs.password.focus(), 250)">
                        <x-input type="password" class="mt-1 block w-3/4"
                                    autocomplete="current-password"
                                    placeholder="{{ __('Password') }}"
                                    x-ref="password"
                                    wire:model="password"
                                    wire:keydown.enter="deactivateUser" />

                        <x-input-error for="password" class="mt-2" />
                    </div>
                </x-slot>

                <x-slot name="footer">
                    <x-secondary-button wire:click="$toggle('confirmingDeactivation')" wire:loading.attr="disabled">
                        {{ __('Cancel') }}
                    </x-secondary-button>

                    <x-danger-button class="ms-3" wire:click="deactivateUser" wire:loading.attr="disabled">
                        {{ __('Deactivate') }}
                    </x-danger-button>
                </x-slot>
            </x-dialog-modal>
        </x-slot>
    </x-action-section>
</div>
