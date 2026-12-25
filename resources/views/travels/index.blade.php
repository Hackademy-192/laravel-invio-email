<x-layout>
    <div class="container my-5">
        <h1 class="mb-4">Tutti i viaggi</h1>
        <div class="row g-4">
            @foreach ($travels as $travel)
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card card-viaggio h-100">
                        <div class="banner-viaggio colore-{{ $loop->iteration % 3 }}">✈️</div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $travel['destination'] }}</h5>
                            <span class="badge badge-durata align-self-start mb-3">{{ $travel['duration'] }}</span>
                            <p class="prezzo">€ {{ $travel['price'] }}</p>
                            <a href="{{ route('travels.show', $travel['id']) }}" class="btn btn-accento mt-auto">Scopri il viaggio</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-layout>