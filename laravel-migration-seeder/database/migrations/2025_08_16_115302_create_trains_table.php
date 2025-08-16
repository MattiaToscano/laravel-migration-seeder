<?php

/**
 * Migration per creare la tabella "trains"
 * Le migration permettono di versionare e modificare lo schema del database
 * Il nome del file include timestamp per l'ordinamento cronologico
 */

// Importa le classi necessarie per la migration
use Illuminate\Database\Migrations\Migration;  // Classe base per migration
use Illuminate\Database\Schema\Blueprint;      // Per definire la struttura delle tabelle
use Illuminate\Support\Facades\Schema;         // Facade per operazioni sullo schema DB

// Definisce una classe anonima che estende Migration
return new class extends Migration
{
    /**
     * Metodo up() - eseguito quando si lancia la migration
     * Contiene le istruzioni per creare/modificare tabelle
     */
    public function up(): void
    {
        /**
         * Schema::create() crea una nuova tabella chiamata 'trains'
         * Il secondo parametro è una closure che riceve Blueprint $table
         */
        Schema::create('trains', function (Blueprint $table) {
            // Crea campo id auto-incrementale (chiave primaria)
            $table->id();
            
            // Campo string per il nome della compagnia (max 50 caratteri)
            $table->string('company', 50);
            
            // Campo string per la stazione di partenza (max 100 caratteri)
            $table->string('departure_station', 100);
            
            // Campo string per la stazione di arrivo (max 100 caratteri)
            $table->string('arrival_station', 100);
            
            // Campo date per memorizzare solo la data (senza ora)
            $table->date('arrival_time');
            
            // Campo integer per il codice numerico del treno
            $table->integer('train_code');
            
            // Campo smallInteger per il numero di carrozze (range più piccolo di integer)
            $table->smallInteger('total_carriges');
            
            // Campo boolean per indicare se il treno è in orario (true/false)
            $table->boolean('on_time_or_not');
            
            // Campo boolean per indicare se il treno è cancellato (true/false)
            $table->boolean('cancelled_or_not');
            
            // Aggiunge automaticamente i campi created_at e updated_at (timestamp)
            $table->timestamps();
        });
    }

    /**
     * Metodo down() - eseguito quando si fa rollback della migration
     * Contiene le istruzioni per annullare le modifiche del metodo up()
     */
    public function down(): void
    {
        /**
         * Schema::dropIfExists() elimina la tabella se esiste
         * Questo permette di fare rollback della migration in sicurezza
         */
        Schema::dropIfExists('trains');
    }
};
