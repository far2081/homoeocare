# HOMEOCARE Pakistan

**Find. Connect. Care.**

HOMEOCARE Pakistan is a Pakistan-wide Homeopathic Healthcare Network MVP connecting patients with homeopathic doctors, clinics and medical centers, and homeopathic medical stores across major Pakistani cities.

---

## Features

- **Public Directory & Search**
  - Search approved homeopathic doctors by name, clinic, qualification, city, and area of practice.
  - Browse clinics & medical centers and homeopathic medical stores (including home delivery availability and stocked brands).
  - View detailed doctor profiles with clinic address, availability, WhatsApp/phone contact, and online appointment request submission.
- **Doctor Onboarding**
  - Working doctor registration form with validation.
  - New registrations are created with `pending` listing status and `unverified` NCH status until reviewed.
- **Admin Portal**
  - Overview metrics for doctors, pending/approved/rejected applications, clinics, and medical stores.
  - Application review table with search, status filtering, detail modal, and approve/reject actions.
  - Separate NCH verification status management (`unverified`, `pending_review`, `verified`) — listing approval never automatically marks NCH registration as verified.
  - View submitted patient appointment requests and contact inquiries.

- **Patient Portal (`/patient/register`, `/patient/login`, `/patient/dashboard`)**
  - Secure patient registration (server-enforced `patient` role), rate-limited login, and password reset flow.
  - Real-time appointment overview metrics (Total, Upcoming, Pending, Confirmed, Cancelled).
  - View appointment details, appointment history, cancel eligible future appointments, and update profile/password.
- **Doctor Management & NCH Verification System**
  - Doctors can submit NCH registration numbers and private verification documents (PDF, JPG, PNG) stored outside `public/` on the private `local` disk.
  - Authorized-only document downloads via `/verification-documents/{document}` (owner doctor or admin only).
  - Admin Dashboard supports paginated search, 7 status/verification filters, document review, and `Verified` / `Rejected` / `More Info Required` decisions with required review reasons and email notifications.
  - Doctors can view admin feedback and resubmit corrected documents from the Doctor Portal.
- **Advanced Appointment Scheduling & Double-Booking Prevention**
  - Doctors can configure per-day weekly working hours, consultation duration (15–60 min), breaks, daily appointment limits, and holidays/unavailable dates.
  - Automatic future time-slot generation using the configured application timezone.
  - Transaction-locked booking (`DB::transaction` + `lockForUpdate()`) backed by a unique `active_slot_key` constraint to prevent concurrent double-booking while releasing cancelled slots.
  - Doctor Portal includes Today, Daily, Weekly, and Upcoming schedule views; Admin Portal includes appointment search, status filters, and conflict detection.
- **Patient Reviews & Doctor Ratings**
  - Only authenticated patients with `completed` appointments can submit one review per appointment (enforced by server validation and a unique `appointment_id` database constraint).
  - Public Doctor Profiles and the Doctor Portal display real average ratings, 1–5 star distributions, and verified-patient approved reviews.
  - Authenticated users can report suspicious reviews (duplicate-protected); Admin Dashboard provides full review moderation (`Approve`, `Hide`, `Remove` with audit reasons) without auto-deleting records.
- **Doctor Onboarding & Platform Settings**
  - Extended doctor registration collects experience, fee, bio, WhatsApp, and optional private verification documents while keeping directory approval separate from NCH verification.
  - Approved doctors see an interactive onboarding checklist (`Practice Profile`, `NCH Verification`, `Weekly Availability`, `Subscription Plan`) with skip/resume support.
  - Admin **Platform Settings** tab persistently configures platform name, tagline, logo/favicon, public contact info, currency, timezone, cancellation policy, registration toggles, safe maintenance mode (`503` for public, full access for admins), and granular email notification toggles.
- **Subscription & Revenue Management (Pakistan Manual Payments)**
  - Admin can manage subscription plans (PKR pricing, duration, trial eligibility, included/gated features), payment methods (`Bank Transfer`, `Easypaisa`, `JazzCash`), and feature access restrictions.
  - Doctors can activate a one-time eligible free trial or submit manual payment requests with private receipt uploads (`/payment-proofs/{payment}`).
  - Admin Revenue Dashboard tracks verified PKR revenue (approved payments only), monthly revenue, active/trial/expired subscriptions, and payment verification with transaction locking.
  - Shared-hosting friendly expiry sync runs automatically on access checks (plus optional `php artisan subscriptions:expire` command).
- **Transactional Email Notifications**
  - Synchronous, cPanel-friendly Laravel Mail notifications for new appointment requests (to doctor), appointment confirmation/cancellation (to patient), and application approval/rejection (to doctor).
  - Duplicate-safe and resilient to missing patient email addresses.

---

## Technology Stack

- **Backend:** PHP 8.3+, Laravel 13, Livewire 4
- **Frontend:** Tailwind CSS v4, Alpine.js (via Livewire), Vite
- **Database:** SQLite (local MVP demo) / PostgreSQL-ready via Laravel `.env`

---

## Installation Instructions

1. **Clone the repository**
   ```bash
   git clone <your-repository-url>
   cd homoeodoctor
   ```

2. **Install PHP & Node dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment Setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Configure your database connection in `.env`. For quick local SQLite setup:
   ```env
   DB_CONNECTION=sqlite
   ```
   Ensure `database/database.sqlite` exists:
   ```bash
   touch database/database.sqlite
   ```

4. **Database Migration & Seeding**
   ```bash
   php artisan migrate --seed
   ```
   This creates all tables and seeds sample Pakistani doctors, clinics, medical stores, and a local development admin account.

5. **Build Frontend Assets**
   ```bash
   npm run build
   ```

---

## Local Development Commands

- Start the Laravel development server:
  ```bash
  php artisan serve
  ```
- Run Vite in development mode (optional, for live CSS/JS reload):
  ```bash
  npm run dev
  ```
- Run the automated test suite:
  ```bash
  php artisan test
  ```

---

## Demo Access (Development-Only)

> **Warning:** The seeded admin account and sample records are for **local development and MVP demonstration only**. Change all credentials and disable demo seeding before deploying to any shared or production environment.

- **Admin Portal URL:** `/admin/login`
- **Development Admin Email:** `admin@homeocare.pk` (seeded by `Database\Seeders\HomeocareSeeder`)
- **Development Admin Password:** Set in `database/seeders/HomeocareSeeder.php` for local testing (use the **Auto-fill** button on `/admin/login` during local demos).

---

## Current MVP Limitations

- Uses SQLite by default for local demonstration; production deployments should configure PostgreSQL or MySQL.
- NCH registration verification is manually managed by administrators; no external NCH API integration exists.
