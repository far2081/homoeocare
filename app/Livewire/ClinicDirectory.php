<?php

namespace App\Livewire;

use App\Models\Clinic;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Clinics & Medical Centers — HOMEOCARE Pakistan')]
class ClinicDirectory extends Component
{
    #[Url]
    public string $search = '';

    #[Url]
    public string $city = '';

    public function resetFilters(): void
    {
        $this->search = '';
        $this->city = '';
    }

    public function render()
    {
        $query = Clinic::query();

        if ($this->search !== '') {
            $term = '%' . trim($this->search) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                  ->orWhere('services', 'like', $term)
                  ->orWhere('address', 'like', $term)
                  ->orWhere('lead_doctor_name', 'like', $term);
            });
        }

        if ($this->city !== '') {
            $query->where('city', $this->city);
        }

        $clinics = $query->orderByDesc('is_verified_partner')->latest()->get();
        $cities = ['Karachi', 'Lahore', 'Islamabad', 'Rawalpindi', 'Faisalabad', 'Multan'];

        return view('livewire.clinic-directory', compact('clinics', 'cities'));
    }
}
