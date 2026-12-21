@extends('emails.layout')

@section('content')
    <h2 style="margin:0 0 12px 0; font-size:18px; color:#123F3B;">
        @if($updateType === 'prescription')
            New Prescription Available
        @elseif($updateType === 'follow_up')
            Follow-Up Visit Scheduled
        @else
            Consultation Record Updated
        @endif
    </h2>

    <p style="margin:0 0 16px 0;">Assalam-o-Alaikum <strong>{{ $patientName }}</strong>,</p>

    <p style="margin:0 0 18px 0;">
        @if($updateType === 'prescription')
            <strong>{{ $doctor->full_name }}</strong> has added a new prescription to your HOMEOCARE Patient Portal.
        @elseif($updateType === 'follow_up')
            <strong>{{ $doctor->full_name }}</strong> has scheduled a follow-up visit for you{{ $followUpDate ? ' on ' . $followUpDate : '' }}.
        @else
            <strong>{{ $doctor->full_name }}</strong> has shared a consultation update in your HOMEOCARE Patient Portal.
        @endif
    </p>

    <p style="margin:0 0 20px 0; font-size:12px; color:#5a6965;">
        For your privacy, clinical details and prescriptions are not included in emails. Please sign in to your Patient Portal to view or print your records.
    </p>

    <a href="{{ route('patient.login') }}" style="display:inline-block; background-color:#123F3B; color:#FFFFFF; text-decoration:none; padding:12px 22px; border-radius:10px; font-size:13px; font-weight:600;">
        Open Patient Portal
    </a>
@endsection
