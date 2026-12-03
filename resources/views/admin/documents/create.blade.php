@extends('layouts.admin', ['title' => 'Lisa dokument'])

@section('content')
<h1 class="h4 mb-4">Lisa dokument</h1>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.documents.store') }}" enctype="multipart/form-data">
            @include('admin.documents._form')
        </form>
    </div>
</div>

<p class="text-body-secondary small mt-3">Autoreid ja viiteid saab lisada pärast dokumendi salvestamist.</p>
@endsection
