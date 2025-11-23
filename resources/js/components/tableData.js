export default function tableData({
    initialData = [],
    searchable = ['name'],
    sortable = ['name']
} = {}) {
    return {
        rows: initialData,
        searchable,
        sortable,
        sortBy: '',
        sortDesc: false,
        currentPage: 1,
        perPage: 10,
        search: '',

        xInit() {
            window.Livewire.on('update-table', ({ data }) => {
                this.rows = data;
                this.currentPage = 1;
            });
        },

        get sorted() {
            let filtered = this.rows;

            // 🔍 dynamic search using props
            if (this.search.trim() !== '') {
                const keyword = this.search.toLowerCase();

                filtered = filtered.filter(row =>
                    this.searchable.some(key =>
                        String(row[key] ?? '')
                            .toLowerCase()
                            .includes(keyword)
                    )
                );
            }

            // no sorting selected
            if (!this.sortBy || !this.sortable.includes(this.sortBy)) {
                return filtered;
            }

            // sorting logic
            return [...filtered].sort((a, b) => {
                let valA = a[this.sortBy] ?? '';
                let valB = b[this.sortBy] ?? '';

                if (!isNaN(valA) && !isNaN(valB)) {
                    return this.sortDesc
                        ? parseFloat(valB) - parseFloat(valA)
                        : parseFloat(valA) - parseFloat(valB);
                }

                valA = String(valA).toLowerCase();
                valB = String(valB).toLowerCase();

                return this.sortDesc
                    ? valB.localeCompare(valA)
                    : valA.localeCompare(valB);
            });
        },

        get paginated() {
            const start = (this.currentPage - 1) * this.perPage;
            return this.sorted.slice(start, start + this.perPage);
        },

        get totalPages() {
            return Math.ceil(this.sorted.length / this.perPage);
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
        }
    };
}
