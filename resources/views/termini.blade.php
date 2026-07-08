<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Termini e Condizioni</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5" style="max-width: 800px;">

    <h1 class="mb-4">Termini e Condizioni</h1>
    <p class="text-muted">Ultimo aggiornamento: {{ date('d/m/Y') }}</p>


    <h5>1. Accettazione dei termini</h5>
    <p>Utilizzando questo sito web, l'utente accetta di essere vincolato dai presenti Termini e Condizioni. Se non si accettano questi termini, si prega di non utilizzare il sito.</p>

    <h5>2. Uso del servizio</h5>
    <p>Il servizio è destinato esclusivamente a utenti maggiorenni. L'utente si impegna a utilizzare il sito in modo lecito, rispettando le leggi vigenti e i diritti di terzi.</p>

    <h5>3. Account utente</h5>
    <p>L'utente è responsabile della riservatezza delle proprie credenziali di accesso e di tutte le attività svolte tramite il proprio account. È vietato condividere le credenziali con terzi.</p>

    <h5>4. Privacy e dati personali</h5>
    <p>I dati personali degli utenti vengono trattati in conformità con il Regolamento Europeo sulla protezione dei dati (GDPR). Per maggiori informazioni, si rimanda alla nostra Informativa sulla Privacy.</p>

    <h5>5. Proprietà intellettuale</h5>
    <p>Tutti i contenuti presenti su questo sito (testi, immagini, loghi, grafica) sono di proprietà del gestore del sito e sono protetti dalle leggi sul diritto d'autore. È vietata la riproduzione senza autorizzazione.</p>

    <h5>6. Limitazione di responsabilità</h5>
    <p>Il gestore del sito non è responsabile per eventuali danni diretti o indiretti derivanti dall'uso o dall'impossibilità di utilizzo del servizio.</p>

    <h5>7. Modifiche ai termini</h5>
    <p>Ci riserviamo il diritto di modificare i presenti Termini e Condizioni in qualsiasi momento. Le modifiche saranno comunicate tramite aggiornamento della data in cima a questa pagina.</p>


    <a href="{{ url()->previous() }}" class="btn btn-secondary mt-3">← Torna indietro</a>

</div>

</body>
</html>