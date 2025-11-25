<div class="">
    <div class="flex flex-col gap-3 md:gap-4 lg:gap-5">
        <div class="flex justify-between items-center">
            <div class="flex flex-col gap-1 ">
                <flux:heading size="xl">{{ __('Mobil') }}</flux:heading>
                <flux:breadcrumbs>
                    <flux:breadcrumbs.item href="#" separator="slash">Home</flux:breadcrumbs.item>
                    <flux:breadcrumbs.item href="#" separator="slash">Management</flux:breadcrumbs.item>
                    <flux:breadcrumbs.item separator="slash">Tambah Mobil</flux:breadcrumbs.item>
                </flux:breadcrumbs>
            </div>
        </div>

        <flux:separator/>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 md:gap-4  ">
            <div class="">
                <flux:file-upload wire:model="photos" multiple label="Foto Mobil">
                    <flux:file-upload.dropzone heading="Drop files here or click to browse"
                        text="JPG, PNG, GIF up to 2MB" />
                </flux:file-upload>

                <div class="mt-4 flex flex-col gap-2">
                    <flux:file-item heading="Profile_pic.jpg" image="https://fluxui.dev/img/demo/user.png"
                        size="162400">
                        <x-slot name="actions">
                            <flux:file-item.remove />
                        </x-slot>
                    </flux:file-item>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 md:gap-4">
                <flux:input label="Nama Mobil" wire:model="name" />
                <flux:select variant="listbox" label="Brand" placeholder="Pilih Brand...">
                    <flux:select.option>Honda</flux:select.option>
                    <flux:select.option>Toyota</flux:select.option>
                </flux:select>
                <flux:input label="Model" wire:model="model" />
                <flux:input label="Tahun" wire:model="year" type="number" />
                <flux:input label="Harga Sewa" wire:model="price_per_day" />
                <flux:input label="Total Seat" wire:model="seats" />
                <flux:input label="Transmition" wire:model="transmission" />
                <flux:input label="Harga Sewa per Hari" wire:model="rental_price" type="number" />
                <div class="md:col-span-2">
                    <flux:editor wire:model="content" label="Deskripsi" class="md:col-span-2!" />
                </div>
            </div>
        </div>
        <div class="w-full flex justify-end">
            <flux:button class="w-fit">Tambah Mobil</flux:button>
        </div>
    </div>
</div>
