{{--
    Report status badge. Arabic label and colour come from App\Enums\ReportStatus.
    Usage: <x-badge status="in_progress" />   or   <x-badge :status="$report->status" />
    status: new | received | in_progress | resolved | rejected (string or enum)
--}}
@props(['status'])

@php
    use App\Enums\ReportStatus;

    $status = $status instanceof ReportStatus ? $status : ReportStatus::from($status);
@endphp

<span {{ $attributes->class(['badge', 'badge--'.$status->value]) }}>{{ $status->label() }}</span>
