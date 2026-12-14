@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
    <div class="admin-card">
        <h1>Admin Dashboard</h1>
        <p>Welcome back, {{ Auth::user()->name }}.</p>
    </div>
@endsection