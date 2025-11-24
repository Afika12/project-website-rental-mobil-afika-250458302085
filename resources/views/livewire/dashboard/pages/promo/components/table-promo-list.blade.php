 <div x-data="tableData(@js($promos))" x-init="xInit()" class="relative rounded-lg overflow-hidden flex flex-col gap-4">
     <div class="flex flex-col md:flex-row justify-between gap-4">
         <flux:input x-model="search" type="text" placeholder="Cari Kode Promo...." icon="magnifying-glass"
             class="w-full min-w-50 md:max-w-70 focus:outline-none focus:ring-0 focus:ring-offset-0 focus:border-0" />
         <flux:button icon="plus-circle" size="sm" type="outline" variant="primary" class=""
             wire:click="createPromo">
             Tambah Promo
         </flux:button>
     </div>
     <div
         class="overflow-x-auto rounded-lg overflow-hidden  border border-neutral-200 dark:border-neutral-700 bg-neutral-900/50">
         <table class="min-w-full text-sm text-left rounded-lg overflow-hidden">
             <thead class="bg-accent/80 text-white sticky top-0 z-10 h-15 select-none">
                 <tr>
                     <th class="px-4 py-3 cursor-pointer w-full min-w-80" @click="sort('code')">
                         <span class="flex items-center">
                             <flux:text class="text-white text-start px-3 line-clamp-2">Kode Promo</flux:text>
                             <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                 width="24" height="24" fill="none" viewBox="0 0 24 24">
                                 <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                     stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4" />
                             </svg>
                         </span>
                     </th>
                     <th class="px-4 py-3 cursor-pointer w-full min-w-80" @click="sort('discount_percent')">
                         <span class="flex items-center">
                             <flux:text class="text-white text-start px-3 line-clamp-2">Persentase Diskon</flux:text>
                             <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                 width="24" height="24" fill="none" viewBox="0 0 24 24">
                                 <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                     stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4" />
                             </svg>
                         </span>
                     </th>
                     <th class="px-4 py-3 cursor-pointer w-full min-w-80" @click="sort('usage_limit')">
                         <span class="flex items-center">
                             <flux:text class="text-white text-start px-3 line-clamp-2">Limit Penggunaan</flux:text>
                             <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                 width="24" height="24" fill="none" viewBox="0 0 24 24">
                                 <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                     stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4" />
                             </svg>
                         </span>
                     </th>
                     <th class="px-4 py-3 cursor-pointer w-20">
                         <flux:text class="text-white text-start px-3 line-clamp-2">Aksi</flux:text>
                     </th>
                 </tr>
             </thead>
             <tbody class="divide-y-1 divide-neutral-200 dark:divide-neutral-700">
                 <template x-if="paginated.length > 0">
                     <template x-for="item in paginated" :key="item.id">
                         <tr class="bg-white dark:bg-neutral-900 border-neutral-200 dark:border-white/10 h-12">
                             <td class="px-4 py-2 dark:bg-neutral-800">
                                 <flux:text class="px-3 line-clamp-2">
                                     <span x-text="item.code"></span>
                                 </flux:text>
                             </td>
                             <td class="px-4 py-2 dark:bg-neutral-800">
                                 <flux:text class="px-3 line-clamp-2">
                                     <span x-text="item.discount_percent"></span>%
                                 </flux:text>
                             </td>
                             <td class="px-4 py-2 dark:bg-neutral-800">
                                 <flux:text class="px-3 line-clamp-2">
                                     <span x-text="item.usage_limit"></span>
                                 </flux:text>
                             </td>
                             <td class="px-4 py-2 bg-white dark:bg-neutral-800 flex gap-2">
                                 <flux:dropdown>
                                     <flux:button size="sm" icon:trailing="ellipsis-vertical"></flux:button>
                                     <flux:menu>
                                         <flux:menu.item icon="eye" @click="$wire.showDetail(item.id)">Detail
                                         </flux:menu.item>
                                         <flux:menu.item variant="danger" icon="trash"
                                             @click="$wire.confirmDelete(item.id)">Hapus</flux:menu.item>
                                     </flux:menu>
                                 </flux:dropdown>
                             </td>
                         </tr>
                     </template>
                 </template>
                 <template x-if="paginated.length === 0">
                     <tr class="bg-white dark:bg-neutral-900 border-neutral-200 dark:border-white/10">
                         <td colspan="7" class="text-center bg-accent/5 text-neutral-500 dark:text-white/80 py-10">
                             Data tidak ditemukan
                         </td>
                     </tr>
                 </template>
             </tbody>
         </table>
     </div>
     <!-- Pagination -->

     <div
         class="flex items-center justify-between px-4 rounded-lg overflow-hidden  border border-neutral-200 dark:border-neutral-700  py-4 bg-accent/5">
         <flux:button size="sm" icon="arrow-left" color="green" variant="outline"
             class="text-white cursor-pointer" @click="prevPage"> Sebelum
         </flux:button>

         <span class="text-sm">Page <span x-text="currentPage"></span> of <span x-text="totalPages"></span></span>
         <flux:button size="sm" icon:trailing="arrow-right" color="green" variant="outline"
             class="text-white cursor-pointer" @click="nextPage"> Berikutnya
         </flux:button>
     </div>
 </div>



 <script>
     function tableData(initialData = []) {
         return {
             rows: initialData,
             sortBy: '',
             sortDesc: false,
             currentPage: 1,
             perPage: 10,
             search: '',
             xInit() {
                 window.Livewire.on('update-promos', ({
                     promos
                 }) => {
                     this.rows = promos;
                     this.currentPage = 1;
                 });
             },

             get sorted() {
                 let filtered = this.rows;

                 if (this.search.trim() !== '') {
                     const keyword = this.search.toLowerCase();
                     filtered = filtered.filter(row =>
                         String(row.code).toLowerCase().includes(keyword)
                     );
                 }

                 if (!this.sortBy) return filtered;

                 return [...filtered].sort((a, b) => {
                     let valA = a[this.sortBy] ?? '';
                     let valB = b[this.sortBy] ?? '';

                     if (!isNaN(valA) && !isNaN(valB)) {
                         return this.sortDesc ?
                             parseFloat(valB) - parseFloat(valA) :
                             parseFloat(valA) - parseFloat(valB);
                     }

                     valA = String(valA).toLowerCase();
                     valB = String(valB).toLowerCase();

                     return this.sortDesc ?
                         valB.localeCompare(valA) :
                         valA.localeCompare(valB);
                 });
             },


             get paginated() {
                 const start = (this.currentPage - 1) * this.perPage;
                 return this.sorted.slice(start, start + this.perPage);
             },

             get totalPages() {
                 return Math.ceil(this.rows.length / this.perPage);
             },

             sort(field) {
                 if (this.sortBy === field) {
                     this.sortDesc = !this.sortDesc;
                 } else {
                     this.sortBy = field;
                     this.sortDesc = false;
                 }
             },

             nextPage() {
                 if (this.currentPage < this.totalPages) this.currentPage++;
             },

             prevPage() {
                 if (this.currentPage > 1) this.currentPage--;
             },
         };
     }

 </script>
