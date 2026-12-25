<h1>Grazie per la tua prenotazione!</h1>

<p>Ciao {{ $booking['first_name'] }} {{ $booking['last_name'] }},</p>
<p>abbiamo ricevuto la tua richiesta per il seguente viaggio:</p>

<ul>
    <li>Destinazione: {{ $travel['destination'] }}</li>
    <li>Durata: {{ $travel['duration'] }}</li>
    <li>Prezzo: € {{ $travel['price'] }}</li>
    <li>Id viaggio: {{ $booking['travel_id'] }}</li>
</ul>

<p>Ti risponderemo all'indirizzo {{ $booking['email'] }}.</p>