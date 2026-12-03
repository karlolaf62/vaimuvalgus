@extends('layouts.admin', ['title' => 'Lisa salm'])

@section('content')
<div class="row">
    <div class="col-lg-8 col-xl-6">
        <h1 class="h3 mb-4">Lisa salm</h1>

        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.verses.store') }}">
                    @include('admin.verses._form')
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
