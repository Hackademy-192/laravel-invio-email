<x-layout>
    <section class="hero text-center">
        <div class="container">
            <h1 class="display-3 mb-3">Scopri il mondo, un viaggio alla volta</h1>
            <p class="lead mb-4">Le mete più belle a prezzi chiari, con prenotazione in pochi click.</p>
            <a href="{{ route('travels.index') }}" class="btn btn-accento btn-lg me-2">Vedi tutti i viaggi</a>
            <a href="{{ route('travels.booking') }}" class="btn btn-outline-light btn-lg">Prenota ora</a>
        </div>
    </section>

    <section class="container my-5">
        <h2 class="text-center mb-5">Perché sceglierci</h2>
        <div class="row g-4">
            <div class="col-12 col-md-4">
                <div class="feature-box text-center">
                    <div class="feature-icona">💶</div>
                    <h5 class="mt-3">Prezzi chiari</h5>
                    <p class="testo-attenuato mb-0">Nessun costo nascosto: quello che vedi è quello che paghi.</p>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="feature-box text-center">
                    <div class="feature-icona">⚡</div>
                    <h5 class="mt-3">Prenotazione veloce</h5>
                    <p class="testo-attenuato mb-0">Compili il modulo e ricevi subito la conferma via email.</p>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="feature-box text-center">
                    <div class="feature-icona">🌍</div>
                    <h5 class="mt-3">Mete per tutti</h5>
                    <p class="testo-attenuato mb-0">Città d'arte, isole e viaggi lontani: trova quello giusto per te.</p>
                </div>
            </div>
        </div>
    </section>
</x-layout>