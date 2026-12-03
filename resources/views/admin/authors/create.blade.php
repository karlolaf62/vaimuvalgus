@extends('layouts.admin', ['title' => 'Lisa autor'])

@section('content')
<h1 class="h4 mb-4">Lisa autor</h1>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.authors.store') }}" enctype="multipart/form-data">
            @include('admin.authors._form')
        </form>
    </div>
</div>

<p class="text-body-secondary small mt-3">Viiteid saab lisada pärast autori salvestamist.</p>
@endsection
