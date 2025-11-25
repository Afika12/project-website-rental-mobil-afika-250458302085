<div class="">
    <div class="flex flex-col gap-3 md:gap-4 lg:gap-5">
        <div class="flex justify-between items-center">
            <div class="flex flex-col gap-1 ">
                <flux:heading size="xl">{{ __('Mobil') }}</flux:heading>
                <flux:breadcrumbs>
                    <flux:breadcrumbs.item href="#" separator="slash">Home</flux:breadcrumbs.item>
                    <flux:breadcrumbs.item href="#" separator="slash">Management</flux:breadcrumbs.item>
                    <flux:breadcrumbs.item separator="slash">Mobil</flux:breadcrumbs.item>
                </flux:breadcrumbs>
            </div>
        </div>
        <div class="relative rounded-lg overflow-hidden flex flex-col gap-4">
            <div class="flex flex-col md:flex-row justify-between gap-4">
                <flux:input wire:model.live.debounce="search" type="text" placeholder="Cari Mobil...."
                    icon="magnifying-glass"
                    class="w-full min-w-50 md:max-w-70 focus:outline-none focus:ring-0 focus:ring-offset-0 focus:border-0" />
                <flux:button icon="plus-circle" size="sm" type="outline" variant="primary" class=""
                    href="{{ route('dashboard.car.create') }}">
                    Tambah Mobil
                </flux:button>
            </div>
            <div
                class="overflow-x-auto rounded-lg overflow-hidden  border border-neutral-200 dark:border-neutral-700 bg-neutral-100 dark:bg-neutral-900/50">
                <flux:table variant="segmented" :paginate="$this->cars"
                    container:class="min-w-full text-sm text-left rounded-lg! overflow-hidden py-2 px-5!">
                    <flux:table.columns>
                        <flux:table.column sortable :sorted="$sortBy === 'name'" :direction="$sortDirection"
                            wire:click="sort('name')">Customer</flux:table.column>
                        <flux:table.column sortable :sorted="$sortBy === 'model'" :direction="$sortDirection"
                            wire:click="sort('model')">Model</flux:table.column>
                        <flux:table.column sortable :sorted="$sortBy === 'year'" :direction="$sortDirection"
                            wire:click="sort('year')">Year</flux:table.column>
                        <flux:table.column>Aksi</flux:table.column>
                    </flux:table.columns>

                    <flux:table.rows>
                        @forelse ($this->cars as $car)
                            <flux:table.row :key="$car->id">
                                <flux:table.cell class="flex items-center gap-3">
                                    @php
                                        $attachment = $car->attachments->first();
                                        $photo = $attachment
                                            ? asset('storage/' . ltrim($attachment->image, '/'))
                                            : asset('images/default-car.webp');
                                    @endphp
                                    <flux:avatar size="md" src="{{ $photo }}" />

                                    {{ $car->name }}
                                </flux:table.cell>

                                <flux:table.cell class="whitespace-nowrap capitalize">{{ $car->model }}
                                </flux:table.cell>

                                <flux:table.cell variant="strong">{{ $car->year }}</flux:table.cell>

                                <flux:table.cell>
                                    <flux:dropdown>
                                        <flux:button variant="ghost" size="sm" icon:trailing="ellipsis-vertical"></flux:button>
                                        <flux:menu>
                                            <flux:menu.item icon="eye" href="{{ route('dashboard.car.detail', $car->slug) }}">
                                                Detail
                                            </flux:menu.item>
                                            <flux:menu.item variant="danger" icon="trash"
                                                wire:click="confirmDelete({{ $car->id }})">Hapus</flux:menu.item>
                                        </flux:menu>
                                    </flux:dropdown>
                                </flux:table.cell>
                            </flux:table.row>
                        @empty
                            <flux:table.row>
                                <flux:table.cell colspan="4">
                                    <flux:text class="text-center w-full py-6">Tidak ada data mobil tersedia.
                                    </flux:text>
                                </flux:table.cell>
                            </flux:table.row>
                        @endforelse
                    </flux:table.rows>
                </flux:table>
            </div>
        </div>
    </div>
</div>
