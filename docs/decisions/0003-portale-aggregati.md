# ADR 0003 · Divulgazione e aggregati della nazione

## Contesto

Il portale Laravel 13 usa controller e viste Blade senza sessione né database. Vite compila CSS e moduli JavaScript locali. La politica di sicurezza ammette risorse dello stesso sito. Il prototipo POLIS-W06 fornito per il progetto contiene esempi che non appartengono al catalogo scientifico della release v0.8.0.

## Decisione

La copertina e la mappa riusano le illustrazioni SVG di W06. I componenti si trovano in `resources/views/components/portal`. I controlli di illuminazione e movimento, le selezioni, le risposte e i punteggi vivono solo nella pagina. Senza JavaScript restano leggibili le schede, le soluzioni e le serie. La riduzione del movimento sospende anche l’alternanza della luce. Il cambio manuale della luce disattiva il ciclo automatico fino alla prossima visita.

I tre cicli annuali M120–M144 e il caso della mediana nulla sono esempi W06. Il file pubblico `credit-demo-w06.json` contiene la proiezione dei 48 confronti del prototipo sui campi usati dal filtro. Le differenze di bisogni e servizi sono flussi cumulabili, il debito è uno stock di fine periodo. La provenienza scientifica è documentata in [Demos](../../simulation/calibration.md) e nel [rapporto Experimentum](../../simulation/experimentum-report.md). L’archivio rimanda direttamente alle rotte di esportazione dei moduli, conservandone controlli e formati.

## Contratto di lettura v1

Solo la home e il bollettino leggono l’eventuale raccolta corrente tramite `App\Portal\AggregateReader`. La futura procedura di consegna depositerà un file locale in `storage/app/polis/aggregates-v1.json`, fuori da Git e dalla radice pubblica. Il portale non crea il file. Il percorso è fisso e non dipende dalla richiesta HTTP. Per evitare letture parziali, sostituire il file con una rinomina atomica sullo stesso volume.

La responsabilità della verifica scientifica e dell’autorizzazione alla pubblicazione resta al produttore. Limitare la scrittura al processo di consegna attendibile. Il portale controlla struttura, data, domini e coerenza contabile. Non autentica il produttore, non riceve microdati e non assegna uno stato sperimentale ai valori. Non è previsto un endpoint di invio.

Esempio sintetico di struttura, con data fittizia.

```json
{
  "version": 1,
  "status": "verified",
  "verified_at": "2026-04-15T10:00:00Z",
  "cycles": [
    {
      "month": 12,
      "balance_cent": -500,
      "cash_cent": 700,
      "debt_cent": 300,
      "population": 1000,
      "employed": 500,
      "unemployed": null,
      "forecast_gaps": 2,
      "review": "INCOMPLETE"
    }
  ]
}
```

- Dimensione massima di 256 KiB e da 1 a 600 cicli in ordine crescente, con campi esatti. Il mese di chiusura è un multiplo positivo di 12. I cicli sono consecutivi.
- Valori interi con massimo 14 cifre. Solo il saldo può avere segno negativo. Le somme sono in centesimi di UM. Dopo il primo ciclo, saldo = variazione della cassa meno variazione del debito.
- Solo i tre conteggi demografici ammettono `null`. I conteggi occupazionali disponibili non possono superare la popolazione nota. I dati mancanti appaiono come «n.d.» e come celle vuote nel CSV.
- `forecast_gaps` conta i valori previsionali mancanti. I codici ammessi per `review` sono elencati in `Bulletin::REVIEWS`. Solo FAVOURABLE, TRADEOFF, ADVERSE e INCONCLUSIVE indicano pareri convalidati.
- `verified_at` è la data UTC dichiarata dal produttore, con precisione al secondo. A ogni revisione serve una nuova data. Sono escluse date future e impossibili. Oltre 24 ore la raccolta è obsoleta. Rimane visibile la data di verifica e la pagina torna integralmente alla dimostrazione. In assenza del file o con dati non validi non viene attribuita alcuna data. Il servizio non conserva copie precedenti.
- Il CSV degli aggregati identifica l’edizione mediante la data UTC compatta. Un’edizione cambiata o scaduta restituisce HTTP 409. Il CSV degli esempi usa sempre `demo`. Evitare cache HTTP prolungate per la home e il bollettino.

## Verifiche e distribuzione

Le fixture dei test sono sintetiche. `PublicBulletinTest` controlla il contratto, la separazione e il comportamento HTTP. Playwright verifica anche l’assenza di richieste durante il quiz, i download, il movimento e l’accessibilità su tre profili Chromium.

Il workflow CI parte su push e pull request. La [release Experimentum](../../.github/workflows/experimentum-release.yml) è manuale e vincolata al tag v0.8.0 da main. Quel pacchetto non contiene queste modifiche. Un futuro aggiornamento richiede il nuovo lock Composer, le dipendenze di produzione aggiornate, gli asset pubblici, le viste e la build Vite. Seguire la [procedura cPanel](../deployment-cpanel.md). Conservare la raccolta eventuale fuori dai pacchetti e dai fascicoli con checksum.

Proposta redatta da Codex sulla base di POLIS-W06 e dei rapporti del repository. Revisione del promotore da registrare.
