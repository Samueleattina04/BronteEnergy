@extends('layouts.app')

@section('title', 'Privacy Policy - L.S.C. Srl Brontenergy')
@section('description', 'Informativa sulla privacy e sul trattamento dei dati personali di L.S.C. Srl - Gruppo Brontenergy.')

@section('content')
<section class="privacy-section section-padding" style="padding-top: 120px;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="privacy-content" data-aos="fade-up">
                    <h1 class="mb-4">Privacy Policy</h1>
                    <p class="text-muted mb-4">Ultimo aggiornamento: {{ date('d/m/Y') }}</p>

                    <div class="privacy-section-content">
                        <h2>1. Titolare del Trattamento</h2>
                        <p>
                            Il Titolare del trattamento dei dati personali è:<br>
                            <strong>L.S.C. Srl - Gruppo Brontenergy</strong><br>
                            Viale John Kennedy, Zona Artigianale<br>
                            95034 BRONTE (CT)<br>
                            P.IVA: 04554790875<br>
                            Email: lscsrl.elettroingros3@gmail.com<br>
                            Telefono: 095 693353
                        </p>

                        <h2>2. Tipologia di Dati Raccolti</h2>
                        <p>
                            I dati personali raccolti attraverso questo sito web includono:
                        </p>
                        <ul>
                            <li>Dati identificativi (nome, cognome)</li>
                            <li>Dati di contatto (email, telefono)</li>
                            <li>Dati di navigazione (indirizzo IP, tipo di browser, sistema operativo)</li>
                        </ul>

                        <h2>3. Finalità del Trattamento</h2>
                        <p>
                            I dati personali sono trattati per le seguenti finalità:
                        </p>
                        <ul>
                            <li>Rispondere alle richieste di informazioni inviate tramite il form di contatto</li>
                            <li>Fornire preventivi e assistenza tecnica</li>
                            <li>Adempiere agli obblighi di legge</li>
                            <li>Migliorare i nostri servizi e l'esperienza utente sul sito</li>
                        </ul>

                        <h2>4. Base Giuridica del Trattamento</h2>
                        <p>
                            Il trattamento dei dati personali si basa su:
                        </p>
                        <ul>
                            <li>Il consenso dell'interessato (Art. 6, par. 1, lett. a GDPR)</li>
                            <li>L'esecuzione di misure precontrattuali o contrattuali (Art. 6, par. 1, lett. b GDPR)</li>
                            <li>L'adempimento di obblighi legali (Art. 6, par. 1, lett. c GDPR)</li>
                        </ul>

                        <h2>5. Modalità di Trattamento</h2>
                        <p>
                            Il trattamento dei dati personali viene effettuato mediante strumenti informatici e/o telematici,
                            con logiche strettamente correlate alle finalità indicate e, comunque, in modo da garantire
                            la sicurezza e la riservatezza dei dati stessi.
                        </p>

                        <h2>6. Conservazione dei Dati</h2>
                        <p>
                            I dati personali saranno conservati per il tempo strettamente necessario a conseguire
                            gli scopi per cui sono stati raccolti e, in ogni caso, per il tempo previsto dalla
                            normativa vigente.
                        </p>

                        <h2>7. Diritti dell'Interessato</h2>
                        <p>
                            In qualità di interessato, hai diritto di:
                        </p>
                        <ul>
                            <li>Accedere ai tuoi dati personali</li>
                            <li>Richiedere la rettifica o la cancellazione dei dati</li>
                            <li>Richiedere la limitazione del trattamento</li>
                            <li>Opporti al trattamento</li>
                            <li>Richiedere la portabilità dei dati</li>
                            <li>Revocare il consenso in qualsiasi momento</li>
                            <li>Proporre reclamo all'Autorità Garante per la protezione dei dati personali</li>
                        </ul>

                        <h2>8. Cookie</h2>
                        <p>
                            Questo sito utilizza cookie tecnici necessari per il corretto funzionamento del sito.
                            Non vengono utilizzati cookie di profilazione o di terze parti per finalità di marketing.
                        </p>

                        <h2>9. Modifiche alla Privacy Policy</h2>
                        <p>
                            Il Titolare si riserva il diritto di modificare questa Privacy Policy in qualsiasi momento.
                            Le modifiche saranno pubblicate su questa pagina con indicazione della data di ultimo aggiornamento.
                        </p>

                        <h2>10. Contatti</h2>
                        <p>
                            Per qualsiasi domanda o richiesta relativa al trattamento dei dati personali,
                            puoi contattarci all'indirizzo email: <a href="mailto:lscsrl.elettroingros3@gmail.com">lscsrl.elettroingros3@gmail.com</a>
                        </p>
                    </div>

                    <div class="text-center mt-5">
                        <a href="{{ route('home') }}" class="btn btn-primary">
                            <i class="bi bi-arrow-left me-2"></i>Torna alla Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
