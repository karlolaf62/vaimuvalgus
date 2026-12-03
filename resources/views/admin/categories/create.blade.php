@extends('layouts.admin', ['title' => 'Lisa kategooria'])

@section('content')
<div class="row">
    <div class="col-lg-8 col-xl-6">
        <h1 class="h4 mb-4">Lisa kategooria</h1>

        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.categories.store') }}">
                    @include('admin.categories._form')
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
