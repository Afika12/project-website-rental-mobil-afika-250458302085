<div class="">
    <div class="flex flex-col gap-3 md:gap-4 lg:gap-5">
        <div class="flex justify-between items-center">
            <div class="flex flex-col gap-1 ">
                <flux:heading size="xl">{{ __('Pengguna') }}</flux:heading>
                <flux:breadcrumbs>
                    <flux:breadcrumbs.item href="#" separator="slash">Home</flux:breadcrumbs.item>
                    <flux:breadcrumbs.item href="#" separator="slash">Management</flux:breadcrumbs.item>
                    <flux:breadcrumbs.item separator="slash">Pengguna</flux:breadcrumbs.item>
                </flux:breadcrumbs>
            </div>
        </div>
        <div class="relative rounded-lg overflow-hidden flex flex-col gap-4">
            <div class="flex flex-col md:flex-row justify-between gap-4">
                <flux:input wire:model.live.debounce="search" type="text" placeholder="Cari Pengguna...."
                    icon="magnifying-glass"
                    class="w-full min-w-50 md:max-w-70 focus:outline-none focus:ring-0 focus:ring-offset-0 focus:border-0" />
                {{-- <flux:button icon="plus-circle" size="sm" type="outline" variant="primary" class="">
                    Tambah Pengguna
                </flux:button> --}}
            </div>
            <div
                class="overflow-x-auto rounded-lg overflow-hidden  border border-neutral-200 dark:border-neutral-700 bg-neutral-100 dark:bg-neutral-900/50">
                <flux:table variant="segmented" :paginate="$this->users"
                    container:class="min-w-full text-sm text-left rounded-lg! overflow-hidden py-2 px-5!">
                    <flux:table.columns>
                        <flux:table.column sortable :sorted="$sortBy === 'name'" :direction="$sortDirection"
                            wire:click="sort('name')">Nama Pengguna</flux:table.column>
                        <flux:table.column sortable :sorted="$sortBy === 'role'" :direction="$sortDirection"
                            wire:click="sort('role')">Role</flux:table.column>
                        <flux:table.column sortable :sorted="$sortBy === 'created_at'" :direction="$sortDirection"
                            wire:click="sort('created_at')">Tanggal Bergabung</flux:table.column>
                        <flux:table.column>Aksi</flux:table.column>
                    </flux:table.columns>

                    <flux:table.rows>
                        @forelse ($this->users as $user)
                            <flux:table.row :key="$user->id">
                                <flux:table.cell class="flex items-center gap-3">
                                    @php
                                        $attachment = $user->photo;
                                        $photo = $attachment
                                            ? asset('storage/' . ltrim($attachment, '/'))
                                            : asset('images/default-avatar.webp');
                                    @endphp
                                    <flux:avatar size="md" src="{{ $photo }}" />

                                    {{ $user->name }}
                                </flux:table.cell>

                                <flux:table.cell class="whitespace-nowrap capitalize">
                                    <flux:badge size="sm" :color="$user->role === 'admin' ? 'red' : 'green'"
                                        inset="top bottom">
                                        {{ $user->role }}</flux:badge>
                                </flux:table.cell>

                                <flux:table.cell variant="strong">
                                    {{ \Carbon\Carbon::parse($user->created_at)->translatedFormat('d F Y') }}
                                </flux:table.cell>


                                <flux:table.cell>
                                    <flux:dropdown>
                                        <flux:button size="sm"  variant="ghost" icon:trailing="ellipsis-vertical"></flux:button>
                                        <flux:menu>
                                            <flux:menu.item icon="eye" wire:click="showDetail({{ $user->id }})">
                                                Detail
                                            </flux:menu.item>
                                            <flux:menu.item icon="document" href="{{ route('dashboard.user.document', $user->id) }}">
                                                Document
                                            </flux:menu.item>
                                            <flux:menu.item variant="danger" icon="trash"
                                                wire:click="confirmDelete({{ $user->id }})">Hapus</flux:menu.item>
                                        </flux:menu>
                                    </flux:dropdown>
                                </flux:table.cell>
                            </flux:table.row>
                        @empty
                            <flux:table.row>
                                <flux:table.cell colspan="4">
                                    <flux:text class="text-center w-full py-6">Tidak ada data Pengguna tersedia.
                                    </flux:text>
                                </flux:table.cell>
                            </flux:table.row>
                        @endforelse
                    </flux:table.rows>
                </flux:table>
            </div>
        </div>
    </div>
    <livewire:components.modal.confirm-delete nameItem="user" />
    <livewire:dashboard.pages.user.components.modal-detail-user />
</div>
