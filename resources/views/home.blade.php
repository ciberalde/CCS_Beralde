@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <div class="text-center my-5">
        <img src="{{ asset('ccs_logo.png') }}" alt="CCS Logo" class="mb-4" style="max-width: 180px;">
        <h1 style="color: #FFD700; text-shadow: 2px 2px 8px #333;">Welcome to the College of Computer Studies!</h1>
        <p style="color: #eee; text-shadow: 1px 1px 4px #111;">The College of Computer Studies is an academic unit dedicated to providing quality education and training in computer science, information technology, and related fields. It aims to develop skilled professionals equipped with the knowledge and practical skills necessary to meet the demands of the rapidly evolving technology industry. The college fosters innovation, critical thinking, and ethical practices to prepare students for successful careers in computing and digital technologies.</p>
    </div>
@endsection