@extends('layouts.app')

@section('content')

<div class="container">
    <h2>Activity Logs</h2>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>User</th>
                <th>Activity</th>
                <th>Description</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($logs as $log)
            <tr>
                <td>{{ $log->user }}</td>
                <td>{{ $log->activity }}</td>
                <td>{{ $log->description }}</td>
                <td>{{ \Carbon\Carbon::parse($log->created_at)->format('Y-m-d H:i:s') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection