<?php

namespace App\Livewire\General\Pages\CarList;

use App\Models\Brand;
use App\Models\Car;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

class Index extends Component
{
    #[Layout('components.layouts.general')]
    public $limit = 10;
    public $search = '';
    public $selectedBrand = null;


    public function loadMore()
    {
        $this->limit += 10;
    }

    public function resetFilters()
    {
        $this->search = '';
        $this->selectedBrand = null;
    }

    #[Computed()]
    public function brands()
    {
        return Brand::all();
    }

    #[Computed()]
    public function cars()
    {
        return Car::with('brand')
            ->when($this->search, fn($query) => $query->where('name', 'like', '%' . $this->search . '%'))
            ->when($this->selectedBrand, fn($query) => $query->where('brand_id', $this->selectedBrand))
            ->orderBy('created_at', 'desc')
            ->paginate($this->limit);
    }
    public function render()
    {
        return view('livewire.general.pages.car-list.index');
    }
}
