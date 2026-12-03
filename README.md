# Order Status Colors for OpenCart 3.x

**Version 1.1.0-rc1 · OPENCARTITALIA**  
[Website](https://www.opencartitalia.org)

Order Status Colors adds configurable status-cell background colors to the OpenCart administration order list and Latest Orders dashboard widget. It includes a color picker, HEX input, live preview, automatic black/white contrast, and Italian, English and Greek translations. It does not change order processing, payment methods, order statuses or storefront themes.

> Release candidate: target OpenCart 3.0.4.1. PHP 8.4 CLI tests passed; the actual OpenCart installation, MySQL, Twig rendering and browser integration still require staging verification. Other 3.x releases and customized admin panels are not certified.

## Funzionalità

- Colori di sfondo configurabili per ogni stato ordine, anche personalizzato, associati all'ID dello stato e non alla sua traduzione.
- Visualizzazione nella sola cella Stato in Vendite → Ordini e Dashboard → Ultimi ordini.
- Color picker HTML, campo HEX `#RRGGBB`, sincronizzazione bidirezionale e anteprima immediata.
- Testo bianco/nero scelto con la luminanza relativa e il rapporto di contrasto WCAG; il testo dello stato rimane visibile, quindi il colore non è l'unico indicatore.
- Bianco `#ffffff` o campo vuoto = stile originale, senza CSS inline; modulo disattivato = nessuna colorazione.
- Configurazione globale dell'amministrazione (store 0), salvata nelle impostazioni native OpenCart. Non esiste una palette separata per singolo negozio.
- Convalida lato server di stato modulo, ID degli stati, formato, completezza del POST e permessi; colori corrotti ignorati anche in lettura.
- Traduzioni amministrative `it-it`, `en-gb`, `el-gr`.
- Nessuna tabella aggiuntiva, nessuna migrazione SQL, nessun servizio esterno, nessun cron, nessuna modifica al catalog.

## Requisiti

- OpenCart 3.0.4.1 come riferimento dei punti OCMOD; versioni 3.x differenti da verificare prima dell'uso.
- PHP compatibile con l'installazione OpenCart. Obiettivo 8.2/8.3; controlli locali su PHP 8.4.24. Non sono stati collaudati runtime 8.2/8.3.
- Database e Twig forniti da OpenCart; browser moderno con JavaScript e jQuery del pannello admin.
- Permessi di amministrazione per installer, moduli e modifiche; cartelle di estensioni scrivibili dal server.
- Dashboard Recent Orders installata e abilitata per visualizzare gli ultimi ordini. Journal 3 non è un requisito; il modulo non modifica il tema frontend.

## Installazione

1. Eseguire backup di file e database e utilizzare inizialmente una copia di staging.
2. Scaricare il file `Order-Status-Colors-v1.1.0-rc1.ocmod.zip` (non lo ZIP completo del repository).
3. Admin → Estensioni → Installer → caricare il file `.ocmod.zip`.
4. Estensioni → Estensioni → Moduli → Order Status Colors / Colori Stato Ordini → Installa (pulsante +).
5. Estensioni → Modifiche → verificare che Order Status Colors sia abilitato → Aggiorna.
6. Aprire il modulo, impostare Abilitato, scegliere i colori e salvare.
7. Verificare Vendite → Ordini e Dashboard → Ultimi ordini. Se necessario, svuotare la cache Twig dalle impostazioni sviluppatore del pannello admin e aggiornare la pagina.

### Aggiornamento dalla 1.0.2

Non lasciare due pacchetti installer a gestire gli stessi file. Salvare screenshot/valori HEX e backup delle impostazioni prima di procedere: la disinstallazione del modulo da OpenCart rimuove le impostazioni del modulo. Disabilitare e salvare il vecchio modulo, disinstallarlo da Estensioni → Moduli, rimuovere il vecchio pacchetto da Installer, rimuovere eventuale vecchia modifica omonima e aggiornare OCMOD. Installare il nuovo pacchetto secondo la procedura sopra e reimpostare i colori annotati. Le chiavi sono invariate, quindi un aggiornamento amministrato a livello file/database può riutilizzare i dati esistenti, ma deve sostituire la modifica e gestire le registrazioni installer senza duplicati. Non effettuare sovrapposizioni non controllate.

## Configurazione e utilizzo

Esempio (i nomi dipendono dagli stati presenti nel negozio):

| Stato | HEX |
|---|---|
| Completato | `#198754` |
| In elaborazione | `#ffc107` |
| Spedito | `#0d6efd` |
| In attesa | `#fd7e14` |
| Annullato | `#dc3545` |
| Rimborsato | `#6f42c1` |

I colori sono esempi, non impostazioni automatiche. Aggiungere o rimuovere uno stato da OpenCart richiede eventualmente ricaricare il form prima di salvare. I colori sono condivisi tra le lingue per lo stesso ID. Non viene alterato l'ID né lo stato effettivo degli ordini.

## Architettura e dati

```
install.xml
upload/
  admin/controller/extension/module/order_status_colors.php
  admin/language/{en-gb,it-it,el-gr}/extension/module/order_status_colors.php
  admin/view/template/extension/module/order_status_colors.twig
  system/library/opencartitalia_order_status_colors.php
tests/
  test.php
  check_package.py
README.md
CHANGELOG.md
REPORT_CORREZIONI.md
TEST_RESULTS.txt
```

La libreria condivisa normalizza e valida i valori e costruisce esclusivamente CSS con colori HEX sicuri. Il controller salva tramite `model_setting_setting->editSetting`, con codice `module_order_status_colors`, store 0 e due chiavi: `module_order_status_colors_status` e `module_order_status_colors_colors`. Le sette operazioni OCMOD riguardano cinque file core: modello ordini, controller lista ordini, controller dashboard recent, Twig lista ordini e Twig dashboard recent. Viene aggiunto l'ID dello stato alla SELECT esistente, senza query per singolo ordine; viene poi passato lo stile validato alla vista.

## Disattivazione, disinstallazione e rollback

Per sospendere la colorazione senza perdere la palette, impostare Disabilitato e salvare. Per rimuoverlo definitivamente, annotare prima i colori; disinstallare il modulo, rimuovere il relativo pacchetto da Installer, verificare l'assenza della modifica omonima, aggiornare OCMOD e svuotare la cache. Il core OpenCart rimuove le impostazioni del modulo durante la disinstallazione, ma non gli ordini. Per rollback ripristinare il backup o reinstallare la versione precedente in staging; la 1.0.2 presenta le criticità indicate nel report.

## Test e troubleshooting

```sh
php tests/test.php
python3 tests/check_package.py
```

Il secondo comando richiede PHP e Node.js. Controlla la sintassi dei file, le operazioni XML su fixture rappresentative e JavaScript; non simula l'intero motore OCMOD o Twig. Le 7 ancore originali sono state confrontate con il codice upstream 3.0.4.1. Consultare `REPORT_CORREZIONI.md` e `TEST_RESULTS.txt` per limiti e test manuali. Se non appaiono i colori, verificare che il modulo sia abilitato, che lo stato abbia un colore diverso dal bianco e che `ocmod.log` non riporti `NOT FOUND - ABORTING!`. Non forzare le modifiche in caso di conflitto: esaminare le altre estensioni che alterano le stesse pagine.

## GitHub

Nome consigliato: `Order-Status-Colors-OC3`.

Topics: `opencart`, `opencart3`, `ocmod`, `php`, `twig`, `order-management`, `multilingual`.

Il pacchetto originale non contiene una licenza esplicita; non è stata inventata o attribuita una nuova licenza. Verificare i diritti di distribuzione prima di rendere pubblico il repository.
