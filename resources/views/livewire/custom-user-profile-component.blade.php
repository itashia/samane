<div>
    <form wire:submit="submit" class="fi-sc-form">
        {{ $this->form }}
        <div class="fi-ac fi-align-end">
                <x-filament::button type="submit">
                    ذخیره
                </x-filament::button>
        </div>
    </form>

    <x-filament-actions::modals/>
</div>
