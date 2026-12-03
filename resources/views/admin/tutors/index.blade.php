@extends('layouts.admin')
@section('title', 'Tutors')

@section('content')
<div class="container">
    <div class="page-head section-head" style="margin-bottom:0">
        <div><h1>Tutors</h1><p class="muted" style="margin:0">Active tutors appear on the Tutors page, the homepage and the subject pages that match their specialties.</p></div>
        <a class="btn btn-teal" href="{{ route('admin.tutors.create') }}">Add tutor</a>
    </div>
    @if ($tutors->isEmpty())
        <div class="card"><p style="margin:0">No tutors yet. Add your team so clients can see who they'll learn from before they pay.</p></div>
    @else
    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Credentials</th><th>Specialties</th><th>Verified</th><th>Bookings</th><th>Rating</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @foreach ($tutors as $tutor)
                <tr>
                    <td><strong>{{ $tutor->name }}</strong></td>
                    <td>{{ $tutor->credentials }}</td>
                    <td class="small">{{ $tutor->specialties }}</td>
                    <td>{!! $tutor->license_verified ? '<span class="verified">Yes</span>' : '<span class="muted">No</span>' !!}</td>
                    <td>{{ $tutor->bookings_count }}</td>
                    <td>{{ $tutor->reviews_avg_rating ? number_format($tutor->reviews_avg_rating, 1) : '—' }}</td>
                    <td>{!! $tutor->is_active ? '<span class="tag tag-confirmed">Active</span>' : '<span class="tag">Hidden</span>' !!}</td>
                    <td><a class="btn btn-sm btn-ghost" href="{{ route('admin.tutors.edit', $tutor) }}">Edit</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection
