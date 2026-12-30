@extends('layout')
@section('content')
<div class="card">
    <h1>#{{ $ticket->id }} {{ $ticket->title }}</h1>
    <p>
        <span class="badge {{ $ticket->priority }}">{{ $ticket->priority }}</span>
        <span class="badge {{ $ticket->status }}">{{ str_replace('_', ' ', $ticket->status) }}</span>
    </p>
    <p>{{ $ticket->department->name }}. Requested by {{ $ticket->requester->name }}. Officer: {{ $ticket->officer?->name ?? 'Unassigned' }}.</p>
    <p>{{ $ticket->description }}</p>
    <p>Category:
        {{ $ticket->category }}. Due:{{ $ticket-> due_at?->timezone('Africa/Nairobi')->format('j M Y,H:i') ?? 'not set'}}
        @if($ticket->isOverdue())<span class="badge high">overdue</span>@endif</p>
        @if($ticket->attachment)<p><a href="{{ route('tickets.attachment',$ticket) }}" target="_blank">View screenshot</a>
    </p>
    @endif
</div>

@if(auth()->user()->role === 'admin')
<form class="card" method="post" action="{{ route('tickets.assign', $ticket) }}">
    @csrf
    @method('PATCH')
    <label>Reassign to
        <select name="officer_id">
            @foreach(\App\Models\User::where('role', 'officer')->orderBy('name')->get() as $o)
                <option value="{{ $o->id }}" @selected($o->id == $ticket->officer_id)>{{ $o->name }}</option>
            @endforeach
        </select>
    </label>
    <button>Reassign</button>
</form>
@endif

<div class="card">
    @foreach($ticket->comments as $c)
        <p><b>{{ $c->user->name }}:</b> {{ $c->body }}</p>
    @endforeach

    <form method="post" action="{{ route('tickets.update', $ticket) }}">
        @csrf
        @method('PATCH')
        <label>Comment <textarea name="comment"></textarea></label>
        @if(auth()->user()->role !== 'staff')
            <label>Status
                <select name="status">
                    @foreach(['open', 'in_progress', 'resolved'] as $s)
                        <option value="{{ $s }}" @selected($ticket->status === $s)>{{ str_replace('_', ' ', $s) }}</option>
                    @endforeach
                </select>
            </label>
        @endif
        <button>Save</button>
    </form>
</div>
@if ($ticket->status === 'resolved' && $ticket->requester_id === auth()->id())
    <form class="card" method="post" action="{{ route('tickets.rate',$ticket) }}">@csrf @method('PATCH')
        <label>Rate the help(5 is best)<select name="rating">@foreach([5,4,3,2,1] as $n)<option
        @selected($ticket ->rating == $n)>{{ $n }}</option>@endforeach</select>
        </label>
    <button>Send rating</button>
    </form>
endif
<div class="card"><h3>History</h3>
@foreach(Illuminate\Support\Facades\DB::table('ticket_logs')->where('ticket_id',$ticket->id)->orderBy('id')->get() as $log)
<p>{{ \Carbon\Carbon::parse($log->created_at)->timezone('Africa/Nairobi')->format('j M,H:i') }}:{{ $log->entry }}</p>
@endforeach
</div>
@endsection