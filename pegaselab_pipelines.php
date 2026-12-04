<?php

/**
 * Plugin PégaseLab :
 * - feuille de style et script de la carte, sur le site public et dans l'espace privé (aperçu des articles) ;
 * - dans l'espace privé, un bouton PégaseLab dans la barre d'outils (Porte-plume) : recherche dans le catalogue et
 *   insertion du modèle <pegase|code=…> dans le texte.
 */

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

/**
 * @param string $flux
 * @return string
 */
function pegaselab_insert_head_css($flux) {
	$css = find_in_path('css/pegaselab.css');
	if ($css) {
		$flux .= '<link rel="stylesheet" type="text/css" href="' . timestamp($css) . '" />' . "\n";
	}

	return $flux;
}

/**
 * @param string $flux
 * @return string
 */
function pegaselab_insert_head($flux) {
	$js = find_in_path('javascript/pegaselab.js');
	if ($js) {
		$flux .= '<script type="text/javascript" src="' . timestamp($js) . '" defer></script>' . "\n";
	}

	return $flux;
}

/**
 * @param string $flux
 * @return string
 */
function pegaselab_header_prive($flux) {
	$flux = pegaselab_insert_head(pegaselab_insert_head_css($flux));

	// fenêtre de recherche du bouton de la barre d'outils, et ses textes
	$css = find_in_path('css/pegaselab_prive.css');
	if ($css) {
		$flux .= '<link rel="stylesheet" type="text/css" href="' . timestamp($css) . '" />' . "\n";
	}
	$js = find_in_path('javascript/pegaselab_recherche.js');
	if ($js) {
		$textes = [];
		foreach (['titre', 'chercher', 'placeholder', 'inserer', 'voir_catalogue', 'aucun', 'erreur', 'chargement', 'plus', 'fermer', 'resultats', 'resultat', 'auteur', 'niveaux'] as $cle) {
			$textes[$cle] = _T('pegaselab:recherche_' . $cle);
		}
		$config = [
			'action' => generer_url_action('pegaselab_rechercher', '', true, true),
			'textes' => $textes,
		];
		$flux .= '<script type="text/javascript">var pegaselab_recherche_config = ' . json_encode($config, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) . ';</script>' . "\n";
		$flux .= '<script type="text/javascript" src="' . timestamp($js) . '" defer></script>' . "\n";
	}

	return $flux;
}

/**
 * Bouton PégaseLab dans la barre d'outils des textes (Porte-plume), après le groupe « Code »
 *
 * @param array<string, object> $barres
 * @return array<string, object>
 */
function pegaselab_porte_plume_barre_pre_charger($barres) {
	if (!isset($barres['edition'])) {
		return $barres;
	}
	$boutons = [
		[
			'id' => 'sepPegaselab',
			'separator' => '---------------',
			'display' => true,
		],
		[
			'id' => 'pegaselab',
			'name' => _T('pegaselab:barre_inserer'),
			'className' => 'outil_pegaselab',
			// la fenêtre insère le modèle plus tard : le texte sélectionné reste tel quel
			'replaceWith' => 'function(h){ if (window.pegaselab_ouvrir_recherche) { pegaselab_ouvrir_recherche(h.textarea, h.caretPosition + h.selection.length); } return h.selection; }',
			'display' => true,
		],
	];
	// après le groupe « Code », sinon après le lien si une autre extension a retiré ce groupe
	if (!$barres['edition']->ajouterPlusieursApres('grpCode', $boutons)) {
		$barres['edition']->ajouterPlusieursApres('link', $boutons);
	}

	return $barres;
}

/**
 * Icône du bouton PégaseLab (icones_barre/pegaselab.svg)
 *
 * @param array<string, mixed> $icones
 * @return array<string, mixed>
 */
function pegaselab_porte_plume_lien_classe_vers_icone($icones) {
	$icones['outil_pegaselab'] = 'pegaselab.svg';

	return $icones;
}
