<?php

namespace Database\Seeders;

use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\MedicalStore;
use App\Models\PaymentMethod;
use App\Models\SubscriptionPlan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class HomeocareSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            return;
        }

        // Demo Admin Account (for local MVP demonstration only)
        User::updateOrCreate(
            ['email' => 'admin@homeocare.pk'],
            [
                'name' => 'HOMEOCARE Demo Admin',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        $doctors = [
            [
                'full_name' => 'Dr. Tariq Mahmood Qureshi',
                'slug' => 'dr-tariq-mahmood-qureshi',
                'email' => 'tariq.qureshi@demo.homeocare.pk',
                'phone' => '+92 300 2145890',
                'whatsapp' => '923002145890',
                'qualification' => 'BHMS (Karachi), DHMS',
                'nch_registration_number' => 'NCH-DEMO-1042',
                'city' => 'Karachi',
                'clinic_name' => 'Al-Shifa Classical Homeopathic Clinic',
                'clinic_address' => 'Suite 204, Clifton Block 5, Near Teen Talwar, Karachi',
                'areas_of_practice' => 'Skin & Eczema, Respiratory & Asthma, Migraine, Pediatric Care',
                'bio' => 'Practicing classical homeopathy in Clifton for over 14 years with a focus on chronic respiratory, dermatological, and constitutional care.',
                'consultation_availability' => 'Mon – Sat, 5:00 PM – 9:30 PM',
                'consultation_fee' => 1500,
                'experience_years' => 14,
                'application_status' => 'approved',
                'nch_verification_status' => 'verified',
                'is_featured' => true,
                'is_demo' => true,
            ],
            [
                'full_name' => 'Dr. Ayesha Siddiqui',
                'slug' => 'dr-ayesha-siddiqui',
                'email' => 'ayesha.siddiqui@demo.homeocare.pk',
                'phone' => '+92 321 4489120',
                'whatsapp' => '923214489120',
                'qualification' => 'BHMS (PU Lahore), M.Sc. Nutrition',
                'nch_registration_number' => 'NCH-DEMO-2189',
                'city' => 'Lahore',
                'clinic_name' => 'Gulberg Holistic Homeo Center',
                'clinic_address' => '48-B Main Boulevard, Gulberg III, Lahore',
                'areas_of_practice' => 'Women’s Health & PCOS, Hormonal Balance, Thyroid Care, Anxiety & Sleep',
                'bio' => 'Dedicated to women’s health, endocrine balance, and gentle constitutional homeopathic management in central Lahore.',
                'consultation_availability' => 'Mon – Fri, 3:00 PM – 8:00 PM',
                'consultation_fee' => 2000,
                'experience_years' => 11,
                'application_status' => 'approved',
                'nch_verification_status' => 'verified',
                'is_featured' => true,
                'is_demo' => true,
            ],
            [
                'full_name' => 'Dr. Kamran Haider',
                'slug' => 'dr-kamran-haider',
                'email' => 'kamran.haider@demo.homeocare.pk',
                'phone' => '+92 333 5120944',
                'whatsapp' => '923335120944',
                'qualification' => 'DHMS, PG Dip. Homeopathic Therapeutics',
                'nch_registration_number' => 'NCH-DEMO-3310',
                'city' => 'Islamabad',
                'clinic_name' => 'Margalla Homeopathic Medical Center',
                'clinic_address' => 'Plot 12, Jinnah Super Market, F-7 Markaz, Islamabad',
                'areas_of_practice' => 'Joint & Arthritis, Digestive Disorders, Allergies & Sinusitis, Kidney Stones',
                'bio' => 'Providing structured homeopathic consultations in F-7 Markaz with emphasis on musculoskeletal, digestive, and seasonal allergy care.',
                'consultation_availability' => 'Mon – Sat, 4:00 PM – 9:00 PM',
                'consultation_fee' => 1800,
                'experience_years' => 12,
                'application_status' => 'approved',
                'nch_verification_status' => 'verified',
                'is_featured' => true,
                'is_demo' => true,
            ],
            [
                'full_name' => 'Dr. Sanaullah Niazi',
                'slug' => 'dr-sanaullah-niazi',
                'email' => 'sanaullah.niazi@demo.homeocare.pk',
                'phone' => '+92 345 5893201',
                'whatsapp' => '923455893201',
                'qualification' => 'DHMS (Rawalpindi)',
                'nch_registration_number' => 'NCH-DEMO-4405',
                'city' => 'Rawalpindi',
                'clinic_name' => 'Saddar Homeo Care Clinic',
                'clinic_address' => 'Shop 9, Kashmir Road, Saddar, Rawalpindi',
                'areas_of_practice' => 'Digestive Disorders, Skin & Eczema, General Family Care',
                'bio' => 'Family homeopathic practitioner serving Rawalpindi patients with accessible daytime and evening consultations.',
                'consultation_availability' => 'Mon – Sat, 11:00 AM – 2:00 PM & 5:00 PM – 9:00 PM',
                'consultation_fee' => 1000,
                'experience_years' => 9,
                'application_status' => 'approved',
                'nch_verification_status' => 'unverified',
                'is_featured' => false,
                'is_demo' => true,
            ],
            [
                'full_name' => 'Dr. Farhana Yasmeen',
                'slug' => 'dr-farhana-yasmeen',
                'email' => 'farhana.yasmeen@demo.homeocare.pk',
                'phone' => '+92 301 7742190',
                'whatsapp' => '923017742190',
                'qualification' => 'BHMS, DHMS',
                'nch_registration_number' => 'NCH-DEMO-5120',
                'city' => 'Faisalabad',
                'clinic_name' => 'Lyallpur Homeopathic Polyclinic',
                'clinic_address' => 'D-Ground Commercial Area, Peoples Colony No. 1, Faisalabad',
                'areas_of_practice' => 'Pediatric Care, Women’s Health & PCOS, Respiratory & Asthma',
                'bio' => 'Focused on pediatric immunity, maternal wellness, and chronic respiratory support in Faisalabad.',
                'consultation_availability' => 'Mon – Sat, 3:30 PM – 8:30 PM',
                'consultation_fee' => 1200,
                'experience_years' => 8,
                'application_status' => 'approved',
                'nch_verification_status' => 'pending_review',
                'is_featured' => false,
                'is_demo' => true,
            ],
            [
                'full_name' => 'Dr. Bilal Ahmed Gillani',
                'slug' => 'dr-bilal-ahmed-gillani',
                'email' => 'bilal.gillani@demo.homeocare.pk',
                'phone' => '+92 306 6118940',
                'whatsapp' => '923066118940',
                'qualification' => 'DHMS (Multan)',
                'nch_registration_number' => 'NCH-DEMO-6088',
                'city' => 'Multan',
                'clinic_name' => 'Gillani Homeopathic Dispensary',
                'clinic_address' => 'Bosan Road, Near Chungi No. 9, Multan',
                'areas_of_practice' => 'Joint & Arthritis, Kidney Stones, Digestive Disorders, Migraine',
                'bio' => 'Serving South Punjab families with classical homeopathic remedies and personalized follow-up plans.',
                'consultation_availability' => 'Mon – Sat, 4:00 PM – 9:00 PM',
                'consultation_fee' => 1000,
                'experience_years' => 10,
                'application_status' => 'approved',
                'nch_verification_status' => 'verified',
                'is_featured' => true,
                'is_demo' => true,
            ],
            [
                'full_name' => 'Dr. Hina Fatima Rizvi',
                'slug' => 'dr-hina-fatima-rizvi',
                'email' => 'hina.rizvi@demo.homeocare.pk',
                'phone' => '+92 332 3901122',
                'whatsapp' => '923323901122',
                'qualification' => 'BHMS (Karachi)',
                'nch_registration_number' => 'NCH-DEMO-7701',
                'city' => 'Karachi',
                'clinic_name' => 'Gulshan Homeo Wellness',
                'clinic_address' => 'Block 13-D, Gulshan-e-Iqbal, Karachi',
                'areas_of_practice' => 'Skin & Eczema, Allergies & Sinusitis, Anxiety & Sleep',
                'bio' => 'New applicant awaiting administrative review for listing on HOMEOCARE Pakistan.',
                'consultation_availability' => 'Mon – Fri, 5:00 PM – 8:30 PM',
                'consultation_fee' => 1400,
                'experience_years' => 5,
                'application_status' => 'pending',
                'nch_verification_status' => 'unverified',
                'is_featured' => false,
                'is_demo' => true,
            ],
            [
                'full_name' => 'Dr. Usman Tariq Bhatti',
                'slug' => 'dr-usman-tariq-bhatti',
                'email' => 'usman.bhatti@demo.homeocare.pk',
                'phone' => '+92 300 8492011',
                'whatsapp' => '923008492011',
                'qualification' => 'DHMS',
                'nch_registration_number' => 'NCH-DEMO-8814',
                'city' => 'Lahore',
                'clinic_name' => 'Johar Town Homeo Clinic',
                'clinic_address' => 'G-1 Market, Johar Town, Lahore',
                'areas_of_practice' => 'Hair & Scalp, Skin & Eczema, Digestive Disorders',
                'bio' => 'New applicant awaiting administrative review for listing on HOMEOCARE Pakistan.',
                'consultation_availability' => 'Mon – Sat, 6:00 PM – 10:00 PM',
                'consultation_fee' => 1200,
                'experience_years' => 4,
                'application_status' => 'pending',
                'nch_verification_status' => 'unverified',
                'is_featured' => false,
                'is_demo' => true,
            ],
            [
                'full_name' => 'Dr. Zubair Akram (Incomplete Demo)',
                'slug' => 'dr-zubair-akram-demo',
                'email' => 'zubair.akram@demo.homeocare.pk',
                'phone' => '+92 312 9001122',
                'whatsapp' => '923129001122',
                'qualification' => 'DHMS',
                'nch_registration_number' => 'NCH-DEMO-0000',
                'city' => 'Rawalpindi',
                'clinic_name' => 'Sample Rejected Clinic',
                'clinic_address' => 'Commercial Market, Satellite Town, Rawalpindi',
                'areas_of_practice' => 'General Family Care',
                'bio' => 'Sample rejected application for demonstrating admin rejection workflow.',
                'consultation_availability' => 'By Appointment',
                'consultation_fee' => 800,
                'experience_years' => 2,
                'application_status' => 'rejected',
                'nch_verification_status' => 'unverified',
                'admin_notes' => 'Demo record: Incomplete NCH documentation provided.',
                'is_featured' => false,
                'is_demo' => true,
            ],
        ];

        foreach ($doctors as $doc) {
            Doctor::updateOrCreate(['slug' => $doc['slug']], $doc);
        }

        $clinics = [
            [
                'name' => 'Al-Shifa Classical Homeopathic Medical Center',
                'slug' => 'al-shifa-classical-homeopathic-medical-center',
                'city' => 'Karachi',
                'address' => 'Suite 204, Clifton Block 5, Near Teen Talwar, Karachi',
                'phone' => '+92 21 35861120',
                'timings' => 'Mon – Sat: 11:00 AM – 9:30 PM',
                'services' => 'Chronic Disease Management, Pediatric Homeopathy, Allergy & Asthma Clinic, In-House Dispensary',
                'lead_doctor_name' => 'Dr. Tariq Mahmood Qureshi',
                'is_verified_partner' => true,
                'is_demo' => true,
            ],
            [
                'name' => 'Gulberg Holistic Homeo Center',
                'slug' => 'gulberg-holistic-homeo-center',
                'city' => 'Lahore',
                'address' => '48-B Main Boulevard, Gulberg III, Lahore',
                'phone' => '+92 42 35758890',
                'timings' => 'Mon – Sat: 12:00 PM – 8:30 PM',
                'services' => 'Women’s Health & PCOS, Endocrine Support, Constitutional Case Taking, Tele-Consultation',
                'lead_doctor_name' => 'Dr. Ayesha Siddiqui',
                'is_verified_partner' => true,
                'is_demo' => true,
            ],
            [
                'name' => 'Margalla Homeopathic Medical Center',
                'slug' => 'margalla-homeopathic-medical-center',
                'city' => 'Islamabad',
                'address' => 'Plot 12, Jinnah Super Market, F-7 Markaz, Islamabad',
                'phone' => '+92 51 2654321',
                'timings' => 'Mon – Sat: 10:00 AM – 9:00 PM',
                'services' => 'Joint & Arthritis Care, Sinus & Allergy Clinic, Digestive Wellness, Senior Care',
                'lead_doctor_name' => 'Dr. Kamran Haider',
                'is_verified_partner' => true,
                'is_demo' => true,
            ],
            [
                'name' => 'Saddar Homeo Care Clinic & Dispensary',
                'slug' => 'saddar-homeo-care-clinic',
                'city' => 'Rawalpindi',
                'address' => 'Shop 9, Kashmir Road, Saddar, Rawalpindi',
                'phone' => '+92 51 5567890',
                'timings' => 'Mon – Sat: 11:00 AM – 9:00 PM',
                'services' => 'Family Homeopathy, Skin & Eczema, Acute Care Dispensary',
                'lead_doctor_name' => 'Dr. Sanaullah Niazi',
                'is_verified_partner' => false,
                'is_demo' => true,
            ],
            [
                'name' => 'Lyallpur Homeopathic Polyclinic',
                'slug' => 'lyallpur-homeopathic-polyclinic',
                'city' => 'Faisalabad',
                'address' => 'D-Ground Commercial Area, Peoples Colony No. 1, Faisalabad',
                'phone' => '+92 41 8543210',
                'timings' => 'Mon – Sat: 3:00 PM – 8:30 PM',
                'services' => 'Pediatric Immunity, Women’s Wellness, Respiratory Care',
                'lead_doctor_name' => 'Dr. Farhana Yasmeen',
                'is_verified_partner' => false,
                'is_demo' => true,
            ],
            [
                'name' => 'Gillani Homeopathic Center',
                'slug' => 'gillani-homeopathic-center',
                'city' => 'Multan',
                'address' => 'Bosan Road, Near Chungi No. 9, Multan',
                'phone' => '+92 61 6512340',
                'timings' => 'Mon – Sat: 4:00 PM – 9:00 PM',
                'services' => 'Renal & Stone Care, Arthritis Management, Digestive Health',
                'lead_doctor_name' => 'Dr. Bilal Ahmed Gillani',
                'is_verified_partner' => true,
                'is_demo' => true,
            ],
        ];

        foreach ($clinics as $clinic) {
            Clinic::updateOrCreate(['slug' => $clinic['slug']], $clinic);
        }

        $stores = [
            [
                'name' => 'Karachi Homeo Pharmacy & Remedies',
                'slug' => 'karachi-homeo-pharmacy-remedies',
                'city' => 'Karachi',
                'address' => 'M.A. Jinnah Road, Near Urdu Bazaar, Karachi',
                'phone' => '+92 21 32724510',
                'timings' => 'Mon – Sat: 9:30 AM – 9:00 PM',
                'brands_available' => 'Dr. Willmar Schwabe, Masood Homeopathic, Kent, Dr. Reckeweg, BM',
                'home_delivery' => true,
                'is_demo' => true,
            ],
            [
                'name' => 'Lahore Classical Homeo Store',
                'slug' => 'lahore-classical-homeo-store',
                'city' => 'Lahore',
                'address' => 'Anarkali Bazaar, Near Mall Road, Lahore',
                'phone' => '+92 42 37321109',
                'timings' => 'Mon – Sat: 10:00 AM – 9:30 PM',
                'brands_available' => 'Masood Homeopathic, Kamal Laboratories, Schwabe, Dr. Reckeweg',
                'home_delivery' => true,
                'is_demo' => true,
            ],
            [
                'name' => 'Capital Homeopathic Medical Store',
                'slug' => 'capital-homeopathic-medical-store',
                'city' => 'Islamabad',
                'address' => 'G-9 Markaz, Karachi Company, Islamabad',
                'phone' => '+92 51 2261980',
                'timings' => 'Daily: 10:00 AM – 10:00 PM',
                'brands_available' => 'Schwabe, Dr. Reckeweg, Masood Homeopathic, SBL',
                'home_delivery' => true,
                'is_demo' => true,
            ],
            [
                'name' => 'Pindi Homeo Traders & Store',
                'slug' => 'pindi-homeo-traders-store',
                'city' => 'Rawalpindi',
                'address' => 'Bohr Bazaar, Raja Bazaar Road, Rawalpindi',
                'phone' => '+92 51 5552319',
                'timings' => 'Mon – Sat: 9:30 AM – 8:30 PM',
                'brands_available' => 'Kamal Laboratories, Masood Homeopathic, Kent, BM',
                'home_delivery' => false,
                'is_demo' => true,
            ],
            [
                'name' => 'Faisalabad Homeo Medicos',
                'slug' => 'faisalabad-homeo-medicos',
                'city' => 'Faisalabad',
                'address' => 'Kotwali Road, Near Clock Tower, Faisalabad',
                'phone' => '+92 41 2619044',
                'timings' => 'Mon – Sat: 9:00 AM – 9:00 PM',
                'brands_available' => 'Masood Homeopathic, Schwabe, Brooks, Kent',
                'home_delivery' => true,
                'is_demo' => true,
            ],
            [
                'name' => 'Multan Crescent Homeopathic Store',
                'slug' => 'multan-crescent-homeopathic-store',
                'city' => 'Multan',
                'address' => 'Hussain Agahi Road, Multan',
                'phone' => '+92 61 4541128',
                'timings' => 'Mon – Sat: 9:30 AM – 9:00 PM',
                'brands_available' => 'Masood Homeopathic, Kamal Laboratories, Dr. Reckeweg, Schwabe',
                'home_delivery' => false,
                'is_demo' => true,
            ],
        ];

        foreach ($stores as $store) {
            MedicalStore::updateOrCreate(['slug' => $store['slug']], $store);
        }

        // Demo Payment Methods & Starter Plans
        foreach ([
            ['name' => 'Bank Transfer', 'code' => 'bank_transfer', 'account_title' => 'HOMEOCARE Pakistan (Demo)', 'account_number' => 'PK00DEMO000123456789', 'instructions' => 'Transfer exact PKR amount and upload IBFT receipt.'],
            ['name' => 'Easypaisa', 'code' => 'easypaisa', 'account_title' => 'HOMEOCARE Pakistan (Demo)', 'account_number' => '0300-0000001', 'instructions' => 'Send via Easypaisa app and upload screenshot with TID.'],
            ['name' => 'JazzCash', 'code' => 'jazzcash', 'account_title' => 'HOMEOCARE Pakistan (Demo)', 'account_number' => '0301-0000002', 'instructions' => 'Send via JazzCash app and upload screenshot with TID.'],
        ] as $pm) {
            PaymentMethod::updateOrCreate(['code' => $pm['code']], $pm + ['is_active' => true]);
        }

        SubscriptionPlan::updateOrCreate(['slug' => 'basic-monthly'], [
            'name' => 'Basic Monthly',
            'description' => 'Essential clinic profile and appointment scheduling.',
            'price_pkr' => 1500,
            'duration_days' => 30,
            'trial_eligible' => true,
            'trial_days' => 14,
            'features' => ['Custom Weekly Availability', 'Appointment Management', '14-Day Free Trial'],
            'restricted_features' => ['custom_availability', 'appointment_management'],
            'status' => 'active',
        ]);

        SubscriptionPlan::updateOrCreate(['slug' => 'professional-monthly'], [
            'name' => 'Professional Monthly',
            'description' => 'Full clinic scheduling, patient reviews insights, and priority support.',
            'price_pkr' => 3000,
            'duration_days' => 30,
            'trial_eligible' => true,
            'trial_days' => 14,
            'features' => ['Custom Weekly Availability', 'Appointment Management', 'Reviews & Ratings Insights'],
            'restricted_features' => ['custom_availability', 'appointment_management', 'reviews_insights'],
            'status' => 'active',
        ]);
    }
}
