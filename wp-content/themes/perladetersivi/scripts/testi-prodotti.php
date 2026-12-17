<?php
/**
 * Testi dei prodotti dal sito attuale (perladetersivi.it) — una tantum, poi da cancellare.
 *
 * Va caricato nella root di WordPress e aperto da admin: mostra l'anteprima, poi "Applica".
 * Fare prima un backup. Va lanciato dopo aggiorna-catalogo.php.
 *
 * Per ogni prodotto: descrizione (sezione blu della scheda), "Come si usa" (prod_uso) e
 * dosi consigliate (prod_dosaggio, detersivi lavatrice). I campi già compilati non vengono
 * toccati, salvo la casella "Sovrascrivi". Si può rilanciare.
 * Le schede composizione (PDF) sono nel tema: le collega il codice articolo.
 *
 * @package perladetersivi
 */

require __DIR__ . '/wp-load.php';

if ( ! is_user_logged_in() ) {
	auth_redirect();
}
if ( ! current_user_can( 'manage_options' ) ) {
	wp_die( 'Serve un utente amministratore.' );
}
if ( ! class_exists( 'WooCommerce' ) ) {
	wp_die( 'Serve WooCommerce attivo.' );
}

/**
 * Testi per slug del prodotto nuovo; vecchio = slug sul sito attuale.
 */
function perla_testi() {
	return array(
		'additivo-igienizzante-per-il-bucato' => array(
			'vecchio' => 'additivo-igienizzante-per-il-bucato',
			'descrizione' => '<p>L’Additivo Igienizzante Perla è l’alleato ideale per un bucato più sicuro e pulito ogni giorno. Grazie alla sua formula attiva già a 30°, aiuta a rimuovere germi, batteri e cattivi odori, garantendo un’igiene profonda senza rovinare colori e tessuti.</p>
<p>Perfetto da aggiungere al tuo detersivo abituale per un risultato ancora più efficace, lascia i capi freschi, puliti e protetti.</p>
<p>Perché sceglierlo per il tuo bucato:</p>
<ul><li>✅ Rimuove germi e batteri</li><li>✅ Elimina macchie e cattivi odori</li><li>✅ Igiene profonda già a 30°</li><li>✅ Rispetta colori e tessuti</li><li>✅ 100% Made in Italy</li></ul>',
			'uso' => 'Suddividi sempre per colore la biancheria da lavare. Per le macchie difficili si consiglia di pretrattare.',
			'dosaggio' => '',
		),
		'lavatrice-igienizzante-fior-di-loto' => array(
			'vecchio' => 'detersivo-lavatrice-fior-di-loto',
			'descrizione' => '<p>La nuova profumazione Fior di Loto non è solo un detergente: è una coccola profumata che avvolge i tuoi capi, rendendoli morbidi, puliti e irresistibilmente profumati.</p>
<p>Perché sceglierlo per il tuo bucato:</p>
<ul><li>✅ Igiene profonda anche a basse temperature</li><li>✅ Fragranza avvolgente e duratura</li><li>✅ Attivo a freddo per il massimo risparmio energetico</li><li>✅ Fino a 37 lavaggi garantiti</li><li>✅ 100% Made in Italy</li></ul>',
			'uso' => 'Suddividi sempre per colore la biancheria da lavare. Per le macchie difficili si consiglia di pretrattare.',
			'dosaggio' => '',
		),
		'lavatrice-cicli-brevi' => array(
			'vecchio' => 'detersivo-lavatrice-cicli-brevi',
			'descrizione' => '<p>Con Lady Perla avrai sempre un bucato pulito e fresco in pochissimo tempo, senza rinunciare alla qualita! Quando il tempo stringe ma non vuoi rinunciare a un bucato fresco, pulito e profumato, c’è Lady Perla Cicli Brevi!</p>
<p>Perfetto per lavaggi rapidi (anche di soli 15 minuti!). Tecnologia Odor-Stop contro i cattivi odori. Attivo già a basse temperature. Profumo che resta a lungo. Fino a 42 lavaggi garantiti.</p>
<p>Lavare a freddo è un gesto di rispetto nei confronti dell’ambiente, oltre che un metodo per preservare meglio i tessuti.</p>',
			'uso' => 'Suddividi sempre per colore la biancheria da lavare. Per le macchie difficili si consiglia di pretrattare.',
			'dosaggio' => '',
		),
		'lavatrice-incanto-stellato' => array(
			'vecchio' => 'detersivo-incanto-stellato',
			'descrizione' => '<p>La nuova profumazione Incanto Stellato avvolge i tuoi capi nella magia delle feste grazie alle note di anice stellato e sanbuco.</p>
<p>Una Limited Edition per respirare il Natale rendendoli morbidi, puliti e irresistibilmente profumati.</p>',
			'uso' => 'Suddividi sempre per colore la biancheria da lavare. Per le macchie difficili si consiglia di pretrattare.',
			'dosaggio' => 'Dosi consigliate (1 tappo = 90 ml).
Carico 4-5 kg, acqua dolce o media: 56 ml con sporco normale, 85 ml con molto sporco. Acqua dura: 85 ml con sporco normale, 115 ml con molto sporco.
Carico 6-8 kg, acqua dolce o media: 85 ml con sporco normale, 115 ml con molto sporco. Acqua dura: 115 ml con sporco normale, 170 ml con molto sporco.',
		),
		'lady-perla-ammorbidente-blu-oceano' => array(
			'vecchio' => 'ammorbidente-concentrato-blu-oceano',
			'descrizione' => '<p>Il nuovo Lady Perla, Ammorbidente Concentrato Blu Oceano, grazie alla sua tecnologia con Microencaps, lascia un profumo intenso a lunga durata.</p>
<p>La sua formula avanzata, elimina la carica elettrostatica dalle ﬁbre, prevenendo l’aderenza dei tessuti e facilitando notevolmente la stiratura.</p>
<p>Scopri il segreto per un bucato che non è solo pulito, ma anche straordinariamente profumato e irresistibilmente morbido.</p>
<p>Per ulteriori informazioni, vedere l’etichetta del prodotto.</p>',
			'uso' => '',
			'dosaggio' => '',
		),
		'lady-perla-ammorbidente-fresco-polare' => array(
			'vecchio' => 'ammorbidente-concentrato-fresco-polare',
			'descrizione' => '<p>Il nuovo Lady Perla, Ammorbidente Concentrato Fresco Polare, grazie alla sua tecnologia con Microencaps, lascia un profumo intenso a lunga durata.</p>
<p>La sua formula avanzata, elimina la carica elettrostatica dalle ﬁbre, prevenendo l’aderenza dei tessuti e facilitando notevolmente la stiratura.</p>
<p>Scopri il segreto per un bucato che non è solo pulito, ma anche straordinariamente profumato e irresistibilmente morbido.</p>
<p>Per ulteriori informazioni, vedere l’etichetta del prodotto.</p>',
			'uso' => '',
			'dosaggio' => '',
		),
		'lady-perla-ammorbidente-polvere-di-stelle' => array(
			'vecchio' => 'ammorbidente-concentrato-polvere-di-stelle',
			'descrizione' => '<p>Il nuovo Lady Perla, Ammorbidente Concentrato Polvere di Stelle, grazie alla sua tecnologia con Microencaps, lascia un profumo intenso a lunga durata.</p>
<p>La sua formula avanzata, elimina la carica elettrostatica dalle ﬁbre, prevenendo l’aderenza dei tessuti e facilitando notevolmente la stiratura.</p>
<p>Scopri il segreto per un bucato che non è solo pulito, ma anche straordinariamente profumato e irresistibilmente morbido.</p>
<p>Per ulteriori informazioni, vedere l’etichetta del prodotto.</p>',
			'uso' => '',
			'dosaggio' => '',
		),
		'lavatrice-sapone-gel' => array(
			'vecchio' => 'detersivo-lavatrice-sapone-gel',
			'descrizione' => '<p>PERLA Natura LAVATRICE SAPONE GEL con ingredienti di origine vegetale penetra in profondità nelle fibre, rimuove lo sporco e dona ai capi un pulito fresco e profumato. La sua formula speciale, concentrata in gel con olio ammorbidente, garantisce un superpotere pulente e sgrassante per il bucato di tutta la famiglia.</p>
<p>Efficace anche a freddo e in cicli brevi. Lavare a freddo è un gesto di rispetto nei confronti dell’ambiente, oltre che un metodo per preservare meglio i tessuti.</p>
<p>Innovazione e tradizione. I suoi ingredienti di origine vegetale e l’olio ammorbidente per un bucato a mano e in lavatrice soffice, pulito e profumato.</p>',
			'uso' => 'Suddividi sempre per colore la biancheria da lavare. Per le macchie difficili si consiglia di pretrattare.',
			'dosaggio' => 'Dosi consigliate (1 tappo = 90 ml).
Carico 4-5 kg, acqua dolce o media: 56 ml con sporco normale, 85 ml con molto sporco. Acqua dura: 85 ml con sporco normale, 115 ml con molto sporco.
Carico 6-8 kg, acqua dolce o media: 85 ml con sporco normale, 115 ml con molto sporco. Acqua dura: 115 ml con sporco normale, 170 ml con molto sporco.',
		),
		'lavatrice-igienizzante-classico' => array(
			'vecchio' => 'detersivo-lavatrice-classico',
			'descrizione' => '<p>Il detersivo Perla lavatrice igienizzante Classico con ammorbidente, con NUOVA FORMULA DERMATOLOGICAMENTE TESTATA, è il detersivo adatto per il bucato di tutta la famiglia. Grazie al suo intramontabile profumo dalle note fresche e fiorite dona ai capi freschezza che dura a lungo. Attivo a basse temperature, grazie alla sua azione sciogli macchia entra in profondità nelle fibre, rimuovendo lo sporco e rendendo i capi puliti e igienizzati.</p>',
			'uso' => 'Suddividi sempre per colore la biancheria da lavare. Per le macchie difficili si consiglia di pretrattare.',
			'dosaggio' => 'Dosi consigliate (1 tappo = 90 ml).
Carico 4-5 kg, acqua dolce o media: 56 ml con sporco normale, 85 ml con molto sporco. Acqua dura: 85 ml con sporco normale, 115 ml con molto sporco.
Carico 6-8 kg, acqua dolce o media: 85 ml con sporco normale, 115 ml con molto sporco. Acqua dura: 115 ml con sporco normale, 170 ml con molto sporco.',
		),
		'ammoniaca-detergente' => array(
			'vecchio' => 'ammoniaca-detergente',
			'descrizione' => '<p>Perla Ammoniaca detergente è ottima per la pulizia di tutta la casa, dai pavimenti alle ceramiche, sgrassa, deterge, igienizza e non lascia aloni. La sua formulazione super profumata lascia un gradevole odore di talco!</p>',
			'uso' => '',
			'dosaggio' => '',
		),
		'sgrassatore-marsiglia-spray' => array(
			'vecchio' => 'sgrassatore-marsiglia',
			'descrizione' => '<p>Lo SGRASSATORE marsiglia detergente igienizzante, sgrassa a fondo e rimuove anche lo sporco più ostinato. È l’ideale per la pulizia della cucina, della cappa, delle piastrelle e di tutte le superfici dure particolarmente unte o sporche.</p>
<p>Nel formato da 750 ml, con trigger spray che funziona in modo pratico, comodo e veloce anche sottosopra fino all’ultima goccia.</p>
<p>Per ulteriori informazioni, vedere l’etichetta del prodotto.</p>
<p>Prodotto idoneo all’impiego nei piani H.A.C.C.P. – Fare sempre riferimento al proprio piano di autocontrollo.</p>',
			'uso' => '',
			'dosaggio' => '',
		),
		'candeggina-delicata-freschezza-alpina' => array(
			'vecchio' => 'candeggina-delicata-freschezza-alpina',
			'descrizione' => '<p>La candeggina studiata per rimuovere le macchie sui capi colorati e delicati, grazie all’azione dell’ossigeno attivo, smacchia, igienizza e dona un profumo fresco di montagna.</p>
<p>Infatti, aggiunta ad ogni lavaggio, rimuove germi e batteri dai tessuti, scioglie le macchie e rende i capi puliti e dai colori brillanti.</p>
<p>Può essere utilizzata come pretrattante, aggiunta direttamente in lavatrice o nel lavaggio a mano. Diluita in acqua è ottima per la pulizia delle superfici di bagno, cucina e piastrelle.</p>
<p>Per ulteriori informazioni, vedere l’etichetta del prodotto.</p>',
			'uso' => '',
			'dosaggio' => '',
		),
		'detergente-multiuso-spray' => array(
			'vecchio' => 'detergente-alcolico-multiuso-igienizzante',
			'descrizione' => '<p>Il DETERGENTE ALCOLICO Multiuso igienizzante con la sua base alcolica aiuta a rimuovere germi e batteri da tutte le superfici lavabili della casa. È l’ideale per la pulizia e l’igiene di piastrelle, mobili laccati, piani cottura e frigoriferi. Asciuga rapidamente, deterge e igienizza a fondo senza lasciare aloni.</p>
<p>Nel formato da 750 ml, con trigger spray che funziona in modo pratico, comodo e veloce anche sottosopra fino all’ultima goccia.</p>
<p>Per ulteriori informazioni, vedere l’etichetta del prodotto.</p>
<p>Prodotto idoneo all’impiego nei piani H.A.C.C.P. – Fare sempre riferimento al proprio piano di autocontrollo.</p>',
			'uso' => '',
			'dosaggio' => '',
		),
		'lavatrice-igienizzante-cenere-attiva' => array(
			'vecchio' => 'detersivo-lavatrice-cenere-attiva',
			'descrizione' => '<p>Il detersivo Perla lavatrice igienizzante Cenere Attiva, con NUOVA FORMULA DERMATOLOGICAMENTE TESTATA, è il detersivo adatto per il bucato di tutta la famiglia. Grazie al suo intramontabile profumo frizzante e persistente sprigiona piacevoli ricordi del bucato delle nonne. Attivo a basse temperature, grazie alla sua azione sciogli macchia entra in profondità nelle fibre, rimuovendo lo sporco e rendendo i capi puliti e igienizzati.</p>',
			'uso' => 'Suddividi sempre per colore la biancheria da lavare. Per le macchie difficili si consiglia di pretrattare.',
			'dosaggio' => 'Dosi consigliate (1 tappo = 90 ml).
Carico 4-5 kg, acqua dolce o media: 56 ml con sporco normale, 85 ml con molto sporco. Acqua dura: 85 ml con sporco normale, 115 ml con molto sporco.
Carico 6-8 kg, acqua dolce o media: 85 ml con sporco normale, 115 ml con molto sporco. Acqua dura: 115 ml con sporco normale, 170 ml con molto sporco.',
		),
		'lavatrice-igienizzante-deofresh' => array(
			'vecchio' => 'detersivo-lavatrice-deofresh',
			'descrizione' => '<p>Il detersivo Perla lavatrice igienizzante Deofresh, con NUOVA FORMULA DERMATOLOGICAMENTE TESTATA, è il detersivo adatto per il bucato di tutta la famiglia.</p>
<p>Con TECNOLOGIA MOLECOLA ELIMINA ODORI, attivo a basse temperature, agisce in profondità nelle fibre, aiuta ad eliminare i cattivi odori lasciando i capi puliti e profumati. Una formula all’avanguardia che dona al bucato un profumo che resta per settimane.</p>
<p>Grazie al suo profumo con essenza di aloe vera dalle note fresche e purificanti, dona ai capi freschezza che dura a lungo.</p>',
			'uso' => 'Suddividi sempre per colore la biancheria da lavare. Per le macchie difficili si consiglia di pretrattare.',
			'dosaggio' => 'Dosi consigliate (1 tappo = 90 ml).
Carico 4-5 kg, acqua dolce o media: 56 ml con sporco normale, 85 ml con molto sporco. Acqua dura: 85 ml con sporco normale, 115 ml con molto sporco.
Carico 6-8 kg, acqua dolce o media: 85 ml con sporco normale, 115 ml con molto sporco. Acqua dura: 115 ml con sporco normale, 170 ml con molto sporco.',
		),
		'lavatrice-form-igienizzante' => array(
			'vecchio' => 'detersivo-lavatrice-form-igienizzante',
			'descrizione' => '<p>Perla lavatrice FORM igienizzante, con NUOVA FORMULA DERMATOLOGICAMENTE TESTATA, è il detersivo adatto per il bucato di tutta la famiglia. Il detersivo lavatrice igienizzante Form, aiuta a rimuovere germi e batteri. Arricchito con oli essenziali di tea tree, dona pulito e freschezza a tutto il bucato, lasciando sui tessuti un profumo fresco e frizzante.</p>
<p>Attivo a basse temperature, grazie alla sua azione sciogli macchia entra in profondità nelle fibre, rimuovendo germi e batteri e rendendo i capi puliti e igienizzati.</p>',
			'uso' => 'Suddividi sempre per colore la biancheria da lavare. Per le macchie difficili si consiglia di pretrattare.',
			'dosaggio' => 'Dosi consigliate (1 tappo = 90 ml).
Carico 4-5 kg, acqua dolce o media: 56 ml con sporco normale, 85 ml con molto sporco. Acqua dura: 85 ml con sporco normale, 115 ml con molto sporco.
Carico 6-8 kg, acqua dolce o media: 85 ml con sporco normale, 115 ml con molto sporco. Acqua dura: 115 ml con sporco normale, 170 ml con molto sporco.',
		),
		'lavatrice-igienizzante-lavanda' => array(
			'vecchio' => 'detersivo-lavatrice-lavanda',
			'descrizione' => '<p>Il detersivo lavatrice igienizzante Lavanda, con NUOVA FORMULA DERMATOLOGICAMENTE TESTATA, è il detersivo adatto per il bucato di tutta la famiglia. Grazie al suo piacevole e rilassante profumo che ricorda i campi immensi della lavanda di Provenza, avvolge i capi in tutta la sua essenza. Attivo a basse temperature, grazie alla sua azione sciogli macchia entra in profondità nelle fibre, rimuovendo lo sporco e rendendo i capi puliti e igienizzati.</p>',
			'uso' => 'Suddividi sempre per colore la biancheria da lavare. Per le macchie difficili si consiglia di pretrattare.',
			'dosaggio' => 'Dosi consigliate (1 tappo = 90 ml).
Carico 4-5 kg, acqua dolce o media: 56 ml con sporco normale, 85 ml con molto sporco. Acqua dura: 85 ml con sporco normale, 115 ml con molto sporco.
Carico 6-8 kg, acqua dolce o media: 85 ml con sporco normale, 115 ml con molto sporco. Acqua dura: 115 ml con sporco normale, 170 ml con molto sporco.',
		),
		'lavatrice-igienizzante-marsiglia' => array(
			'vecchio' => 'detersivo-lavatrice-marsiglia',
			'descrizione' => '<p>Il detersivo lavatrice igienizzante Marsiglia, con NUOVA FORMULA DERMATOLOGICAMENTE TESTATA, è il detersivo adatto per il bucato di tutta la famiglia. Con il suo profumo tradizionale per eccezione, dona al bucato il classico e inimitabile profumo di pulito. Attivo a basse temperature, grazie alla sua azione sciogli macchia entra in profondità nelle fibre, rimuovendo lo sporco e rendendo i capi puliti e igienizzati.</p>',
			'uso' => 'Suddividi sempre per colore la biancheria da lavare. Per le macchie difficili si consiglia di pretrattare.',
			'dosaggio' => 'Dosi consigliate (1 tappo = 90 ml).
Carico 4-5 kg, acqua dolce o media: 56 ml con sporco normale, 85 ml con molto sporco. Acqua dura: 85 ml con sporco normale, 115 ml con molto sporco.
Carico 6-8 kg, acqua dolce o media: 85 ml con sporco normale, 115 ml con molto sporco. Acqua dura: 115 ml con sporco normale, 170 ml con molto sporco.',
		),
		'ammorbidente-magico-fior-di-loto' => array(
			'vecchio' => 'magico-fior-di-loto',
			'descrizione' => '<p>Una coccola di morbidezza e dolcezza per il tuo bucato! Magico Fior di Loto avvolge i capi con una profumazione irresistibile, regalando una piacevole sensazione di pulito e freschezza.</p>',
			'uso' => '',
			'dosaggio' => '',
		),
		'ammorbidente-bosco-incantato' => array(
			'vecchio' => 'bosco-incantato',
			'descrizione' => '<p>Una coccola di morbidezza e dolcezza per il tuo bucato! Bosco Incantato avvolge i capi con una profumazione irresistibile, regalando una piacevole sensazione di pulito e freschezza.</p>',
			'uso' => '',
			'dosaggio' => '',
		),
		'ammorbidente-bianco-latte' => array(
			'vecchio' => 'bianco-latte',
			'descrizione' => '<p>Una coccola di morbidezza e dolcezza per il tuo bucato! Bianco Latte avvolge i capi con una profumazione irresistibile, regalando una piacevole sensazione di pulito e freschezza.</p>',
			'uso' => '',
			'dosaggio' => '',
		),
		'ammorbidente-incanto-stellato' => array(
			'vecchio' => 'ammorbidente-incanto-stellato',
			'descrizione' => '<p>Lasciati avvolgere dalla magia del Natale con Incanto Stellato, l’ammorbidente Limited Edition che regala ai tuoi capi una straordinaria morbidezza e una profumazione avvolgente e raffinata. Una fragranza speciale che veste il bucato di eleganza, trasformando ogni lavaggio in un momento di magia natalizia.</p>',
			'uso' => '',
			'dosaggio' => '',
		),
		'lavatrice-igienizzante-multicolor' => array(
			'vecchio' => 'detersivo-lavatrice-multicolor',
			'descrizione' => '<p>Il detersivo lavatrice igienizzante Multicolor, con NUOVA FORMULA DERMATOLOGICAMENTE TESTATA, e che RISPETTA I COLORI è il detersivo adatto per il bucato di tutta la famiglia. Grazie al suo frizzante profumo dalle note fiorite ed agrumate, dona al bucato una freschezza che dura a lungo. Ideale per i capi colorati. Attivo a basse temperature, grazie alla sua azione sciogli macchia entra in profondità nelle fibre, rimuovendo lo sporco e rendendo i capi puliti e igienizzati.</p>',
			'uso' => 'Suddividi sempre per colore la biancheria da lavare. Per le macchie difficili si consiglia di pretrattare.',
			'dosaggio' => 'Dosi consigliate (1 tappo = 90 ml).
Carico 4-5 kg, acqua dolce o media: 56 ml con sporco normale, 85 ml con molto sporco. Acqua dura: 85 ml con sporco normale, 115 ml con molto sporco.
Carico 6-8 kg, acqua dolce o media: 85 ml con sporco normale, 115 ml con molto sporco. Acqua dura: 115 ml con sporco normale, 170 ml con molto sporco.',
		),
		'lavatrice-igienizzante-muschio-bianco-e-more' => array(
			'vecchio' => 'detersivo-lavatrice-muschio-bianco-e-more',
			'descrizione' => '<p>Il detersivo lavatrice igienizzante Muschio bianco e More, con NUOVA FORMULA DERMATOLOGICAMENTE TESTATA, è il detersivo adatto per il bucato di tutta la famiglia.</p>
<p>Con TECNOLOGIA MOLECOLA ELIMINA ODORI, attivo a basse temperature, agisce in profondità nelle fibre, aiuta ad eliminare i cattivi odori lasciando i capi puliti e profumati. Una formula all’avanguardia che dona al bucato un profumo che resta per settimane.</p>
<p>Con il suo profumo dolce, fruttato e morbido, abbraccia ogni trama dei tessuti, avvolgendoli intensamente.</p>',
			'uso' => 'Suddividi sempre per colore la biancheria da lavare. Per le macchie difficili si consiglia di pretrattare.',
			'dosaggio' => 'Dosi consigliate (1 tappo = 90 ml).
Carico 4-5 kg, acqua dolce o media: 56 ml con sporco normale, 85 ml con molto sporco. Acqua dura: 85 ml con sporco normale, 115 ml con molto sporco.
Carico 6-8 kg, acqua dolce o media: 85 ml con sporco normale, 115 ml con molto sporco. Acqua dura: 115 ml con sporco normale, 170 ml con molto sporco.',
		),
		'lavatrice-igienizzante-nero-vivo' => array(
			'vecchio' => 'detersivo-lavatrice-nero-vivo',
			'descrizione' => '<p>Il detersivo lavatrice igienizzante Nero Vivo, con NUOVA FORMULA DERMATOLOGICAMENTE TESTATA, e che RISPETTA I COLORI è il detersivo adatto per il bucato di tutta la famiglia. Con il suo profumo energico e brioso, dona ai capi freschezza che dura a lungo. Ideale per i capi neri e scuri. Attivo a basse temperature, grazie alla sua azione sciogli macchia entra in profondità nelle fibre, rimuovendo lo sporco e rendendo i capi puliti e igienizzati.</p>',
			'uso' => 'Suddividi sempre per colore la biancheria da lavare. Per le macchie difficili si consiglia di pretrattare.',
			'dosaggio' => 'Dosi consigliate (1 tappo = 90 ml).
Carico 4-5 kg, acqua dolce o media: 56 ml con sporco normale, 85 ml con molto sporco. Acqua dura: 85 ml con sporco normale, 115 ml con molto sporco.
Carico 6-8 kg, acqua dolce o media: 85 ml con sporco normale, 115 ml con molto sporco. Acqua dura: 115 ml con sporco normale, 170 ml con molto sporco.',
		),
		'lavatrice-igienizzante-tropical' => array(
			'vecchio' => 'detersivo-lavatrice-tropical',
			'descrizione' => '<p>Il detersivo lavatrice igienizzante Tropical, con NUOVA FORMULA DERMATOLOGICAMENTE TESTATA, è il detersivo adatto per il bucato di tutta la famiglia.</p>
<p>Con TECNOLOGIA MOLECOLA ELIMINA ODORI, attivo a basse temperature, agisce in profondità nelle fibre, aiuta ad eliminare i cattivi odori lasciando i capi puliti e profumati. Una formula all’avanguardia che dona al bucato un profumo che resta per settimane.</p>
<p>Con il suo esotico profumo dalle note fruttate e floreali, dona la sensazione di essere trasportati in una spiaggia esotica.</p>',
			'uso' => 'Suddividi sempre per colore la biancheria da lavare. Per le macchie difficili si consiglia di pretrattare.',
			'dosaggio' => 'Dosi consigliate (1 tappo = 90 ml).
Carico 4-5 kg, acqua dolce o media: 56 ml con sporco normale, 85 ml con molto sporco. Acqua dura: 85 ml con sporco normale, 115 ml con molto sporco.
Carico 6-8 kg, acqua dolce o media: 85 ml con sporco normale, 115 ml con molto sporco. Acqua dura: 115 ml con sporco normale, 170 ml con molto sporco.',
		),
		'disgorgante-liquido' => array(
			'vecchio' => 'disgorgante-liquido-alcalino',
			'descrizione' => '<p>Il Disgorgante liquido alcalino è l’ideale per liberare le tubature otturate dagli ingorghi più ostinati: sia dai depositi organici e inerti (residui di grasso, saponi ), che da incrostazioni di calcare, capelli, carta etc. La sua formulazione professionale ha azione immediata disotturante ed elimina i residui di calcare.</p>
<p>Dissolve gli ingorghi velocemente senza danneggiare le tubature.</p>',
			'uso' => '',
			'dosaggio' => '',
		),
		'gel-igienizzante-con-candeggina' => array(
			'vecchio' => 'gel-igienizzante-con-candeggina',
			'descrizione' => '<p>Il Candeggina Gel igienizzante rimuove germi, batteri e igienizza a fondo le superfici del bagno, grazie all’azione dell’ipoclorito.</p>
<p>Il suo gradevole profumo lascia al bagno una sensazione di freschezza!</p>',
			'uso' => '',
			'dosaggio' => '',
		),
		'candeggina-gel-spray' => array(
			'vecchio' => 'candeggina-gel-spray',
			'descrizione' => '<p>PERLA CANDEGGINA GEL SPRAY è un prodotto per detergere e sanificare. Ideale per le pulizie domestiche ed ambienti in genere. Questo prodotto è indicato per la pulizia di superfici lavabili del bagno, non è abrasivo e rimuove lo sporco. Sgrassa, Igienizza* e rimuove la muffa grazie all’azione del cloro.</p>
<p>Nel formato da 750 ml, con trigger spray che funziona in modo pratico, comodo e veloce anche sottosopra fino all’ultima goccia.</p>
<p>Per ulteriori informazioni, vedere l’etichetta del prodotto.</p>
<p>Prodotto idoneo all’impiego nei piani H.A.C.C.P. – Fare sempre riferimento al proprio piano di autocontrollo.</p>
<p>*agisce per azione meccanica.</p>',
			'uso' => '',
			'dosaggio' => '',
		),
		'sapone-multiuso-spray' => array(
			'vecchio' => 'sapone-multiuso-spray',
			'descrizione' => '<p>PERLA Natura SAPONE MULTIUSO è una nuova formula con ingredienti di origine vegetale che penetrano e sciolgono lo sporco in maniera naturale. La sua speciale formulazione sgrassa, smacchia e pretratta.</p>
<p>Nel formato da 750 ml, con trigger spray che funziona in modo pratico, comodo e veloce anche sottosopra fino all’ultima goccia.</p>
<p>Efficace come pretrattante di lavaggio per smacchiare lo sporco grasso da colletti e polsini di camicie e tessili da cucina.</p>
<p>In cucina è perfetto per rimuovere il grasso dai fornelli e su tutte le superfici. Ottimo per pulire il bagno e gli ambienti di tutta la casa.</p>
<p>Per ulteriori informazioni, vedere l’etichetta del prodotto.</p>
<p>Prodotto idoneo all’impiego nei piani H.A.C.C.P. – Fare sempre riferimento al proprio piano di autocontrollo.</p>',
			'uso' => '',
			'dosaggio' => '',
		),
		'vetri-e-multiuso-spray' => array(
			'vecchio' => 'vetri-multiuso',
			'descrizione' => '<p>Il VETRI multiuso detergente igienizzante è concepito per la pulizia di vetri, specchi, piastrelle e lampadari. La sua azione antipolvere aiuta ad eliminarla e ne evita il ridepositarsi a lungo. Sgrassa e pulisce senza lasciare aloni.</p>
<p>Nel formato da 750 ml, con trigger spray che funziona in modo pratico, comodo e veloce anche sottosopra fino all’ultima goccia.</p>
<p>Per ulteriori informazioni, vedere l’etichetta del prodotto.</p>
<p>Prodotto idoneo all’impiego nei piani H.A.C.C.P. – Fare sempre riferimento al proprio piano di autocontrollo.</p>',
			'uso' => '',
			'dosaggio' => '',
		),
		'pavimenti-lavanda-di-provenza' => array(
			'vecchio' => 'pavimenti-igienizzante-lavanda',
			'descrizione' => '<p>Pavimenti igienizzati e brillanti senza risciacquo!</p>
<p>La sua formula è studiata per donare un profumo esplosivo e persistente in tutta la casa, dalle note dolci e intense, che donano una sensazione di benessere e relax.</p>',
			'uso' => '',
			'dosaggio' => '',
		),
		'candeggina-delicata' => array(
			'vecchio' => 'perla-candeggina-delicata',
			'descrizione' => '<p>Candeggina studiata per rimuovere le macchie sui capi colorati e delicati, grazie all’azione dell’ossigeno attivo, smacchia, igienizza e profuma.</p>
<p>Infatti, aggiunta ad ogni lavaggio, rimuove germi e batteri dai tessuti, scioglie le macchie e rende i capi puliti e dai colori brillanti.</p>
<p>Può essere utilizzata come pretrattante, aggiunta direttamente in lavatrice o nel lavaggio a mano. Diluita in acqua è ottima per la pulizia delle superfici di bagno, cucina e piastrelle.</p>
<p>Per ulteriori informazioni, vedere l’etichetta del prodotto.</p>',
			'uso' => '',
			'dosaggio' => '',
		),
		'piatti-limone' => array(
			'vecchio' => 'perla-piatti-1lt',
			'descrizione' => '<p>Grazie alla sua formula concentrata, ne basta poco per sgrassare e rendere brillanti le stoviglie.</p>
<p>Il suo profumo al limone verde lascia una sensazione di energia e vitalità.</p>',
			'uso' => '',
			'dosaggio' => '',
		),
		'acqua-demineralizzata' => array(
			'vecchio' => 'acqua-demineralizzata',
			'descrizione' => '<p>Un prodotto dai molteplici usi che evita la formazione del calcare.</p>
<p>Adatta per prolungare la durata del ferro da stiro,  per riempire la vaschetta del tergicristallo o dell’umidificatore dei termosifoni.</p>',
			'uso' => '',
			'dosaggio' => '',
		),
		'super-candeggina' => array(
			'vecchio' => 'perla-super-candeggina',
			'descrizione' => '<p>La candeggina classica a base di ipoclorito di sodio , sbianca ed igienizza i tessuti.</p>
<p>Aggiunta ad ogni lavaggio dei capi bianchi, rimuove germi e batteri, assicurando un pulito perfetto e sicuro. Diluita in acqua è ottima per la pulizia delle superfici di bagno, cucina e piastrelle.</p>
<p>Per ulteriori informazioni, vedere l’etichetta del prodotto.</p>',
			'uso' => '',
			'dosaggio' => '',
		),
		'super-candeggina-profumata' => array(
			'vecchio' => 'super-candeggina-profumata',
			'descrizione' => '<p>La candeggina classica a base di ipoclorito di sodio , sbianca ed igienizza i tessuti.</p>
<p>Aggiunta ad ogni lavaggio dei capi bianchi, rimuove germi e batteri, assicurando un pulito perfetto e sicuro. Diluita in acqua è ottima per la pulizia delle superfici di bagno, cucina e piastrelle.</p>
<p>Per ulteriori informazioni, vedere l’etichetta del prodotto.</p>',
			'uso' => '',
			'dosaggio' => '',
		),
		'wc-gel-disincrostante' => array(
			'vecchio' => 'wc-gel-disincrostante',
			'descrizione' => '<p>È un prodotto specifico contro il calcare ed i batteri del wc.</p>
<p>Ha un’efficace azione anticalcare: la sua formula in gel, grazie ai suoi agenti attivi e molecole disincrostanti, infatti, elimina il 100% del calcare ed aiuta a prevenire la formazione futura di nuovo calcare, proteggendo così il wc.</p>
<p>Lascia un gradevolissimo profumo.</p>
<p>Inoltre, offre un’azione disinfettante, eliminando germi e batteri e lasciando il wc pulito e brillante.</p>',
			'uso' => '',
			'dosaggio' => '',
		),
	);
}

/**
 * Prodotto per slug.
 *
 * @param string $slug Slug.
 * @return WP_Post|null
 */
function perla_prodotto( $slug ) {
	return get_page_by_path( $slug, OBJECT, 'product' );
}

/**
 * Valore attuale di un campo.
 *
 * @param string $campo   descrizione | prod_uso | prod_dosaggio.
 * @param int    $post_id Prodotto.
 */
function perla_attuale( $campo, $post_id ) {
	if ( 'descrizione' === $campo ) {
		return trim( (string) get_post_field( 'post_content', $post_id ) );
	}
	return trim( (string) get_post_meta( $post_id, $campo, true ) );
}

/**
 * Campi da scrivere: campo => valore.
 *
 * @param array $t Voce di perla_testi().
 */
function perla_campi( $t ) {
	return array_filter(
		array(
			'descrizione'   => $t['descrizione'],
			'prod_uso'      => $t['uso'],
			'prod_dosaggio' => $t['dosaggio'],
		)
	);
}

/**
 * Applica.
 *
 * @param bool $sovrascrivi Sovrascrive i campi già compilati.
 */
function perla_applica( $sovrascrivi ) {
	$log = array();
	foreach ( perla_testi() as $slug => $t ) {
		$post = perla_prodotto( $slug );
		if ( ! $post ) {
			$log[] = "{$slug}: prodotto non trovato, saltato.";
			continue;
		}
		$fatto = array();
		foreach ( perla_campi( $t ) as $campo => $valore ) {
			if ( ! $sovrascrivi && '' !== perla_attuale( $campo, $post->ID ) ) {
				continue;
			}
			if ( 'descrizione' === $campo ) {
				wp_update_post(
					array(
						'ID'           => $post->ID,
						'post_content' => $valore,
					)
				);
			} elseif ( function_exists( 'update_field' ) ) {
				update_field( $campo, $valore, $post->ID );
			} else {
				update_post_meta( $post->ID, $campo, $valore );
			}
			$fatto[] = 'descrizione' === $campo ? 'descrizione' : ( 'prod_uso' === $campo ? 'come si usa' : 'dosi' );
		}
		$log[] = $post->post_title . ': ' . ( $fatto ? implode( ', ', $fatto ) : 'già compilato, saltato' ) . '.';
	}
	if ( function_exists( 'wc_delete_product_transients' ) ) {
		wc_delete_product_transients();
	}
	return $log;
}

$log = array();
if ( isset( $_POST['applica'] ) ) {
	check_admin_referer( 'perla-testi-prodotti' );
	$log = perla_applica( ! empty( $_POST['sovrascrivi'] ) );
}

$button = 'display:inline-block;padding:.7rem 1.4rem;border:0;border-radius:99px;background:#1B2C6B;color:#fff;font:600 15px system-ui;cursor:pointer';
?>
<!DOCTYPE html>
<html lang="it">
<head>
	<meta charset="utf-8">
	<meta name="robots" content="noindex">
	<title>Testi dei prodotti Perla</title>
	<style>
		body { font: 15px/1.55 system-ui, sans-serif; color: #121A3D; background: #F4F6FC; margin: 0; padding: 2rem; }
		main { max-width: 76rem; margin: auto; background: #fff; border-radius: 1.5rem; padding: 2rem 2.5rem; }
		table { border-collapse: collapse; width: 100%; font-size: 13px; }
		th, td { text-align: left; padding: .45rem .6rem; border-bottom: 1px solid #E8ECF7; vertical-align: top; }
		td p, td ul { margin: 0 0 .4rem; } td ul { padding-left: 1rem; }
		.ok { color: #1F6B3C; } .skip { color: #4A5378; } .n { color: #4A5378; white-space: nowrap; } .no { color: #E52A7E; } code { background: #E8ECF7; padding: 0 .3rem; border-radius: .3rem; }
		.box { background: #F4F6FC; border-radius: 1rem; padding: 1rem 1.25rem; margin: 1.25rem 0; }
	</style>
</head>
<body>
<main>
	<h1>Testi dei prodotti dal sito attuale</h1>
	<p><strong>Fai un backup prima di applicare.</strong> Scrive descrizione, «Come si usa» e dosi consigliate di <?php echo count( perla_testi() ); ?> prodotti; i campi già compilati restano com'erano, salvo «Sovrascrivi». Quando hai finito, <strong>cancella</strong> <code>testi-prodotti.php</code> dalla root di WordPress.</p>

	<?php if ( $log ) : ?>
		<div class="box">
			<strong>Fatto:</strong>
			<ul><?php foreach ( $log as $riga ) : ?><li class="<?php echo false !== strpos( $riga, 'saltato' ) ? 'skip' : 'ok'; ?>"><?php echo esc_html( $riga ); ?></li><?php endforeach; ?></ul>
		</div>
		<p>Ora cancella lo script.</p>
	<?php else : ?>
		<table>
			<tr><th>Prodotto</th><th>Descrizione</th><th>Come si usa / dosi</th><th>Ora</th></tr>
			<?php foreach ( perla_testi() as $slug => $t ) : ?>
				<?php $post = perla_prodotto( $slug ); ?>
				<tr>
					<td><?php echo $post ? esc_html( $post->post_title ) : '<span class="no">' . esc_html( $slug ) . ': non trovato</span>'; ?><br><span class="n">da /prodotto/<?php echo esc_html( $t['vecchio'] ); ?>/</span></td>
					<td><?php echo wp_kses_post( $t['descrizione'] ); ?></td>
					<td><?php echo nl2br( esc_html( trim( $t['uso'] . "\n" . $t['dosaggio'] ) ) ); ?></td>
					<td class="n">
						<?php
						if ( $post ) {
							foreach ( perla_campi( $t ) as $campo => $valore ) {
								echo esc_html( ( 'descrizione' === $campo ? 'descrizione' : ( 'prod_uso' === $campo ? 'uso' : 'dosi' ) ) . ': ' . ( '' === perla_attuale( $campo, $post->ID ) ? 'vuoto' : 'compilato' ) ) . '<br>';
							}
						}
						?>
					</td>
				</tr>
			<?php endforeach; ?>
		</table>
		<form method="post" style="margin-top:1rem">
			<?php wp_nonce_field( 'perla-testi-prodotti' ); ?>
			<p><label><input type="checkbox" name="sovrascrivi" value="1"> Sovrascrivi anche i campi già compilati</label></p>
			<button name="applica" value="1" style="<?php echo esc_attr( $button ); ?>">Applica</button>
		</form>
	<?php endif; ?>
</main>
</body>
</html>
