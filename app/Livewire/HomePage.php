<?php

namespace App\Livewire;

use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\MedicalStore;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('HOMEOCARE Pakistan — Find. Connect. Care.')]
class HomePage extends Component
{
    public string $city = '';
    public string $specialty = '';

    public function searchDoctors()
    {
        return $this->redirectRoute('doctors.index', array_filter([
            'city' => $this->city,
            'specialty' => $this->specialty,
        ]), navigate: false);
    }

    public function render()
    {
        $featuredDoctors = Doctor::where('application_status', 'approved')
            ->where('is_featured', true)
            ->latest()
            ->take(4)
            ->get();

        $counts = [
            'doctors' => Doctor::where('application_status', 'approved')->count(),
            'clinics' => Clinic::count(),
            'stores' => MedicalStore::count(),
        ];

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
        ];

        return view('livewire.home-page', compact('featuredDoctors', 'counts', 'cities', 'specialties'));
    }
}
