<?php

namespace App\Livewire;

use App\Models\Doctor;
use App\Services\ExternalClinicSearchService;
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

    #[Url]
    public string $listingType = 'all'; // all, registered, external

    public string $viewMode = 'list'; // list, map

    public function resetFilters(): void
    {
        $this->search = '';
        $this->city = '';
        $this->specialty = '';
        $this->listingType = 'all';
    }

    public function render()
    {
        $query = Doctor::publiclyVisible()
            ->withAvg('approvedReviews', 'rating')
            ->withCount('approvedReviews');

        if ($this->search !== '') {
            $term = '%' . trim($this->search) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('full_name', 'like', $term)
                  ->orWhere('clinic_name', 'like', $term)
                  ->orWhere('clinic_address', 'like', $term)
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

        $doctors = $this->listingType === 'external'
            ? collect()
            : $query->orderByDesc('is_featured')->latest()->get();

        $externalClinics = [];
        $externalError = null;
        $externalConfigured = false;

        if ($this->listingType !== 'registered' && ($this->search !== '' || $this->city !== '' || $doctors->isEmpty() || $this->listingType === 'external')) {
            $external = app(ExternalClinicSearchService::class)->search($this->search, $this->city, $doctors);
            $externalClinics = $external['results'];
            $externalError = $external['error'];
            $externalConfigured = $external['configured'];
        }

        $cities = ['Karachi', 'Lahore', 'Islamabad', 'Rawalpindi', 'Faisalabad', 'Multan', 'Peshawar', 'Quetta', 'Sialkot', 'Gujranwala'];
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

        return view('livewire.doctor-directory', compact(
            'doctors',
            'externalClinics',
            'externalError',
            'externalConfigured',
            'cities',
            'specialties'
        ));
    }
}
