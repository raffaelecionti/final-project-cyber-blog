# Challenge 3: Log mancanti per operazioni critiche

## Scenario
Il sistema non registrava alcuna informazione sulle operazioni critiche (login,
logout, registrazione, gestione articoli, cambio ruolo), violando i principi di
accountability e non-repudiation. Come visto nella Challenge 1, un attacco DoS
non lasciava alcuna traccia di chi lo avesse eseguito.

## Mitigazione
Aggiunto il logging delle operazioni critiche, tramite la facade `Log` di Laravel,
che scrive su `storage/logs/laravel.log`:

1. **Login / Logout / Registrazione**: tramite listener sugli eventi nativi di
   Laravel (`Login`, `Logout`, `Registered`) in `app/Providers/AppServiceProvider.php`,
   compatibili anche con Fortify, il sistema di autenticazione usato dal progetto.

2. **Creazione / modifica / eliminazione articolo**: in
   `app/Http/Controllers/ArticleController.php`, nei metodi `store`, `update`, `destroy`.

3. **Assegnazione / cambio ruolo**: in `app/Http/Controllers/AdminController.php`,
   nei metodi `setAdmin`, `setRevisor`, `setWriter`.

## Risultato

Estratto da `storage/logs/laravel.log` dopo l'implementazione, relativo a un
login, un logout, due registrazioni (con login automatico successivo):

```
[2026-12-15 09:40:09] local.INFO: Test log di prova
[2026-12-15 09:52:15] local.INFO: Logout effettuato {"user_id":5,"email":"admin@aulab.it","ip":"127.0.0.1"}
[2026-12-15 09:56:37] local.INFO: Nuova registrazione