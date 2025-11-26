@extends('layouts.app')
@section('title', 'Admin Login')

@section('content')
<div class="main">
<div class="outer">
    <div class="header">
     <h2 >Admin Login</h2>
</div>
   <div class="form-container">
    
<form method="POST" action="{{ route('admin.login') }}">
    @csrf
    <div class="form-group">
        <label>Email address</label>
        <input type="email" name="email" placeholder="Enter your email" required>
    </div>
    <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" placeholder="Enter your password" required>
    </div>
    <div style="margin-top:8px;">
        <button type="submit">Login</button>
        <!-- <a href="/register" style="margin-left:12px;">Don't have an account? Register here.</a> -->
    </div>
    @if(session('error'))
        <div style="color:red; margin-top:8px;">{{ session('error') }}</div>
    @endif
</form>
</div>
</div>

@endsection
@section('css')
<link rel="stylesheet" href="{{ asset('css/login.css') }}">
@endsection
