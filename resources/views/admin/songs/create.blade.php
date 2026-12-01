@extends('layouts.admin', ['title' => 'Lisa laul'])

@section('content')
<h1 class="h3 mb-4">Lisa laul</h1>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.songs.store') }}">
            @include('admin.songs._form')
        </form>
    </div>
</div>

<p class="text-body-secondary small mt-3">Autoreid ja viiteid saab lisada pärast laulu salvestamist.</p>
@endsection
