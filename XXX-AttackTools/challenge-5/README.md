## Challenge 5 — Stored Cross-Site Scripting (XSS)

### Descrizione della vulnerabilità
La pagina di creazione/salvataggio degli articoli (`POST /articles/store` su `http://cyber.blog:8000`) accetta e salva il contenuto del campo `body` senza un'adeguata sanificazione/validazione HTML lato server, e successivamente lo renderizza nel browser all'apertura dell'articolo (`GET /articles/show/malarazza`) senza un'adeguata codifica/sanificazione dell'output. Questo consente a un utente autenticato di memorizzare codice JavaScript malevolo (Stored XSS) che viene eseguito nel contesto della sessione di chiunque visualizzi l'articolo.

### Procedura svolta
1. Attivazione dell'intercettazione in **Burp Suite** (`Proxy -> Intercept -> Intercept is on`) e invio del form di creazione articolo dal browser.
2. Individuazione della richiesta `POST /articles/store` nel pannello *Intercept* e inserimento del payload `<script>alert('hacked')</script>` all'interno della parte `multipart/form-data` relativa a `name="body"`.
3. Inoltro della richiesta tramite **Forward** e disattivazione dell'intercettazione (`Intercept is off`).
4. Apertura dell'articolo salvato (`malarazza`) dalla dashboard/elenco e verifica dell'esecuzione dello script tramite la comparsa dell'alert `hacked`.

### Evidenze (Screenshot)
- Richiesta `POST /articles/store` modificata in Burp Suite con `<script>alert('hacked')</script>` in `body`:
  `![Payload XSS in Burp Suite](primo.jpeg)`
- Esecuzione del payload con popup `hacked` sulla pagina dell'articolo:
  `![Stored XSS Alert hacked](secondo.jpeg)`
Pagina dell'articolo caricata (`cyber.blog:8000/articles/show/malarazza`):
  `![Pagina articolo con payload salvato](terzo.jpeg)`

### Mitigazione consigliata
- **Output encoding / escaping:** assicurarsi che i dati testuali o HTML non attendibili vengano escapati o sanificati prima del rendering nella vista (ad esempio tramite escaping standard di Blade o tramite una libreria di HTML sanitization configurata con una *allowlist* rigorosa di tag e attributi sicuri, bloccando `<script>` e gestori di eventi come `onerror` o `onload`).
- **Validazione e controllo lato server:** non fidarsi mai dei dati inviati dal client/form o modificati tramite proxy; validare sempre l'input lato server.
- **Content Security Policy (CSP):** impostare un header `Content-Security-Policy` restrittivo per limitare l'esecuzione di script inline non autorizzati e ridurre l'impatto di eventuali XSS.
