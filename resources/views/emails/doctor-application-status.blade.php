@extends('emails.layout')

@section('content')
    @php
        $isApproved = $doctor->application_status === 'approved';
    @endphp

    <h2 style="margin:0 0 12px 0; font-size:18px; color:#123F3B;">
        Doctor Application {{ $isApproved ? 'Approved' : 'Status Update' }}
    </h2>

    <p style="margin:0 0 16px 0;">Assalam-o-Alaikum <strong>{{ $doctor->full_name }}</strong>,</p>
    <p style="margin:0 0 18px 0;">
        @if($isApproved)
            Your practitioner listing on <strong>HOMEOCARE Pakistan</strong> has been <strong>approved</strong> and is now visible in our public directory.
        @else
            Your practitioner application on <strong>HOMEOCARE Pakistan</strong> has been <strong>rejected</strong> following administrative review.
        @endif
    </p>

    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#F7F5EF; border-radius:10px; padding:16px; margin-bottom:20px;">
        <tr>
            <td style="padding:4px 0; font-size:13px;"><strong>Clinic:</strong> {{ $doctor->clinic_name }}, {{ $doctor->city }}</td>
        </tr>
        <tr>
            <td style="padding:4px 0; font-size:13px;"><strong>Listing Status:</strong> {{ ucfirst($doctor->application_status) }}</td>
        </tr>
        <tr>
            <td style="padding:4px 0; font-size:13px;"><strong>NCH Verification Status:</strong> {{ str_replace('_', ' ', ucfirst($doctor->nch_verification_status)) }}</td>
        </tr>
        @if($doctor->admin_notes)
            <tr>
                <td style="padding:4px 0; font-size:13px;"><strong>Administrator Notes:</strong> {{ $doctor->admin_notes }}</td>
            </tr>
        @endif
    </table>

    <p style="margin:0 0 20px 0; font-size:12px; color:#5a6965;">
        Note: Directory listing approval is managed separately from independent NCH registration verification.
    </p>

    <a href="{{ route('doctor.login') }}" style="display:inline-block; background-color:#123F3B; color:#FFFFFF; text-decoration:none; padding:12px 22px; border-radius:10px; font-size:13px; font-weight:600;">
        Sign In to Doctor Portal
    </a>
@endsection
