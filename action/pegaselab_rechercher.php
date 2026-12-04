<?php

/**
 * Plugin PégaseLab : recherche dans le catalogue, pour la fenêtre du bouton PégaseLab de la barre d'outils
 * (javascript/pegaselab_recherche.js).
 *
 * GET spip.php?action=pegaselab_rechercher&q=…&page=… : JSON, réservé aux personnes qui ont accès à l'espace privé.
 * La recherche passe par le serveur du site, avec le portail de la configuration du plugin.
 */

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

function action_pegaselab_rechercher_dist() {
	include_spip('inc/autoriser');
	if (!autoriser('ecrire')) {
		pegaselab_repondre_json(['erreur' => 'interdit'], 403);
	}
	include_spip('inc/filtres');
	include_spip('pegaselab_fonctions');
	$resultat = pegaselab_rechercher((string) _request('q'), (int) _request('page'));
	if (isset($resultat['erreur'])) {
		pegaselab_repondre_json(['erreur' => _T('pegaselab:erreur_reseau')], 502);
	}

	$parcours = [];
	foreach ($resultat['parcours'] as $fiche) {
		$code = pegaselab_code($fiche['code'] ?? '');
		if ($code === '') {
			continue;
		}
		$parcours[] = [
			'code' => $code,
			'modele' => '<pegase|code=' . $code . '>',
			'nom' => (string) ($fiche['nom'] ?? ''),
			'type' => (string) ($fiche['activite']['nom'] ?? ''),
			'auteur' => (string) ($fiche['auteur'] ?? ''),
			'niveaux' => pegaselab_libelles($fiche['niveaux'] ?? [], 'niveau'),
			'description' => couper((string) ($fiche['description'] ?? ''), 220),
			'image' => pegaselab_lien($fiche['image'] ?? ''),
			'catalogue' => pegaselab_lien($fiche['liens']['catalogue'] ?? ''),
		];
	}

	pegaselab_repondre_json([
		'total' => $resultat['total'],
		'page' => $resultat['page'],
		'parPage' => $resultat['parPage'],
		'parcours' => $parcours,
	]);
}

/**
 * @param array<string, mixed> $donnees
 * @param int $statut
 */
function pegaselab_repondre_json($donnees, $statut = 200) {
	http_response_code($statut);
	header('Content-Type: application/json; charset=utf-8');
	header('Cache-Control: no-store');
	header('X-Content-Type-Options: nosniff');
	echo json_encode($donnees, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
	exit;
}
