<?php

// Dichiarazione del namespace - tutti i controller si trovano in App\Http\Controllers
namespace App\Http\Controllers;

// Importa la classe Request per gestire le richieste HTTP
use Illuminate\Http\Request;
// Importa il model Train per accedere ai dati dei treni
use App\Models\Train;

/**
 * PageController - gestisce le pagine principali del sito
 * Estende Controller che fornisce funzionalità base per tutti i controller
 */
class PageController extends Controller
{
    /**
     * Metodo index - gestisce la homepage del sito
     * Questo metodo viene chiamato quando l'utente visita la route "/"
     * 
     * @return \Illuminate\View\View
     */
    public function index()
    {
        /**
         * Recupera tutti i treni dalla data odierna in avanti
         * - Train::upcoming() chiama lo scope definito nel model
         * - Lo scope filtra per arrival_time >= today() e ordina cronologicamente
         * - get() esegue la query e restituisce una Collection di oggetti Train
         */
        $trains = Train::upcoming()->get();
        
        /**
         * Restituisce la view 'welcome' passando i dati dei treni
         * - view('welcome') cerca il file welcome.blade.php in resources/views/
         * - compact('trains') crea un array ['trains' => $trains]
         * - La variabile $trains sarà disponibile nella view Blade
         */
        return view('welcome', compact('trains'));
    }
}
