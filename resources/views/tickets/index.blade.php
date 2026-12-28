@extends('layout')
@section('content')
<h1>Tickets</h1>
<details>summary>Report a problem</summary>
<form method="post" action="{{ route('tickets.store') }}">@csrf 
<label>Title <input name="title" required></label>
<label>Department <select name="department_id">@foreach($departments as $d)<option value="{{ $d->id }}"
@selected($d->id === auth()->user()->department_id)>{{ $d->name }}</option>@endforeach</select></label>
<label>Priority <select name="priority"><option>low</option><option selected>medium</option><option>high</option></select></label>
<label>What happened? <textarea name="description" required></textarea></label>
<button>Submit ticket</button>
</form>
</details>
<div class="wrap">
<table>
    <tr>
        <th>Ticket</th>
        <th>Department</th>
        <th>Priority</th>
        <th>Status</th>
        <th>Officer</th>
    </tr>
 @forelse($tickets as $t)
    <tr>
        <td><a href="{{ route('tickets.show',$t) }}">#{{ $t->id }}{{ $t->title }}</a></td>
        <td>{{ $t->department->name }}</td>
        <td>{{ $t->priority }}</td>
        <td>{{ str_replace('_','',$t->status) }}</td>
        <td>{{ $t->officer?->name ?? 'Unassigned' }}</td>
    </tr>
@empty
<tr><td colspan="5"> No tickets yet.</td></tr>
@endforelse
</table>
</div>
<p>
@if($tickets->previousPageUrl())<a href="{{ $tickets->previousPageUrl() }}">Previous</a>@endif
@if($tickets->nextPageUrl())<a href="{{ $tickets->nextPageUrl() }}">Next</a>@endif
</p>
@endsection