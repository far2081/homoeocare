@extends('emails.layout')

@section('content')
    @php
        $isConfirmed = $appointment->status === 'confirmed';
    @endphp

    <h2 style="margin:0 0 12px 0; font-size:18px; color:#123F3B;">
        Appointment {{ $isConfirmed ? 'Confirmed' : 'Cancelled' }}
    </h2>

    <p style="margin:0 0 16px 0;">Assalam-o-Alaikum <strong>{{ $appointment->patient_name }}</strong>,</p>
    <p style="margin:0 0 18px 0;">
        @if($isConfirmed)
            Your appointment request with <strong>{{ $appointment->doctor?->full_name }}</strong> has been <strong>confirmed</strong>.
        @else
            Your appointment request with <strong>{{ $appointment->doctor?->full_name }}</strong> has been <strong>cancelled</strong>.
        @endif
    </p>

    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#F7F5EF; border-radius:10px; padding:16px; margin-bottom:20px;">
        <tr>
            <td style="padding:4px 0; font-size:13px;"><strong>Doctor:</strong> {{ $appointment->doctor?->full_name }}</td>
        </tr>
        <tr>
            <td style="padding:4px 0; font-size:13px;"><strong>Clinic:</strong> {{ $appointment->doctor?->clinic_name }}, {{ $appointment->doctor?->city }}</td>
        </tr>
        <tr>
            <td style="padding:4px 0; font-size:13px;"><strong>Date:</strong> {{ $appointment->preferred_date->format('M d, Y') }}</td>
        </tr>
        @if($appointment->preferred_time)
            <tr>
                <td style="padding:4px 0; font-size:13px;"><strong>Time Slot:</strong> {{ $appointment->preferred_time }}</td>
            </tr>
        @endif
        @if($appointment->doctor?->phone)
            <tr>
                <td style="padding:4px 0; font-size:13px;"><strong>Clinic Phone:</strong> {{ $appointment->doctor->phone }}</td>
            </tr>
        @endif
    </table>

    <a href="{{ route('doctors.index') }}" style="display:inline-block; background-color:#16766D; color:#FFFFFF; text-decoration:none; padding:12px 22px; border-radius:10px; font-size:13px; font-weight:600;">
        Browse HOMEOCARE Directory
    </a>
@endsection
