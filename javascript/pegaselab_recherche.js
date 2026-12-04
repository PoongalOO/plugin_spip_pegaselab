/**
 * Plugin PégaseLab : fenêtre de recherche dans le catalogue, ouverte par le bouton PégaseLab de la barre d'outils
 * (Porte-plume) de l'espace privé.
 *
 * La recherche passe par le serveur du site (action pegaselab_rechercher). Le rédacteur choisit un parcours et le
 * modèle <pegase|code=…> s'insère dans le texte, à la position du curseur, sans remplacer le texte sélectionné.
 *
 * Configuration posée par le pipeline header_prive : window.pegaselab_recherche_config = {action, textes}. Elle est
 * lue à l'ouverture de la fenêtre : le compresseur de SPIP peut charger ce script avant elle.
 */
(function () {
	'use strict';

	var config = { action: '', textes: {} };
	var fenetre = null;
	var zoneTexte = null;
	/** Position d'insertion : fin de la sélection au clic sur le bouton */
	var positionInsertion = null;
	var champ, liste, statut, boutonPlus;
	var recherche = { q: '', page: 1, total: 0, affiches: 0 };
	var numero = 0;

	function texte(cle) {
		return (config.textes && config.textes[cle]) || cle;
	}

	function element(nom, classe, contenu) {
		var noeud = document.createElement(nom);
		if (classe) {
			noeud.className = classe;
		}
		if (contenu) {
			noeud.textContent = contenu;
		}
		return noeud;
	}

	function creerFenetre() {
		fenetre = element('dialog', 'pegaselab-recherche');
		fenetre.setAttribute('aria-labelledby', 'pegaselab-recherche-titre');

		var entete = element('div', 'pegaselab-recherche__entete');
		var titre = element('h2', 'pegaselab-recherche__titre', texte('titre'));
		titre.id = 'pegaselab-recherche-titre';
		var fermer = element('button', 'pegaselab-recherche__fermer', '×');
		fermer.type = 'button';
		fermer.setAttribute('aria-label', texte('fermer'));
		fermer.addEventListener('click', function () {
			fenetre.close();
		});
		entete.appendChild(titre);
		entete.appendChild(fermer);

		var formulaire = element('form', 'pegaselab-recherche__formulaire');
		formulaire.setAttribute('role', 'search');
		champ = element('input', 'pegaselab-recherche__champ');
		champ.type = 'search';
		champ.placeholder = texte('placeholder');
		champ.setAttribute('aria-label', texte('placeholder'));
		var chercher = element('button', 'pegaselab-recherche__chercher', texte('chercher'));
		chercher.type = 'submit';
		formulaire.appendChild(champ);
		formulaire.appendChild(chercher);
		formulaire.addEventListener('submit', function (evenement) {
			evenement.preventDefault();
			lancer(champ.value, 1);
		});

		statut = element('p', 'pegaselab-recherche__statut');
		statut.setAttribute('role', 'status');
		liste = element('ul', 'pegaselab-recherche__liste');
		boutonPlus = element('button', 'pegaselab-recherche__plus', texte('plus'));
		boutonPlus.type = 'button';
		boutonPlus.hidden = true;
		boutonPlus.addEventListener('click', function () {
			lancer(recherche.q, recherche.page + 1);
		});

		fenetre.appendChild(entete);
		fenetre.appendChild(formulaire);
		fenetre.appendChild(statut);
		fenetre.appendChild(liste);
		fenetre.appendChild(boutonPlus);
		// clic sur le fond : fermer
		fenetre.addEventListener('click', function (evenement) {
			if (evenement.target === fenetre) {
				fenetre.close();
			}
		});
		document.body.appendChild(fenetre);
	}

	function lancer(q, page) {
		var demande = ++numero;
		recherche.q = q;
		recherche.page = page;
		if (page === 1) {
			liste.textContent = '';
			recherche.affiches = 0;
		}
		boutonPlus.hidden = true;
		statut.textContent = texte('chargement');

		var adresse = config.action + (config.action.indexOf('?') === -1 ? '?' : '&') +
			'q=' + encodeURIComponent(q) + '&page=' + page;
		fetch(adresse, { credentials: 'same-origin', headers: { Accept: 'application/json' } })
			.then(function (reponse) {
				return reponse.json().then(function (donnees) {
					if (!reponse.ok || donnees.erreur) {
						throw new Error(donnees.erreur || String(reponse.status));
					}
					return donnees;
				});
			})
			.then(function (donnees) {
				if (demande !== numero) {
					return;
				}
				afficher(donnees);
			})
			.catch(function () {
				if (demande === numero) {
					statut.textContent = texte('erreur');
				}
			});
	}

	function afficher(donnees) {
		recherche.total = donnees.total || 0;
		(donnees.parcours || []).forEach(function (parcours) {
			liste.appendChild(resultat(parcours));
			recherche.affiches++;
		});
		if (recherche.total === 0) {
			statut.textContent = texte('aucun');
		} else {
			statut.textContent = (recherche.total === 1 ? texte('resultat') : texte('resultats')).replace('@nb@', recherche.total);
		}
		boutonPlus.hidden = recherche.affiches >= recherche.total;
	}

	function resultat(parcours) {
		var item = element('li', 'pegaselab-recherche__parcours');

		var media = element('div', 'pegaselab-recherche__media');
		if (parcours.image) {
			var image = element('img');
			image.src = parcours.image;
			image.alt = '';
			image.loading = 'lazy';
			image.addEventListener('error', function () {
				image.remove();
			});
			media.appendChild(image);
		}
		item.appendChild(media);

		var corps = element('div', 'pegaselab-recherche__corps');
		corps.appendChild(element('p', 'pegaselab-recherche__type', parcours.type));
		corps.appendChild(element('p', 'pegaselab-recherche__nom', parcours.nom));
		var details = [];
		if (parcours.auteur) {
			details.push(texte('auteur') + ' ' + parcours.auteur);
		}
		if (parcours.niveaux) {
			details.push(texte('niveaux') + ' ' + parcours.niveaux);
		}
		if (details.length) {
			corps.appendChild(element('p', 'pegaselab-recherche__details', details.join(' · ')));
		}
		if (parcours.description) {
			corps.appendChild(element('p', 'pegaselab-recherche__description', parcours.description));
		}

		var actions = element('div', 'pegaselab-recherche__actions');
		var inserer = element('button', 'pegaselab-recherche__inserer', texte('inserer'));
		inserer.type = 'button';
		inserer.addEventListener('click', function () {
			insererModele(parcours.modele);
		});
		actions.appendChild(inserer);
		actions.appendChild(element('code', 'pegaselab-recherche__modele', parcours.modele));
		if (parcours.catalogue) {
			var lien = element('a', 'pegaselab-recherche__catalogue', texte('voir_catalogue'));
			lien.href = parcours.catalogue;
			lien.target = '_blank';
			lien.rel = 'noopener';
			actions.appendChild(lien);
		}
		corps.appendChild(actions);
		item.appendChild(corps);

		return item;
	}

	/** Modèle inséré après la sélection (ou au curseur), sur une ligne à part */
	function insererModele(modele) {
		fenetre.close();
		if (!zoneTexte) {
			return;
		}
		var valeur = zoneTexte.value;
		var position = typeof positionInsertion === 'number' ? positionInsertion : zoneTexte.selectionEnd;
		position = Math.max(0, Math.min(typeof position === 'number' ? position : valeur.length, valeur.length));
		var avant = valeur.slice(0, position);
		var apres = valeur.slice(position);
		var insertion = (avant === '' || /\n\n$/.test(avant) ? '' : (/\n$/.test(avant) ? '\n' : '\n\n')) +
			modele + (apres === '' || /^\n\n/.test(apres) ? '' : (/^\n/.test(apres) ? '\n' : '\n\n'));
		zoneTexte.focus();
		zoneTexte.setRangeText(insertion, position, position, 'end');
		// signale la modification (formulaires de SPIP, prévisualisation)
		['input', 'change', 'keyup'].forEach(function (nom) {
			zoneTexte.dispatchEvent(new Event(nom, { bubbles: true }));
		});
	}

	window.pegaselab_ouvrir_recherche = function (textarea, position) {
		zoneTexte = textarea || null;
		positionInsertion = typeof position === 'number' && !isNaN(position) ? position : null;
		config = window.pegaselab_recherche_config || config;
		if (!config.action) {
			return;
		}
		if (!fenetre) {
			creerFenetre();
		}
		if (!fenetre.open) {
			fenetre.showModal();
		}
		champ.focus();
		if (!liste.childNodes.length) {
			lancer('', 1);
		}
	};
})();
