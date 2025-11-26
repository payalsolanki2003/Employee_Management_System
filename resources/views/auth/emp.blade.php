@extends('layouts.app')
@section('title', 'Employee Login')

@section('content')
<div class="main">
<div class="outer">
    <div class="header">
     <h2 >Employee Login</h2>
</div>
   <div class="form-container">
    
<form action="">
    Email address <input type="email" name="email" placeholder="Enter your email"><br><br>
    Password <input type="password" name="password" placeholder="Enter your password"><br>
    <button>Login</button>
    <a href="/register">Don't have an account? Register here.</a>
</form>
</div>
</div>

@endsection
@section('css')
<link rel="stylesheet" href="{{ asset('css/login.css') }}">
@endsection