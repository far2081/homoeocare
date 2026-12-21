@extends('emails.layout')

@section('content')
    <h2 style="margin:0 0 12px 0; font-size:18px; color:#123F3B;">New Patient Appointment Request</h2>
    <p style="margin:0 0 16px 0;">Assalam-o-Alaikum <strong>{{ $appointment->doctor?->full_name ?? 'Doctor' }}</strong>,</p>
    <p style="margin:0 0 18px 0;">You have received a new appointment request via HOMEOCARE Pakistan.</p>

    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#F7F5EF; border-radius:10px; padding:16px; margin-bottom:20px;">
        <tr>
            <td style="padding:4px 0; font-size:13px;"><strong>Patient Name:</strong> {{ $appointment->patient_name }}</td>
        </tr>
        <tr>
            <td style="padding:4px 0; font-size:13px;"><strong>Preferred Date:</strong> {{ $appointment->preferred_date->format('M d, Y') }}</td>
        </tr>
        @if($appointment->preferred_time)
            <tr>
                <td style="padding:4px 0; font-size:13px;"><strong>Preferred Time:</strong> {{ $appointment->preferred_time }}</td>
            </tr>
        @endif
        <tr>
            <td style="padding:4px 0; font-size:13px;"><strong>Clinic:</strong> {{ $appointment->doctor?->clinic_name }}</td>
        </tr>
    </table>

    <p style="margin:0 0 20px 0; font-size:13px; color:#5a6965;">
        For patient privacy, full contact details are available inside your Doctor Portal. Please sign in to confirm or cancel this request.
    </p>

    <a href="{{ route('doctor.login') }}" style="display:inline-block; background-color:#123F3B; color:#FFFFFF; text-decoration:none; padding:12px 22px; border-radius:10px; font-size:13px; font-weight:600;">
        Open Doctor Portal
    </a>
@endsection
