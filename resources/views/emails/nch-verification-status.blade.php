@extends('emails.layout')

@section('content')
    @php
        $status = $doctor->nch_verification_status;
    @endphp

    <h2 style="margin:0 0 12px 0; font-size:18px; color:#123F3B;">
        @if($status === 'pending_review')
            NCH Verification Submission Received
        @elseif($status === 'verified')
            NCH Verification Approved
        @elseif($status === 'rejected')
            NCH Verification Rejected
        @elseif($status === 'more_info_required')
            Additional Information Required
        @else
            NCH Verification Status Update
        @endif
    </h2>

    <p style="margin:0 0 16px 0;">Assalam-o-Alaikum <strong>{{ $doctor->full_name }}</strong>,</p>

    <p style="margin:0 0 18px 0;">
        @if($status === 'pending_review')
            We have received your NCH registration details and supporting documents. Your submission is currently <strong>pending administrative review</strong>.
        @elseif($status === 'verified')
            Your NCH registration verification on <strong>HOMEOCARE Pakistan</strong> has been <strong>approved</strong>. Your public profile now displays the verified status.
        @elseif($status === 'rejected')
            Your NCH verification submission could not be approved at this time. Please review the feedback below and resubmit corrected documents in your Doctor Portal.
        @elseif($status === 'more_info_required')
            An administrator has requested additional information or clearer documentation to complete your NCH verification.
        @endif
    </p>

    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#F7F5EF; border-radius:10px; padding:16px; margin-bottom:20px;">
        <tr>
            <td style="padding:4px 0; font-size:13px;"><strong>NCH Registration No.:</strong> {{ $doctor->nch_registration_number }}</td>
        </tr>
        <tr>
            <td style="padding:4px 0; font-size:13px;"><strong>Verification Status:</strong> {{ str_replace('_', ' ', ucfirst($status)) }}</td>
        </tr>
        @if($doctor->nch_review_reason && in_array($status, ['rejected', 'more_info_required'], true))
            <tr>
                <td style="padding:4px 0; font-size:13px;"><strong>Review Reason:</strong> {{ $doctor->nch_review_reason }}</td>
            </tr>
        @endif
    </table>

    <a href="{{ route('doctor.login') }}" style="display:inline-block; background-color:#123F3B; color:#FFFFFF; text-decoration:none; padding:12px 22px; border-radius:10px; font-size:13px; font-weight:600;">
        Open Doctor Portal
    </a>
@endsection
