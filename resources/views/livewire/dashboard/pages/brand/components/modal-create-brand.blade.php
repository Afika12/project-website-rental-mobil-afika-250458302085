<flux:modal name="modal-create-brand" class="md:w-lg">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">Create Brand</flux:heading>
            <flux:text class="mt-2">Masukkan Nama Brand</flux:text>
        </div>
        <flux:input label="Name" wire:model="name" placeholder="Brand Name" wire:keydown.enter="createBrand" />
        <div class="flex">
            <flux:spacer />
            <flux:button type="submit" wire:click="createBrand" variant="primary">Tambahkan</flux:button>
        </div>
    </div>
</flux:modal>
