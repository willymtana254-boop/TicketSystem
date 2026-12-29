@extends('layout')
@section('content')
<h1>Rotations</h1>

<form method="post" action="{{ route('rotations.generate') }}">
    @csrf
    <label>Start date <input type="date" name="starts_on" required></label>
    <label>Length in weeks <input type="number" name="weeks" value="4" min="1" max="26"></label>
    <button>Create rotation</button>
</form>

<h2>Current and upcoming ({{ $rotations->count() }} postings)</h2>
<div class="wrap">
    <table>
        <tr><th>Officer</th><th>Department</th><th>From</th><th>To</th></tr>
        @forelse($rotations as $r)
            <tr>
                <td>{{ $r->user->name }}</td>
                <td>{{ $r->department->name }}</td>
                <td>{{ \Carbon\Carbon::parse($r->starts_on)->format('j M Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($r->ends_on)->format('j M Y') }}</td>
            </tr>
        @empty
            <tr><td colspan="4">No current rotation. Create one above.</td></tr>
        @endforelse
    </table>
</div>
@endsection