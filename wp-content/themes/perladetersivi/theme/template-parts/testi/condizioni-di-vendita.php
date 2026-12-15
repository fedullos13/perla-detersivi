<?php
/**
 * Testo di partenza: condizioni generali di vendita (consumatori, D.Lgs. 206/2005).
 *
 * Argomenti: dati dell'azienda da perladetersivi_azienda().
 *
 * @package perladetersivi
 */

$perladetersivi_a = $args;
?>
<p>Queste condizioni regolano la vendita dei prodotti Perla attraverso il sito <?php echo esc_html( $perladetersivi_a['sito'] ); ?>. Inviando un ordine dichiari di averle lette e accettate. Ti consigliamo di salvarle o stamparle prima di confermare l’ordine.</p>

<h2>1. Venditore</h2>
<p><?php echo esc_html( $perladetersivi_a['nome'] ); ?>, <?php echo esc_html( $perladetersivi_a['indirizzo'] ); ?>, P.IVA <?php echo esc_html( $perladetersivi_a['piva'] ); ?>.<br>
Email: <a href="<?php echo esc_url( 'mailto:' . $perladetersivi_a['email'] ); ?>"><?php echo esc_html( antispambot( $perladetersivi_a['email'] ) ); ?></a> · Telefono: <?php echo esc_html( $perladetersivi_a['telefono'] ); ?>.</p>

<h2>2. A chi si rivolge il negozio</h2>
<p>Il negozio online vende a consumatori maggiorenni, con consegna in Italia. Le aziende e i rivenditori possono chiedere condizioni dedicate tramite il modulo B2B in homepage.</p>

<h2>3. Prodotti</h2>
<p>Ogni prodotto ha una scheda con descrizione, formato, numero di lavaggi dove previsto e indicazioni d’uso. Le immagini rappresentano il prodotto il più fedelmente possibile, ma colori e confezioni possono variare leggermente, per esempio per un aggiornamento dell’etichetta. Prima dell’uso leggi sempre l’etichetta e le avvertenze sulla confezione.</p>

<h2>4. Prezzi</h2>
<p>I prezzi sono in euro e comprendono l’IVA. Le spese di spedizione e l’eventuale soglia oltre la quale la spedizione è gratuita sono indicate nel carrello e nel riepilogo, prima che tu confermi l’ordine. Il prezzo applicato è quello indicato nel momento in cui invii l’ordine.</p>

<h2>5. Come si conclude il contratto</h2>
<p>Scegli i prodotti, controlla il carrello, inserisci i dati di consegna e pagamento e conferma con il bottone “Effettua ordine”, che comporta l’obbligo di pagare. Il contratto è concluso quando ricevi l’email di conferma dell’ordine, che riporta il riepilogo di prodotti, prezzi e spese di spedizione, le informazioni sul recesso e il collegamento a queste condizioni.</p>
<p>Se un prodotto ordinato non fosse più disponibile ti avvisiamo subito per email e ti rimborsiamo l’importo pagato entro 14 giorni, con lo stesso mezzo di pagamento.</p>

<h2>6. Pagamento</h2>
<p>Puoi pagare con carta di credito o di debito, con i portafogli digitali proposti al pagamento (per esempio Apple Pay e Google Pay) e con PayPal. L’importo viene addebitato quando confermi l’ordine. I pagamenti sono gestiti da WooPayments (Stripe) e da PayPal con connessione protetta: i dati della carta non arrivano mai a noi.</p>

<h2>7. Spedizione e consegna</h2>
<p>Spediamo in tutta Italia con corriere. I tempi indicati al pagamento si contano dalla conferma dell’ordine e sono stimati; in ogni caso consegniamo entro 30 giorni. Quando l’ordine parte ricevi un’email con le informazioni per seguirlo.</p>
<p>Alla consegna controlla che il pacco sia integro. Se è danneggiato o manomesso accettalo “con riserva”, indicandolo al corriere, e scrivici entro 8 giorni con qualche foto: ti spediamo di nuovo i prodotti o ti rimborsiamo. Il rischio di perdita o danneggiamento dei prodotti passa a te solo quando li ricevi (art. 63 Codice del consumo).</p>

<h2>8. Diritto di recesso</h2>
<p>Puoi recedere dal contratto entro 14 giorni dalla consegna, senza dare spiegazioni, con il bottone “Recedi dal contratto qui” della pagina <a href="<?php echo esc_url( perladetersivi_url( '/recesso/' ) ); ?>">Recesso</a> o del tuo account, oppure con qualsiasi altra dichiarazione esplicita. Tempi, modalità, rimborso ed esclusioni sono spiegati nella pagina <a href="<?php echo esc_url( perladetersivi_url( '/recesso/' ) ); ?>">Recesso</a>, che fa parte di queste condizioni.</p>

<h2>9. Garanzia legale di conformità</h2>
<p>Tutti i prodotti sono coperti dalla garanzia legale di conformità prevista dagli artt. 128 e seguenti del Codice del consumo: rispondiamo dei difetti di conformità che si manifestano entro 2 anni dalla consegna. Se un prodotto non è conforme, per esempio è difettoso o diverso da quanto descritto, scrivici con il numero d’ordine e una foto: ti mandiamo un prodotto nuovo o, se non è possibile, ti rimborsiamo, senza spese per te.</p>

<h2>10. Assistenza e reclami</h2>
<p>Per domande sugli ordini e per eventuali reclami scrivi a <a href="<?php echo esc_url( 'mailto:' . $perladetersivi_a['email'] ); ?>"><?php echo esc_html( antispambot( $perladetersivi_a['email'] ) ); ?></a> o chiama il <?php echo esc_html( $perladetersivi_a['telefono'] ); ?>: rispondiamo entro 2 giorni lavorativi.</p>

<h2>11. Dati personali</h2>
<p>I dati che ci dai con l’ordine sono trattati come descritto nell’<a href="<?php echo esc_url( perladetersivi_url( '/informativa-privacy/' ) ); ?>">Informativa privacy</a>.</p>

<h2>12. Legge applicabile e controversie</h2>
<p>Il contratto è regolato dalla legge italiana. Restano salve le tutele più favorevoli che ti riconosce la legge del Paese in cui risiedi. Per le controversie è competente il giudice del luogo in cui risiedi o hai il domicilio.</p>
<p>Puoi anche rivolgerti a un organismo di risoluzione alternativa delle controversie (ADR) iscritto negli elenchi previsti dall’art. 141-<em>decies</em> del Codice del consumo, per esempio le camere di conciliazione delle Camere di commercio.</p>

<h2>13. Modifiche</h2>
<p>Possiamo aggiornare queste condizioni. All’ordine si applica la versione pubblicata nel momento in cui lo invii.</p>
