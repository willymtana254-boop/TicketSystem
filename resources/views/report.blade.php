@extends('layout')
@section('content')
<h1>Report</h1>

<div class="card wrap">
    <table>
        <tr><th>Department</th><th>Tickets</th><th>Resolved</th><th>Average hours</th><th>Average rating</th></tr>
        @foreach($rows as $row)
            <tr>
                <td>{{ $row['name'] }}</td>
                <td>{{ $row['total'] }}</td>
                <td>{{ $row['resolved'] }}</td>
                <td>{{ $row['hours'] }}</td>
                <td>{{ $row['rating'] ?: '-' }}</td>
            </tr>
        @endforeach
    </table>
</div>

<div class="card wrap">
    <h3>Equipment with most tickets</h3>
    <table>
        <tr><th>Tag</th><th>Tickets</th></tr>
        @foreach($assets as $a)
            <tr>
                <td>{{ $a->asset_tag }}</td>
                <td>{{ $a->n }}</td>
            </tr>
        @endforeach
    </table>
</div>
@endsection