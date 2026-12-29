@extends('layout')
@section('content')
<h1>People and departments</h1>
<form class="card" method="post" action="{{ route('departments.store') }}">@csrf
<label>New department <input name="name" required></label><button>Add department</button></form>
<form class="card" method="post" action="{{ route ('people.store') }}">@csrf 
<label>Name <input name="name" required></label>
<label>Email <input type="email" name="email" required></label>
<label>Password (8 or more characters) <input type="password" name="password" required></label>
<label>Role <select name="role"><option>staff</option><option>officer</option><option>admin</option></select></label>
<label>Department<select name="department_id"><option value="">None</option>
@foreach($departments as $d)<option value="{{ $d->id }}">{{ $d->name }}</option>@endforeach</select></label>
<button>Add user</button></form>
<div class="card wrap"><table>
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Role</th>
    <th>New password</th>
</tr>
@foreach($users as $u)
    <tr>
        <td>{{ $u->name }}</td>
        <td>{{ $u->email }}</td>
        <td>{{ $u->role }}</td>
        <td><form method="post" action="{{ route('people.password',$u) }}">@csrf @method('PATCH')
            <input type="password" name="password" minlength="8" required><button>Change</button></form>
        </td>
    </tr>
@endforeach
</table></div>
@if ($users->previousPageUrl())<a href="{{ $users->previousPageUrl() }}">Previous</a>@endif
@if($users->nextPageUrl())<a href="{{ $users->nextpageUrl() }}">Next</a>@endif
@endsection