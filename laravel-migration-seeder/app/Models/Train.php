<?php

// Dichiarazione del namespace - raggruppa le classi in una struttura organizzata
namespace App\Models;

// Importa la classe Model di Eloquent per ereditare le funzionalità ORM
use Illuminate\Database\Eloquent\Model;

// Definisce la classe Train che estende Model per rappresentare la tabella "trains"
class Train extends Model
{
    /**
     * Proprietà $fillable - definisce quali campi possono essere assegnati in massa
     * Questo protegge da mass assignment attacks permettendo solo questi campi
     * nelle operazioni create() e update()
     */
    public $fillable = [
        'company',              // Nome della compagnia ferroviaria
        'departure_station',    // Stazione di partenza
        'arrival_station',      // Stazione di arrivo
        'arrival_time',         // Data e ora di arrivo
        'train_code',           // Codice identificativo del treno
        'total_carriges',       // Numero totale di carrozze
        'on_time_or_not',      // Booleano: true se in orario, false se in ritardo
        'cancelled_or_not'     // Booleano: true se cancellato, false se attivo
    ];

    /**
     * Proprietà $casts - converte automaticamente i tipi di dato dal database
     * Laravel applicherà queste conversioni quando accedi agli attributi
     */
    public $casts = [
        'arrival_time' => 'date',      // Converte stringa DB in oggetto Carbon (data)
        'on_time_or_not' => 'boolean', // Converte 0/1 DB in true/false PHP
        'cancelled_or_not' => 'boolean' // Converte 0/1 DB in true/false PHP
    ];

    /**
     * Scope "upcoming" - metodo per filtrare i treni
     * Gli scope in Laravel iniziano con "scope" seguito dal nome
     * Questo scope può essere chiamato con Train::upcoming()
     * 
     * @param $query - Query Builder di Eloquent
     * @return Query Builder modificato
     */
    public function scopeUpcoming($query)
    {
        // Filtra i treni con arrival_time maggiore o uguale alla data odierna
        return $query->where('arrival_time', '>=', today())
                    // Ordina i risultati per data di arrivo in ordine crescente (cronologico)
                    ->orderBy('arrival_time', 'asc');
    }
}
