@extends('layouts.admin', ['title' => 'Muuda salmi'])

@section('content')
<div class="row">
    <div class="col-lg-8 col-xl-6">
        <h1 class="h3 mb-4">Muuda salmi</h1>

        <div class="card mb-4">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.verses.update', $verse) }}">
                    @method('PUT')
                    @include('admin.verses._form')
                </form>
            </div>
        </div>

        <div class="card border-danger-subtle">
            <div class="card-body">
                <h2 class="h6">Kustuta salm</h2>
                <form method="POST" action="{{ route('admin.verses.destroy', $verse) }}" data-confirm="Kas kustutada salm?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger">Kustuta salm</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
