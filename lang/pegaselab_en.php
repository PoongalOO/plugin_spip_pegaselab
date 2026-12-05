<?php

// PégaseLab plugin language file
return $GLOBALS[$GLOBALS['idx_lang']] = [
	// A
	'afficher_auteur' => 'Author',
	'afficher_catalogue' => '“See in the catalogue” link',
	'afficher_categories' => 'Subjects',
	'afficher_description' => 'Description',
	'afficher_image' => 'Picture',
	'afficher_licence' => 'Licence',
	'afficher_niveaux' => 'Levels',
	'afficher_qrcode' => 'QR code to open the trail in PégaseLab',
	'auteur' => 'Author:',

	// B
	'barre_inserer' => 'Insert a PégaseLab trail',

	// C
	'categorie_1' => 'French',
	'categorie_2' => 'Literature',
	'categorie_3' => 'Philosophy',
	'categorie_4' => 'Languages',
	'categorie_5' => 'Mathematics',
	'categorie_6' => 'Physics and chemistry',
	'categorie_7' => 'Life and Earth sciences',
	'categorie_8' => 'Technology',
	'categorie_9' => 'Computer science',
	'categorie_10' => 'History, geography and citizenship',
	'categorie_11' => 'Arts and culture',
	'categorie_12' => 'Information literacy',
	'categorie_13' => 'Economics and social sciences',
	'categorie_14' => 'Physical education',
	'categorie_15' => 'Vocational education',
	'categorie_16' => 'Media and information literacy',
	'categorie_17' => 'Sustainable development',
	'categorie_18' => 'Other',
	'classe_1' => 'Nursery (3 years)',
	'classe_2' => 'Nursery (4 years)',
	'classe_3' => 'Reception',
	'classe_4' => 'Year 2',
	'classe_5' => 'Year 3',
	'classe_6' => 'Year 4',
	'classe_7' => 'Year 5',
	'classe_8' => 'Year 6',
	'classe_9' => 'Year 7',
	'classe_10' => 'Year 8',
	'classe_11' => 'Year 9',
	'classe_12' => 'Year 10',
	'classe_13' => 'Year 11',
	'classe_14' => 'Year 12',
	'classe_15' => 'Year 13',
	'classe_16' => 'Higher education',
	'classe_17' => 'Other',
	'code' => 'Code',

	// E
	'erreur_absent' => 'This trail cannot be embedded: unknown code, trail offline, or its author no longer allows embedding. An online trail can be embedded if it is in the PégaseLab catalogue, or if its author ticked “Intégration web” (web embedding) in the “Diffusion” tab.',
	'erreur_arrondi' => 'Enter a number of pixels between 0 and 40.',
	'erreur_code' => 'Invalid trail code: letters, digits, hyphen and underscore only, for example <code>&lt;pegase|code=27xwn&gt;</code>.',
	'erreur_couleur' => 'Enter a colour in the #RRGGBB format.',
	'erreur_hauteur' => 'Enter a height between 300 and 2000 pixels.',
	'erreur_portail' => 'Enter the portal address, without a path: for example https://pegaselab.org.',
	'erreur_reseau' => 'The PégaseLab portal is not responding right now. The card will appear as soon as it can be reached again.',
	'explication_affichage' => 'Information shown on the card.',
	'explication_configurer' => 'In an article, the <code>&lt;pegase|code=27xwn&gt;</code> model shows the card of a PégaseLab trail: a trail from the catalogue, or a trail whose author chose web embedding. Optional parameters: <code>jeu=non</code> (card only), <code>mode=article|pleinecran|onglet</code>, <code>hauteur=600</code>.',
	'explication_hauteur' => 'Initial height of the game in the article, in pixels. It then adjusts to the game content.',
	'explication_mode' => 'By default; an article can choose otherwise with <code>mode=…</code>.',
	'explication_portail' => 'Leave empty for pegaselab.org.',
	'explication_qrcode' => 'Scan this QR code with the PégaseLab app to add the trail to your device.',
	'explication_surcharge' => 'To go further: redefine the card CSS variables (<code>--pegaselab-accent</code>, <code>--pegaselab-fond</code>…) in the site stylesheet, or copy the plugin template <code>modeles/pegase_carte.html</code> into <code>squelettes/modeles/</code> and edit it.',

	// F
	'fermer_jeu' => 'Close the game',

	// I
	'indisponible' => 'This trail is not available at the moment.',
	'indisponible_redacteur' => 'PégaseLab trail “@code@” not displayed.',

	// J
	'jouer' => 'Play',
	'jouer_onglet' => 'Play (new tab)',

	// L
	'label_affichage' => 'Displayed items',
	'label_arrondi' => 'Corner radius (pixels)',
	'label_couleur' => 'Main colour',
	'label_couleur_texte' => 'Button text colour',
	'label_hauteur' => 'Game height (pixels)',
	'label_mode' => 'Where the trail is played',
	'label_portail' => 'PégaseLab portal address',
	'legende_apparence' => 'Card appearance',
	'legende_jeu' => 'Game',
	'legende_portail' => 'Portal',

	// M
	'mode_article' => 'In the article, below the card',
	'mode_onglet' => 'In a new tab',
	'mode_pleinecran' => 'Full screen',

	// N
	'niveau_1' => 'Nursery school',
	'niveau_2' => 'Primary school',
	'niveau_3' => 'Lower secondary school',
	'niveau_4' => 'Upper secondary school',
	'niveau_5' => 'Other',
	'niveau_6' => 'Higher education',
	'niveaux' => 'Levels:',

	// O
	'ouvrir_pegaselab' => 'Open in the PégaseLab app',

	// Q
	'qrcode_alt' => 'QR code of the trail for the PégaseLab app',

	// R
	'recherche_aucun' => 'No trail in the catalogue matches this search.',
	'recherche_auteur' => 'Author:',
	'recherche_chargement' => 'Searching…',
	'recherche_chercher' => 'Search',
	'recherche_erreur' => 'The PégaseLab catalogue is not responding right now. Please try again in a moment.',
	'recherche_fermer' => 'Close',
	'recherche_inserer' => 'Insert',
	'recherche_niveaux' => 'Levels:',
	'recherche_placeholder' => 'Name, author, keyword or code of the trail',
	'recherche_plus' => 'More trails',
	'recherche_resultat' => '1 trail found',
	'recherche_resultats' => '@nb@ trails found',
	'recherche_titre' => 'Insert a trail from the PégaseLab catalogue',
	'recherche_voir_catalogue' => 'See in the catalogue',

	// T
	'titre_configurer' => 'PégaseLab',

	// V
	'voir_catalogue' => 'See in the catalogue',
];
