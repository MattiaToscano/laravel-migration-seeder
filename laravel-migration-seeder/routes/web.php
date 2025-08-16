<?php

/**
 * File delle rotte web - definisce tutte le rotte HTTP del sito
 * Questo file viene caricato automaticamente da Laravel
 */

// Importa la facade Route per definire le rotte
use Illuminate\Support\Facades\Route;
// Importa il PageController per collegarlo alle rotte
use App\Http\Controllers\PageController;

/**
 * Definisce una rotta GET per la homepage "/"
 * 
 * Route::get() - definisce una rotta che risponde solo alle richieste GET
 * '/' - URL che attiva questa rotta (homepage)
 * [PageController::class, 'index'] - array che specifica:
 *   - PageController::class: la classe del controller da utilizzare
 *   - 'index': il metodo da chiamare all'interno del controller
 * 
 * Quando un utente visita http://localhost:8000/, Laravel:
 * 1. Trova questa rotta
 * 2. Istanzia PageController
 * 3. Chiama il metodo index()
 * 4. Restituisce la risposta del metodo
 */
Route::get('/', [PageController::class, 'index']);
