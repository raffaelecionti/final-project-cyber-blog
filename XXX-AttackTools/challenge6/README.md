# Challenge 6: Uso non corretto della proprietà fillable nei modelli

## Scenario
Il modello `User` dichiarava `$fillable` troppo permissivo, includendo i campi
di ruolo (`is_admin`, `is_revisor`, `is_writer`) oltre ai dati di profilo
(`name`, `email`, `password`). Il controller del profilo utente usava
`$user->update($request->all())`, passando senza filtro tutti i dati ricevuti
dal form, anche campi non previsti dall'interfaccia.

## Attacco
Creata una pagina di profilo (nome, email, password) volutamente vulnerabile.
Da Console del browser, aggiunto un campo nascosto `is_admin=1` al form prima
dell'invio:

```js
const hidden = document.createElement('input');
hidden.type = 'hidden';
hidden.name = 'is_admin';
hidden.value = '1';
document.querySelector('form[action*="profile"]').appendChild(hidden);
```

Inviando il form con il bottone "Salva", l'utente Daria Richardson (ruolo
writer) è stata promossa ad amministratore (`is_admin` passato da 0 a 1 nel
database), nonostante l'interfaccia non esponesse alcun controllo di ruolo.

![Attacco](attacco-mass-assignment.jpeg)


## Mitigazione
Ristretto `$fillable` in `app/Models/User.php` ai soli campi effettivamente
gestiti dal form:

```php
protected $fillable = [
    'name',
    'email',
    'password',
];
```

## Riprova
Ripetuto lo stesso attacco (campo nascosto `is_admin=1` via Console).

Risultato: il campo `is_admin` è stato ignorato da Eloquent (non più
mass-assignable), e l'utente è rimasto con il suo ruolo originale.

![Riprova](riprova.jpegjpeg)
