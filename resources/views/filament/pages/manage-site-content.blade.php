<div>
    <x-filament-panels::page>
        <form wire:submit="save" class="space-y-6">
            {{ $this->form }}

            <div class="bynnas-settings-foot">
                <p>Save to update the live website.</p>
                <x-filament::button type="submit" size="lg" icon="heroicon-m-check">
                    Save
                </x-filament::button>
            </div>
        </form>
    </x-filament-panels::page>
</div>
