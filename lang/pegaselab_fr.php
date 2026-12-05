<?php

// Fichier de langue du plugin PégaseLab
// Les catégories, niveaux et classes du catalogue (categorie_N, niveau_N, classe_N) gardent en français le libellé de
// la fiche du portail : pas de clé ici. Les autres langues les traduisent par leur identifiant.
return $GLOBALS[$GLOBALS['idx_lang']] = [
	// A
	'afficher_auteur' => 'Auteur',
	'afficher_catalogue' => 'Lien « Voir au catalogue »',
	'afficher_categories' => 'Disciplines',
	'afficher_description' => 'Description',
	'afficher_image' => 'Image',
	'afficher_licence' => 'Licence',
	'afficher_niveaux' => 'Niveaux',
	'afficher_qrcode' => 'QR code pour ouvrir le parcours dans PégaseLab',
	'auteur' => 'Auteur :',

	// B
	'barre_inserer' => 'Insérer un parcours PégaseLab',

	// C
	'code' => 'Code',

	// E
	'erreur_absent' => 'Ce parcours ne peut pas être intégré : code inconnu, parcours hors ligne, ou son auteur ne propose plus de l’intégrer. Un parcours en ligne est intégrable s’il est au catalogue PégaseLab, ou si son auteur a coché « Intégration web » dans l’onglet Diffusion.',
	'erreur_arrondi' => 'Indiquez un nombre de pixels entre 0 et 40.',
	'erreur_code' => 'Code de parcours invalide : lettres, chiffres, tiret et souligné seulement, par exemple <code>&lt;pegase|code=27xwn&gt;</code>.',
	'erreur_couleur' => 'Indiquez une couleur au format #RRGGBB.',
	'erreur_hauteur' => 'Indiquez une hauteur entre 300 et 2000 pixels.',
	'erreur_portail' => 'Indiquez l’adresse du portail, sans chemin : par exemple https://pegaselab.org.',
	'erreur_reseau' => 'Le portail PégaseLab ne répond pas pour l’instant. La carte apparaîtra dès qu’il sera de nouveau joignable.',
	'explication_affichage' => 'Informations montrées sur la carte.',
	'explication_configurer' => 'Dans un article, le modèle <code>&lt;pegase|code=27xwn&gt;</code> affiche la carte d’un parcours PégaseLab : un parcours du catalogue, ou un parcours dont l’auteur a choisi l’intégration web. Paramètres facultatifs : <code>jeu=non</code> (carte seule), <code>mode=article|pleinecran|onglet</code>, <code>hauteur=600</code>.',
	'explication_hauteur' => 'Hauteur de départ du jeu dans l’article, en pixels. Elle s’ajuste ensuite au contenu du jeu.',
	'explication_mode' => 'Par défaut ; un article peut choisir autrement avec <code>mode=…</code>.',
	'explication_portail' => 'Laisser vide pour pegaselab.org.',
	'explication_qrcode' => 'Scannez ce QR code avec l’application PégaseLab pour ajouter le parcours sur votre appareil.',
	'explication_surcharge' => 'Pour aller plus loin : redéfinir les variables CSS de la carte (<code>--pegaselab-accent</code>, <code>--pegaselab-fond</code>…) dans la feuille de style du site, ou copier le gabarit <code>modeles/pegase_carte.html</code> du plugin dans <code>squelettes/modeles/</code> pour le modifier.',

	// F
	'fermer_jeu' => 'Fermer le jeu',

	// I
	'indisponible' => 'Ce parcours n’est pas disponible pour l’instant.',
	'indisponible_redacteur' => 'Parcours PégaseLab « @code@ » non affiché.',

	// J
	'jouer' => 'Jouer',
	'jouer_onglet' => 'Jouer (nouvel onglet)',

	// L
	'label_affichage' => 'Éléments affichés',
	'label_arrondi' => 'Arrondi des angles (pixels)',
	'label_couleur' => 'Couleur principale',
	'label_couleur_texte' => 'Couleur du texte des boutons',
	'label_hauteur' => 'Hauteur du jeu (pixels)',
	'label_mode' => 'Où se joue le parcours',
	'label_portail' => 'Adresse du portail PégaseLab',
	'legende_apparence' => 'Apparence de la carte',
	'legende_jeu' => 'Jeu',
	'legende_portail' => 'Portail',

	// M
	'mode_article' => 'Dans l’article, sous la carte',
	'mode_onglet' => 'Dans un nouvel onglet',
	'mode_pleinecran' => 'En plein écran',

	// N
	'niveaux' => 'Niveaux :',

	// O
	'ouvrir_pegaselab' => 'Ouvrir dans l’application PégaseLab',

	// Q
	'qrcode_alt' => 'QR code du parcours pour l’application PégaseLab',

	// R
	'recherche_aucun' => 'Aucun parcours du catalogue ne correspond à cette recherche.',
	'recherche_auteur' => 'Auteur :',
	'recherche_chargement' => 'Recherche en cours…',
	'recherche_chercher' => 'Chercher',
	'recherche_erreur' => 'Le catalogue PégaseLab ne répond pas pour l’instant. Réessayez dans un moment.',
	'recherche_fermer' => 'Fermer',
	'recherche_inserer' => 'Insérer',
	'recherche_niveaux' => 'Niveaux :',
	'recherche_placeholder' => 'Nom, auteur, mot-clé ou code du parcours',
	'recherche_plus' => 'Plus de parcours',
	'recherche_resultat' => '1 parcours trouvé',
	'recherche_resultats' => '@nb@ parcours trouvés',
	'recherche_titre' => 'Insérer un parcours du catalogue PégaseLab',
	'recherche_voir_catalogue' => 'Voir au catalogue',

	// T
	'titre_configurer' => 'PégaseLab',

	// V
	'voir_catalogue' => 'Voir au catalogue',
];
