@extends('layouts.admin', ['title' => 'Muuda kategooriat'])

@section('content')
<div class="row">
    <div class="col-lg-8 col-xl-6">
        <h1 class="h3 mb-4">Muuda kategooriat</h1>

        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.categories.update', $category) }}">
                    @method('PUT')
                    @include('admin.categories._form')
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
