 # Challenge 1: Rate limiter mancante

## Scenario
La rotta pubblica `/articles/search` non aveva alcuna protezione contro richieste ripetute, esponendo il sistema ad attacchi di tipo DoS (Denial of Service).

## Attacco
Script `attack.sh`: 300 richieste consecutive su `http://cyber.blog:8000/articles/search?query=test`.

Risultato: tutte le 300 richieste hanno ottenuto risposta HTTP 200, confermando l'assenza di limiti.

![Attacco senza mitigazione](attacco-senza-mitigazione.jpeg)

## Mitigazione
Aggiunto il middleware di rate limiting di Laravel sulla rotta, in `routes/web.php`:

```php
Route::get('/articles/search', [ArticleController::class, 'articleSearch'])
    ->middleware('throttle:10,1')
    ->name('articles.search');
```

Limite: 10 richieste al minuto per indirizzo IP.

## Riprova
Rilanciato lo stesso script `attack.sh` dopo la mitigazione.

Risultato: le prime 10 richieste hanno ottenuto 200, tutte le successive hanno ricevuto 429 (Too Many Requests), confermando che l'attacco non va più a buon fine.

![Attacco dopo mitigazione](attacco-dopo-mitigazione.jpeg)