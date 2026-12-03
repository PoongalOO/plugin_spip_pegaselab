<?php

/**
 * Plugin PégaseLab : vérification de la page de configuration. Chargement et enregistrement sont ceux de SPIP
 * (formulaires configurer_xx, meta pegaselab).
 */

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

/**
 * @return array<string, string>
 */
function formulaires_configurer_pegaselab_verifier_dist() {
	$erreurs = [];
	$portail = trim((string) _request('portail'));
	if ($portail !== '' && !preg_match(',^https?://[^/\s]+/?$,i', $portail)) {
		$erreurs['portail'] = _T('pegaselab:erreur_portail');
	}
	foreach (['couleur', 'couleur_texte'] as $champ) {
		$couleur = trim((string) _request($champ));
		if ($couleur !== '' && !preg_match('/^#[0-9a-f]{3}([0-9a-f]{3})?$/i', $couleur)) {
			$erreurs[$champ] = _T('pegaselab:erreur_couleur');
		}
	}
	$hauteur = trim((string) _request('hauteur'));
	if ($hauteur !== '' && (!ctype_digit($hauteur) || (int) $hauteur < 300 || (int) $hauteur > 2000)) {
		$erreurs['hauteur'] = _T('pegaselab:erreur_hauteur');
	}
	$arrondi = trim((string) _request('arrondi'));
	if ($arrondi !== '' && (!ctype_digit($arrondi) || (int) $arrondi > 40)) {
		$erreurs['arrondi'] = _T('pegaselab:erreur_arrondi');
	}

	return $erreurs;
}
