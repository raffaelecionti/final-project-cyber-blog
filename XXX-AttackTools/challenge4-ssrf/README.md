# Challenge 4: Manomissione input (SSRF)

## Scenario
Il menu a tendina delle fonti NewsAPI nella pagina di scrittura articolo era
basato su un `<select wire:model="selectedApi">` i cui valori (URL completi)
venivano inviati al server senza controllo di appartenenza a una lista fissa,
e validati solo su protocollo/dominio generico in `HttpService.php`, dove
`internal.finance` era già whitelistato per l'uso legittimo lato admin.

## Attacco
Da DevTools, modificato il `value` di un'opzione del menu in
`http://internal.finance:8001/user-data.php`. Selezionando quell'opzione e
cliccando "Go" da un account writer (privilegi minimi), il server ha eseguito
la richiesta verso il servizio finanziario interno, restituendo nella risposta
Livewire i dati completi (saldo, transazioni, numeri di carta di credito) di
20 utenti.

Estratto della risposta (vedi sopra per il JSON completo):
```
"selectedApi":"http://internal.finance:8001/user-data.php",
"news":[{"users":[...,{"username":"john_doe","account_balance":1500.75,
"credit_card":[{"card_number":"4111-1111-1111-1111",...}]}...]}]
```

## Mitigazione
Due interventi distinti, in difesa in profondità:

**1. `app/Livewire/LatestNews.php`**: rimosso l'input libero `$selectedApi`.
Il client ora invia solo una chiave di paese (`it`, `gb`, `us`); il server
mappa quella chiave a un URL fisso tramite un array hardcoded `$countryApis`,
rifiutando ("Invalid selection") qualunque valore non presente in quella lista.

**2. `app/Services/HttpService.php`**: aggiunto un controllo sul ruolo
dell'utente per il dominio sensibile `internal.finance`, bloccando la
richiesta se l'utente autenticato non è admin, indipendentemente da come
l'URL viene costruito.

## Riprova
Ripetuto lo stesso attacco (modifica del `value` in `internal.finance` via
DevTools) da account writer.

Risultato: il server ha risposto `"news":"Invalid selection"`, senza eseguire
alcuna richiesta verso `internal.finance`. L'attacco SSRF non va più a buon
fine, bloccato già al primo livello di validazione (lista fissa).

![Riprova bloccata](riprova-ssrf-bloccata.jpeg)