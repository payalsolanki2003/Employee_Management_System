@extends('layouts.app')

@section('title', 'Employee List')

@section('content')
<link rel="stylesheet" href="{{ asset('css/employee_list.css') }}">

<div class="employee-wrapper">

    <div class="employee-header">
        <h2>Employee List</h2>

        <div class="admin-info">
            <span>Hi, Admin</span>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="logout-btn">Log Out</button>
            </form>
        </div>
    </div>

    <div class="employee-card">
        <table class="employee-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Qualification</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>{{ $user->full_name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ optional($user->qualifications->first())->qualification ?? '' }}</td>
                    <td>
                        <a href="{{ route('user.profile', $user->id) }}" class="view-link">View</a>
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>
    </div>

</div>

@endsection
