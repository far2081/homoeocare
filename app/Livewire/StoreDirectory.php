<?php

namespace App\Livewire;

use App\Models\MedicalStore;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Homeopathic Medical Stores — HOMEOCARE Pakistan')]
class StoreDirectory extends Component
{
    #[Url]
    public string $search = '';

    #[Url]
    public string $city = '';

    public bool $deliveryOnly = false;

    public function resetFilters(): void
    {
        $this->search = '';
        $this->city = '';
        $this->deliveryOnly = false;
    }

    public function render()
    {
        $query = MedicalStore::query();

        if ($this->search !== '') {
            $term = '%' . trim($this->search) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                  ->orWhere('brands_available', 'like', $term)
                  ->orWhere('address', 'like', $term);
            });
        }

        if ($this->city !== '') {
            $query->where('city', $this->city);
        }

        if ($this->deliveryOnly) {
            $query->where('home_delivery', true);
        }

        $stores = $query->orderByDesc('home_delivery')->latest()->get();
        $cities = ['Karachi', 'Lahore', 'Islamabad', 'Rawalpindi', 'Faisalabad', 'Multan'];

        return view('livewire.store-directory', compact('stores', 'cities'));
    }
}
