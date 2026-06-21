@extends('layouts.master')

@section('title')
    Dashboard
@endsection

@section('content')

<h2>{{ $title }}</h2>

<p>Welcome, {{ $userName }}</p>

<p>Today's Date:
    {{ date('d-m-Y') }}
</p>

@endsection