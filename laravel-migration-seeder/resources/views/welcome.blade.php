{{-- 
    File Blade template per la homepage
    Blade è il motore di template di Laravel che permette di mescolare HTML e PHP
    I commenti Blade si scrivono con {{-- commento --}}
--}}

<!DOCTYPE html>
<html lang="en">
<head>
    {{-- Meta tag per la codifica dei caratteri --}}
    <meta charset="UTF-8">
    {{-- Meta tag per il responsive design --}}
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Meta tag per la compatibilità con Internet Explorer --}}
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    {{-- Titolo della pagina che appare nella tab del browser --}}
    <title>Treni - Laravel Migration Seeder</title>
    
    {{-- CSS interno per lo styling della pagina --}}
    <style>
        /* Stile generale del body */
        body {
            font-family: Arial, sans-serif;  /* Font sans-serif per leggibilità */
            margin: 0;                      /* Rimuove margini di default */
            padding: 20px;                  /* Aggiunge padding interno */
            background-color: #f5f5f5;     /* Colore di sfondo grigio chiaro */
        }
        
        /* Container principale che centra il contenuto */
        .container {
            max-width: 1200px;             /* Larghezza massima responsive */
            margin: 0 auto;                /* Centra orizzontalmente */
        }
        
        /* Stile del titolo principale */
        h1 {
            color: #333;                    /* Colore grigio scuro */
            text-align: center;            /* Testo centrato */
            margin-bottom: 30px;           /* Spazio sotto il titolo */
        }
        
        /* Grid CSS per organizzare le card dei treni */
        .trains-grid {
            display: grid;                                      /* Usa CSS Grid */
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); /* Colonne responsive */
            gap: 20px;                                         /* Spazio tra le card */
        }
        
        /* Stile per ogni card del treno */
        .train-card {
            background: white;                     /* Sfondo bianco */
            border-radius: 8px;                   /* Angoli arrotondati */
            padding: 20px;                        /* Spazio interno */
            box-shadow: 0 2px 10px rgba(0,0,0,0.1); /* Ombra sottile */
            border-left: 4px solid #007bff;      /* Bordo sinistro blu */
        }
        
        /* Stile per il codice del treno */
        .train-code {
            font-size: 18px;                     /* Dimensione font grande */
            font-weight: bold;                   /* Testo in grassetto */
            color: #007bff;                      /* Colore blu */
            margin-bottom: 10px;                 /* Spazio sotto */
        }
        
        /* Stile per il nome della compagnia */
        .company {
            font-size: 16px;                     /* Dimensione font media */
            color: #333;                         /* Colore grigio scuro */
            margin-bottom: 15px;                 /* Spazio sotto */
        }
        
        /* Stile per le informazioni del percorso */
        .route {
            font-size: 14px;                     /* Dimensione font piccola */
            color: #666;                         /* Colore grigio medio */
            margin-bottom: 10px;                 /* Spazio sotto */
        }
        
        /* Stile per la data di arrivo */
        .arrival-time {
            font-size: 14px;                     /* Dimensione font piccola */
            font-weight: bold;                   /* Testo in grassetto */
            color: #28a745;                      /* Colore verde */
            margin-bottom: 10px;                 /* Spazio sotto */
        }
        
        /* Container per i badge di stato */
        .status {
            display: flex;                       /* Layout flessibile */
            gap: 10px;                          /* Spazio tra elementi */
            margin-top: 15px;                   /* Spazio sopra */
        }
        
        /* Stile base per tutti i badge di stato */
        .status-badge {
            padding: 4px 8px;                   /* Spazio interno piccolo */
            border-radius: 4px;                 /* Angoli leggermente arrotondati */
            font-size: 12px;                    /* Font molto piccolo */
            font-weight: bold;                  /* Testo in grassetto */
        }
        
        /* Stile per badge "in orario" - verde */
        .on-time {
            background-color: #d4edda;          /* Sfondo verde chiaro */
            color: #155724;                     /* Testo verde scuro */
        }
        
        /* Stile per badge "in ritardo" - giallo */
        .delayed {
            background-color: #fff3cd;          /* Sfondo giallo chiaro */
            color: #856404;                     /* Testo giallo scuro */
        }
        
        /* Stile per badge "cancellato" - rosso */
        .cancelled {
            background-color: #f8d7da;          /* Sfondo rosso chiaro */
            color: #721c24;                     /* Testo rosso scuro */
        }
        
        /* Stile per il messaggio quando non ci sono treni */
        .no-trains {
            text-align: center;                 /* Testo centrato */
            color: #666;                        /* Colore grigio */
            font-size: 18px;                    /* Font grande */
            margin-top: 50px;                   /* Spazio sopra grande */
        }
    </style>
</head>
<body>
    {{-- Container principale della pagina --}}
    <div class="container">
        {{-- Titolo della pagina --}}
        <h1> Treni in Partenza</h1>
        
        {{-- 
            Direttiva Blade @if - controlla se ci sono treni da mostrare
            $trains->count() > 0 verifica se la Collection ha elementi
        --}}
        @if($trains->count() > 0)
            {{-- Container grid per le card dei treni --}}
            <div class="trains-grid">
                {{-- 
                    Direttiva Blade @foreach - cicla attraverso tutti i treni
                    $trains è la Collection passata dal controller
                    $train è la variabile per ogni singolo treno nel ciclo
                --}}
                @foreach($trains as $train)
                    {{-- Card per ogni singolo treno --}}
                    <div class="train-card">
                        {{-- 
                            Codice del treno - {{ }} stampa variabili PHP
                            $train->train_code accede alla proprietà train_code del model
                        --}}
                        <div class="train-code">Treno {{ $train->train_code }}</div>
                        
                        {{-- Nome della compagnia ferroviaria --}}
                        <div class="company">{{ $train->company }}</div>
                        
                        {{-- Informazioni sul percorso del treno --}}
                        <div class="route">
                            <strong>Da:</strong> {{ $train->departure_station }}<br>
                            <strong>A:</strong> {{ $train->arrival_station }}
                        </div>
                        
                        {{-- 
                            Data di arrivo formattata
                            $train->arrival_time è un oggetto Carbon (grazie al cast nel model)
                            ->format('d/m/Y') formatta la data in formato italiano
                        --}}
                        <div class="arrival-time">
                             {{ $train->arrival_time->format('d/m/Y') }}
                        </div>
                        
                        {{-- Numero di carrozze del treno --}}
                        <div>
                             {{ $train->total_carriges }} carrozze
                        </div>
                        
                        {{-- Sezione status del treno con logica condizionale --}}
                        <div class="status">
                            {{-- 
                                Direttive Blade per la logica condizionale
                                @if, @elseif, @else verificano lo stato del treno
                            --}}
                            @if($train->cancelled_or_not)
                                {{-- Se il treno è cancellato, mostra badge rosso --}}
                                <span class="status-badge cancelled">Cancellato</span>
                            @elseif($train->on_time_or_not)
                                {{-- Se il treno è in orario, mostra badge verde --}}
                                <span class="status-badge on-time">In Orario</span>
                            @else
                                {{-- Altrimenti (in ritardo), mostra badge giallo --}}
                                <span class="status-badge delayed">In Ritardo</span>
                            @endif
                        </div>
                    </div>
                @endforeach {{-- Fine del ciclo foreach --}}
            </div>
        @else
            {{-- Messaggio mostrato quando non ci sono treni da visualizzare --}}
            <div class="no-trains">
                <p>Nessun treno in partenza dalla data odierna.</p>
            </div>
        @endif {{-- Fine della condizione if --}}
    </div>
</body>
</html>