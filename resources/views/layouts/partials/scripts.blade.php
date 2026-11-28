{{-- Ühised skriptid lehe lõpus: Bootstrap (public/vendor) ja saidi oma JS (public/build) --}}
<script src="{{ App\Support\Asset::url('vendor/bootstrap/js/bootstrap.bundle.min.js') }}" defer></script>
<script type="module" src="{{ App\Support\Asset::url('build/js/app.js') }}"></script>
@stack('scripts')
