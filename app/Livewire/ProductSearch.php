<?php
namespace App\Livewire;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Product;

class ProductSearch extends Component
{
    use WithPagination;
    public $search = '';

    public function updatingSearch() { $this->resetPage(); }

    public function render()
    {
        return view('livewire.product-search', [
            'products' => Product::with('category')->search($this->search)->latest()->paginate(10)
        ]);
    }
}