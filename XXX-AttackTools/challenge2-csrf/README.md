# Challenge 2: Operazioni critiche in GET

## Scenario
Le rotte critiche di cambio ruolo (`/admin/{user}/set-admin`, `/admin/{user}/set-revisor`, `/admin/{user}/set-writer`) erano implementate con metodo GET. Laravel esenta di default le richieste GET dalla protezione CSRF, esponendo il sistema ad attacchi CSRF che portano a privilege escalation verticale.

## Attacco
Pagina `XXX-AttackTools/csrf/index.html`: una pagina esca (tema "adozione orsetti") con un link nascosto (`display:none`) puntato a `http://internal.admin:8000/admin/7/set-admin`. Dopo 5 secondi dal caricamento, uno script clicca automaticamente il link nascosto.

Scenario simulato: un amministratore (Steve Lorren) con sessione attiva su `internal.admin:8000` apre la pagina. Dopo 5 secondi, senza alcuna interazione consapevole, la richiesta viene inviata con i suoi cookie di sessione.

Risultato: l'utente Kevin Ross (id 7, ruolo Attacker) è stato promosso ad amministratore (`is_admin` passato da 0 a 1), confermato sia dal messaggio "Kevin Ross (Attacker) is now administrator" sia dal database.

![Attacco riuscito](attacco-riuscito-csrf.jpeg)

## Mitigazione
1. Cambiate le rotte da GET a PATCH in `routes/web.php`:

```php
Route::patch('/admin/{user}/set-admin', [AdminController::class, 'setAdmin'])->name('admin.setAdmin');
Route::patch('/admin/{user}/set-revisor', [AdminController::class, 'setRevisor'])->name('admin.setRevisor');
Route::patch('/admin/{user}/set-writer', [AdminController::class, 'setWriter'])->name('admin.setWriter');
```

2. Sostituiti i link con form protetti da CSRF in `resources/views/components/requests-table.blade.php`:

```blade
<form action="{{ route('admin.setAdmin', $user) }}" method="POST">
    @csrf
    @method('PATCH')
    <button type="submit" class="btn btn-secondary">Enable {{ $role }}</button>
</form>
```

Questo richiede un token CSRF valido (generato da `@csrf`) per ogni richiesta, impossibile da falsificare da una pagina esterna.

## Riprova
Ripetuto lo stesso attacco (pagina `csrf/index.html`) con admin loggato e sessione attiva.

Risultato: il server ha rifiutato la richiesta con `MethodNotAllowedHttpException`:
"The GET method is not supported for route admin/7/set-admin. Supported methods: PATCH."

Kevin Ross è rimasto utente normale (`is_admin = 0`), confermando che l'attacco CSRF non va più a buon fine.

![Riprova bloccata](riprova-bloccata-csrf.jpg)