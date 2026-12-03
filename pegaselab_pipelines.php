<?php

/**
 * Plugin PégaseLab : feuille de style et script de la carte, sur le site public et dans l'espace privé (aperçu des
 * articles).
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
	return pegaselab_insert_head(pegaselab_insert_head_css($flux));
}
