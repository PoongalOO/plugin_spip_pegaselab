<?php

/**
 * Plugin PégaseLab : fonctions et filtres des squelettes.
 *
 * La carte d'un parcours est construite par le site, à partir de la fiche JSON du portail
 * (GET <portail>/api/integration/v1/parcours/{code}, format v1 : docs/INTEGRATION-API.md du dépôt pegaselab).
 * La fiche est gardée en cache dans tmp/cache/pegaselab/ : les visiteurs ne contactent jamais le portail pour la
 * carte, seulement pour jouer (iframe chargée au clic).
 *
 * Code compatible PHP 7.4 (SPIP 4.0) à PHP 8.4 (SPIP 5).
 */

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

/** Portail par défaut */
if (!defined('_PEGASELAB_PORTAIL')) {
	define('_PEGASELAB_PORTAIL', 'https://pegaselab.org');
}

/** Durée de cache d'une fiche, en secondes */
if (!defined('_PEGASELAB_CACHE')) {
	define('_PEGASELAB_CACHE', 3600);
}

/** Durée de cache d'une réponse « parcours absent » (non intégrable), en secondes */
if (!defined('_PEGASELAB_CACHE_ABSENT')) {
	define('_PEGASELAB_CACHE_ABSENT', 300);
}

/**
 * Réglages par défaut (page Configuration > PégaseLab)
 *
 * @return array<string, string>
 */
function pegaselab_reglages_defaut() {
	return [
		'portail' => _PEGASELAB_PORTAIL,
		'mode' => 'article',
		'hauteur' => '600',
		'couleur' => '#0086a1',
		'couleur_texte' => '#ffffff',
		'arrondi' => '12',
		'image' => 'oui',
		'description' => 'oui',
		'auteur' => 'oui',
		'niveaux' => 'oui',
		'categories' => 'oui',
		'licence' => 'oui',
		'qrcode' => 'oui',
		'catalogue' => 'oui',
	];
}

/**
 * Un réglage du plugin, sa valeur par défaut s'il n'est pas renseigné
 *
 * @param string $cle
 * @return string
 */
function pegaselab_config($cle) {
	include_spip('inc/config');
	$defaut = pegaselab_reglages_defaut();
	$valeur = lire_config('pegaselab/' . $cle);
	if ($valeur === null || $valeur === '') {
		return $defaut[$cle] ?? '';
	}

	return is_array($valeur) ? '' : (string) $valeur;
}

/**
 * Adresse du portail, sans barre finale
 *
 * @return string
 */
function pegaselab_portail() {
	$portail = rtrim(pegaselab_config('portail'), '/');

	return preg_match(',^https?://[^/\s]+$,i', $portail) ? $portail : _PEGASELAB_PORTAIL;
}

/**
 * Code de parcours valide (lettres, chiffres, tiret et souligné), chaîne vide sinon
 *
 * @param mixed $code
 * @return string
 */
function pegaselab_code($code) {
	$code = trim((string) $code);

	return preg_match('/^[0-9A-Za-z_-]{1,40}$/', $code) ? $code : '';
}

/**
 * Fiche d'un parcours intégrable (au catalogue ou en intégration web), lue sur le portail ou dans le cache.
 *
 * Renvoie la fiche (tableau du format v1), ou ['erreur' => code] :
 * - code : code de parcours invalide ;
 * - absent : le portail ne connaît pas ce parcours comme intégrable (inconnu, hors ligne, ni au catalogue ni en
 *   intégration web) ;
 * - reseau : portail injoignable ou réponse illisible, et aucune copie en cache.
 * Si le portail est injoignable, la dernière copie connue sert, même périmée.
 *
 * @param mixed $code
 * @return array<string, mixed>
 */
function pegaselab_fiche($code) {
	static $memo = [];
	$code = pegaselab_code($code);
	if ($code === '') {
		return ['erreur' => 'code'];
	}
	$portail = pegaselab_portail();
	$cle = $portail . '|' . $code;
	if (isset($memo[$cle])) {
		return $memo[$cle];
	}

	include_spip('inc/flock');
	$fichier = sous_repertoire(_DIR_CACHE, 'pegaselab') . md5($cle) . '.json';
	$copie = null;
	if (file_exists($fichier) && lire_fichier($fichier, $contenu)) {
		$copie = json_decode($contenu, true);
		$age = time() - (int) filemtime($fichier);
		$delai = isset($copie['erreur']) ? _PEGASELAB_CACHE_ABSENT : _PEGASELAB_CACHE;
		if (is_array($copie) && $age < $delai && empty($GLOBALS['var_mode'])) {
			return $memo[$cle] = $copie;
		}
	}

	include_spip('inc/distant');
	$reponse = recuperer_url($portail . '/api/integration/v1/parcours/' . rawurlencode($code), [
		'taille_max' => 500000,
		'headers' => ['Accept' => 'application/json'],
	]);
	$statut = is_array($reponse) ? (int) ($reponse['status'] ?? 0) : 0;

	if ($statut === 200) {
		$fiche = json_decode((string) $reponse['page'], true);
		if (is_array($fiche) && (int) ($fiche['version'] ?? 0) === 1 && ($fiche['code'] ?? '') !== '') {
			ecrire_fichier($fichier, json_encode($fiche));

			return $memo[$cle] = $fiche;
		}
	}
	if ($statut === 404) {
		$absent = ['erreur' => 'absent'];
		ecrire_fichier($fichier, json_encode($absent));

		return $memo[$cle] = $absent;
	}

	spip_log('fiche ' . $code . ' illisible sur ' . $portail . ' (statut ' . $statut . ')', 'pegaselab' . _LOG_ERREUR);
	// portail injoignable : la dernière fiche connue plutôt qu'une carte vide
	if (is_array($copie) && !isset($copie['erreur'])) {
		return $memo[$cle] = $copie;
	}

	return $memo[$cle] = ['erreur' => 'reseau'];
}

/**
 * Adresse de jeu d'un parcours (iframe ou nouvel onglet), construite par le plugin à partir du portail configuré
 *
 * @param mixed $code
 * @return string
 */
function pegaselab_url_jouer($code) {
	$code = pegaselab_code($code);

	return $code === '' ? '' : pegaselab_portail() . '/integrer/' . rawurlencode($code);
}

/**
 * Libellé traduit d'une catégorie, d'un niveau ou d'une classe du catalogue, par son identifiant ; à défaut de
 * traduction, le libellé français de la fiche
 *
 * @param array<string, mixed> $element ['id' => int, 'libelle' => string]
 * @param string $liste categorie, niveau ou classe
 * @return string
 */
function pegaselab_libelle($element, $liste) {
	if (!is_array($element)) {
		return '';
	}
	$cle = 'pegaselab:' . $liste . '_' . (int) ($element['id'] ?? 0);
	$traduction = _T($cle, [], ['force' => false]);

	return $traduction !== '' ? $traduction : (string) ($element['libelle'] ?? '');
}

/**
 * Libellés d'une liste de la fiche (catégories, niveaux…), séparés par une virgule
 *
 * @param mixed $elements
 * @param string $liste
 * @return string
 */
function pegaselab_libelles($elements, $liste) {
	if (!is_array($elements)) {
		return '';
	}

	return implode(', ', array_filter(array_map(function ($element) use ($liste) {
		return pegaselab_libelle($element, $liste);
	}, $elements)));
}

/**
 * Mode de jeu : celui du modèle (mode=…), sinon celui des réglages ; aucun avec jeu=non
 *
 * @param mixed $mode
 * @param mixed $jeu
 * @return string article, onglet, pleinecran ou chaîne vide
 */
function pegaselab_mode($mode, $jeu = '') {
	if (in_array((string) $jeu, ['non', '0', 'false'], true)) {
		return '';
	}
	$modes = ['article', 'onglet', 'pleinecran'];
	if (in_array((string) $mode, $modes, true)) {
		return (string) $mode;
	}
	$defaut = pegaselab_config('mode');

	return in_array($defaut, $modes, true) ? $defaut : 'article';
}

/**
 * Hauteur de l'iframe du jeu, en pixels (300 à 2000) : celle du modèle, sinon celle des réglages
 *
 * @param mixed $hauteur
 * @return int
 */
function pegaselab_hauteur($hauteur) {
	$hauteur = (int) $hauteur ?: (int) pegaselab_config('hauteur');

	return max(300, min(2000, $hauteur ?: 600));
}

/**
 * Variables CSS de la carte tirées des réglages (couleurs et arrondi), pour l'attribut style : seulement celles qui
 * diffèrent des valeurs par défaut, pour que les variables CSS du site s'appliquent tant qu'elles n'ont pas été changées
 *
 * @return string
 */
function pegaselab_style() {
	$defaut = pegaselab_reglages_defaut();
	$style = [];
	foreach (['couleur' => '--pegaselab-accent', 'couleur_texte' => '--pegaselab-accent-texte'] as $cle => $variable) {
		$couleur = strtolower(pegaselab_config($cle));
		if ($couleur !== $defaut[$cle] && preg_match('/^#[0-9a-f]{3}([0-9a-f]{3})?$/', $couleur)) {
			$style[] = $variable . ': ' . $couleur;
		}
	}
	$arrondi = pegaselab_config('arrondi');
	if ($arrondi !== $defaut['arrondi'] && preg_match('/^\d{1,2}$/', $arrondi)) {
		$style[] = '--pegaselab-arrondi: ' . $arrondi . 'px';
	}

	return implode('; ', $style);
}

/**
 * Élément de la carte affiché d'après les réglages (image, description, auteur…)
 *
 * @param string $element
 * @return bool
 */
function pegaselab_afficher($element) {
	return pegaselab_config($element) === 'oui';
}

/**
 * Copie locale de l'image d'un parcours (IMG/distant/), chemin utilisable par |balise_img ; chaîne vide si l'image
 * ne peut pas être copiée. Servie par le site, l'image ne fait pas contacter le portail par les visiteurs.
 *
 * @param mixed $url
 * @return string
 */
function pegaselab_image_locale($url) {
	$url = (string) $url;
	$extension = strtolower(pathinfo((string) parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION));
	if (!preg_match(',^https?://,i', $url) || !in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
		return '';
	}
	include_spip('inc/distant');
	$local = copie_locale($url, 'auto');

	return $local ? _DIR_RACINE . $local : '';
}

/**
 * Lien http(s) sûr pour un attribut href, chaîne vide sinon
 *
 * @param mixed $url
 * @return string
 */
function pegaselab_lien($url) {
	$url = (string) $url;

	return preg_match(',^https?://,i', $url) ? $url : '';
}

/**
 * Explication d'une erreur de la fiche (code, absent, reseau) pour les rédacteurs
 *
 * @param mixed $erreur
 * @return string
 */
function pegaselab_message($erreur) {
	$erreur = in_array((string) $erreur, ['code', 'absent', 'reseau'], true) ? (string) $erreur : 'reseau';

	return _T('pegaselab:erreur_' . $erreur);
}

/**
 * Libellé du bouton de jeu selon le mode
 *
 * @param mixed $mode
 * @return string
 */
function pegaselab_libelle_jouer($mode) {
	return _T((string) $mode === 'onglet' ? 'pegaselab:jouer_onglet' : 'pegaselab:jouer');
}

/**
 * Recherche dans le catalogue du portail (GET <portail>/api/integration/v1/parcours?q=…, lot 2), pour la fenêtre de
 * recherche de l'espace privé. Pas de cache : seuls les rédacteurs s'en servent, et le portail garde la réponse
 * cinq minutes.
 *
 * @param string $q mots cherchés
 * @param int $page
 * @return array{total: int, page: int, parPage: int, parcours: list<array<string, mixed>>}|array{erreur: string}
 */
function pegaselab_rechercher($q, $page = 1) {
	$requete = http_build_query([
		'q' => function_exists('mb_substr') ? mb_substr(trim((string) $q), 0, 200) : substr(trim((string) $q), 0, 200),
		'page' => max(1, (int) $page),
		'parPage' => 10,
	]);
	include_spip('inc/distant');
	$reponse = recuperer_url(pegaselab_portail() . '/api/integration/v1/parcours?' . $requete, [
		'taille_max' => 2000000,
		'headers' => ['Accept' => 'application/json'],
	]);
	$resultat = is_array($reponse) && (int) ($reponse['status'] ?? 0) === 200 ? json_decode((string) $reponse['page'], true) : null;
	if (!is_array($resultat) || (int) ($resultat['version'] ?? 0) !== 1 || !is_array($resultat['parcours'] ?? null)) {
		spip_log('recherche illisible sur ' . pegaselab_portail(), 'pegaselab' . _LOG_ERREUR);

		return ['erreur' => 'reseau'];
	}

	return [
		'total' => (int) ($resultat['total'] ?? 0),
		'page' => (int) ($resultat['page'] ?? 1),
		'parPage' => (int) ($resultat['parPage'] ?? 10),
		'parcours' => array_values(array_filter($resultat['parcours'], 'is_array')),
	];
}
