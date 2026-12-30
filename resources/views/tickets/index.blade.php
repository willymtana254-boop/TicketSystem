@extends('layout')
@section('content')
<h1>Tickets</h1>

<details class="card">
    <summary>Report a problem</summary>
    <form method="post" action="{{ route('tickets.store') }}" enctype="multipart/form-data">
        @csrf
        <label>Title <input name="title" required></label>
        <label>Department
            <select name="department_id">
                @foreach($departments as $d)
                    <option value="{{ $d->id }}" @selected($d->id === auth()->user()->department_id)>{{ $d->name }}</option>
                @endforeach
            </select>
        </label>
        <label>Priority
            <select name="priority">
                <option>low</option>
                <option selected>medium</option>
                <option>high</option>
            </select>
        </label>
        <label>Category <select name="category">@foreach(['Network','Printer','Software','Hardware','Email','other'] as $c)<option>{{ $c }}</option>@endforeach</select></label>
        <label>Screenshot (optional,up to 2 MB) <input type="file" name="attachment" accept="image/*"></label>
        <label>What happened? <textarea name="description" required></textarea></label>
        <button>Submit ticket</button>
    </form>
</details>

<form class="card grid" method="get">
    <input name="search" value="{{ request('search') }}" placeholder="Search titles">
    <select name="status">
        <option value="">All statuses</option>
        @foreach(['open', 'in_progress', 'resolved'] as $s)
            <option value="{{ $s }}" @selected(request('status') === $s)>{{ str_replace('_', ' ', $s) }}</option>
        @endforeach
    </select>
    <button>Filter</button>
</form>

<div class="card wrap">
    <table>
        <tr><th>Ticket</th><th>Department</th><th>Priority</th><th>Status</th><th>Officer</th></tr>
        @forelse($tickets as $t)
            <tr>
                <td><a href="{{ route('tickets.show', $t) }}">#{{ $t->id }} {{ $t->title }}</a></td>
                <td>{{ $t->department->name }}</td>
                <td><span class="badge {{ $t->priority }}">{{ $t->priority }}</span></td>
                <td><span class="badge {{ $t->status }}">{{ str_replace('_', ' ', $t->status) }}</span></td>
                <td>{{ $t->officer?->name ?? 'Unassigned' }}</td>
            </tr>
        @empty
            <tr><td colspan="5">No tickets found.</td></tr>
        @endforelse
    </table>
</div>

@if($tickets->previousPageUrl())<a href="{{ $tickets->previousPageUrl() }}">Previous</a>@endif
@if($tickets->nextPageUrl())<a href="{{ $tickets->nextPageUrl() }}">Next</a>@endif
@endsection