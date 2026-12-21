<?php

namespace App\Livewire;

use App\Models\Doctor;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Find a Homeopathic Doctor — HOMEOCARE Pakistan')]
class DoctorDirectory extends Component
{
    #[Url]
    public string $search = '';

    #[Url]
    public string $city = '';

    #[Url]
    public string $specialty = '';

    public function resetFilters(): void
    {
        $this->search = '';
        $this->city = '';
        $this->specialty = '';
    }

    public function render()
    {
        $query = Doctor::where('application_status', 'approved');

        if ($this->search !== '') {
            $term = '%' . trim($this->search) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('full_name', 'like', $term)
                  ->orWhere('clinic_name', 'like', $term)
                  ->orWhere('qualification', 'like', $term)
                  ->orWhere('areas_of_practice', 'like', $term);
            });
        }

        if ($this->city !== '') {
            $query->where('city', $this->city);
        }

        if ($this->specialty !== '') {
            $query->where('areas_of_practice', 'like', '%' . $this->specialty . '%');
        }

        $doctors = $query->orderByDesc('is_featured')->latest()->get();

        $cities = ['Karachi', 'Lahore', 'Islamabad', 'Rawalpindi', 'Faisalabad', 'Multan'];
        $specialties = [
            'Skin & Eczema',
            'Respiratory & Asthma',
            'Women’s Health & PCOS',
            'Joint & Arthritis',
            'Digestive Disorders',
            'Pediatric Care',
            'Allergies & Sinusitis',
            'Migraine',
            'Kidney Stones',
            'Anxiety & Sleep',
        ];

        return view('livewire.doctor-directory', compact('doctors', 'cities', 'specialties'));
    }
}
