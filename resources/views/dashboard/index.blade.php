@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('content')
    <div class="card">
        <div class="card-body">
            <p class="mb-0">Welcome to the {{ config('app.name') }} admin panel.</p>
        </div>
    </div>
@endsection
