<x-layout>
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
                <h1 class="mb-4">Prenota il tuo viaggio</h1>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <form action="{{ route('travels.book') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="first_name" class="form-label">Nome</label>
                        <input type="text" name="first_name" id="first_name" class="form-control" value="{{ old('first_name') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="last_name" class="form-label">Cognome</label>
                        <input type="text" name="last_name" id="last_name" class="form-control" value="{{ old('last_name') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="travel_id" class="form-label">Viaggio</label>
                        <select name="travel_id" id="travel_id" class="form-select" required>
                            @foreach ($travels as $travel)
                                <option value="{{ $travel['id'] }}" {{ request('travel_id') == $travel['id'] ? 'selected' : '' }}>
                                    {{ $travel['destination'] }} - {{ $travel['duration'] }} - € {{ $travel['price'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-accento w-100">Invia prenotazione</button>
                </form>
            </div>
        </div>
    </div>
</x-layout>