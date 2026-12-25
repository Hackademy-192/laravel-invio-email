<x-layout>
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
                <div class="card card-viaggio">
                    <div class="banner-viaggio colore-{{ $travel['id'] % 3 }}">✈️</div>
                    <div class="card-body p-4">
                        <h2 class="card-title">{{ $travel['destination'] }}</h2>
                        <span class="badge badge-durata mb-3">{{ $travel['duration'] }}</span>
                        <p class="prezzo">€ {{ $travel['price'] }}</p>
                        <a href="{{ route('travels.booking', ['travel_id' => $travel['id']]) }}" class="btn btn-accento me-2">Prenota questo viaggio</a>
                        <a href="{{ route('travels.index') }}" class="btn btn-outline-secondary">Torna ai viaggi</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>