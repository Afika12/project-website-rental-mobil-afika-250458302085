 <div class="relative rounded-lg overflow-hidden flex flex-col gap-4">
     <div class="flex flex-col md:flex-row justify-between gap-4">
         <flux:input wire:model.live.debounce="search" type="text" placeholder="Cari Nama Brand...." icon="magnifying-glass"
             class="w-full min-w-50 md:max-w-70 focus:outline-none focus:ring-0 focus:ring-offset-0 focus:border-0" />
         <flux:button icon="plus-circle" size="sm" type="outline" variant="primary" class=""
             wire:click="createBrand">
             Tambah Brand
         </flux:button>
     </div>

     <div
         class="overflow-x-auto rounded-lg overflow-hidden  border border-neutral-200 dark:border-neutral-700 bg-neutral-100 dark:bg-neutral-900/50">
         <flux:table variant="segmented" :paginate="$this->brands"
             container:class="min-w-full text-sm text-left rounded-lg! overflow-hidden py-2 px-5!">
             <flux:table.columns>
                 <flux:table.column sortable :sorted="$sortBy === 'name'" :direction="$sortDirection"
                     wire:click="sort('name')">Nama</flux:table.column>
                 <flux:table.column class="w-5">Aksi</flux:table.column>
             </flux:table.columns>

             <flux:table.rows>
                 @forelse ($this->brands as $brand)
                     <flux:table.row :key="$brand->id">
                         <flux:table.cell class="whitespace-nowrap capitalize">{{ $brand->name }}
                         </flux:table.cell>

                         <flux:table.cell>
                             <flux:dropdown>
                                 <flux:button variant="ghost" size="sm" icon:trailing="ellipsis-vertical">
                                 </flux:button>
                                 <flux:menu>
                                     <flux:menu.item icon="eye" wire:click="showDetail({{ $brand->id }})">
                                         Detail
                                     </flux:menu.item>
                                     <flux:menu.item variant="danger" icon="trash"
                                         wire:click="confirmDelete({{ $brand->id }})">Hapus</flux:menu.item>
                                 </flux:menu>
                             </flux:dropdown>
                         </flux:table.cell>
                     </flux:table.row>
                 @empty
                     <flux:table.row>
                         <flux:table.cell colspan="4">
                             <flux:text class="text-center w-full py-6">Tidak ada data brand mobil tersedia.
                             </flux:text>
                         </flux:table.cell>
                     </flux:table.row>
                 @endforelse
             </flux:table.rows>
         </flux:table>
     </div>
 </div>
