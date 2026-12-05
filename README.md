# PégaseLab pour SPIP

Ce plugin affiche, dans un article SPIP, la carte d'un parcours [PégaseLab](https://pegaselab.org) : un parcours
publié au catalogue, ou un parcours dont l'auteur a choisi l'intégration web. Les visiteurs peuvent y jouer sans
quitter le site.

```
<pegase|code=27xwn>
```

- **Compatibilité :** SPIP 4.x et 5.x, PHP 7.4 à 8.4.
- **Licence :** GPL-3.0-or-later.

## Installation

1. Copier le dossier du plugin dans `plugins/pegaselab/`, puis l'activer dans **Configuration > Gestion des plugins**.
   Avec spip-cli : `spip plugins:activer pegaselab`.
2. Le régler si besoin dans **Configuration > PégaseLab**.

## Utilisation

Dans le texte d'un article, écrire le modèle avec le code du parcours.

| Modèle | Effet |
| --- | --- |
| `<pegase\|code=27xwn>` | Carte et bouton « Jouer », selon la configuration |
| `<pegase\|code=27xwn\|jeu=non>` | Carte seule, sans bouton « Jouer » |
| `<pegase\|code=27xwn\|mode=article>` | Le jeu s'ouvre dans l'article, sous la carte |
| `<pegase\|code=27xwn\|mode=pleinecran>` | Le jeu s'ouvre en plein écran |
| `<pegase\|code=27xwn\|mode=onglet>` | Le jeu s'ouvre dans un nouvel onglet |
| `<pegase\|code=27xwn\|hauteur=700>` | Hauteur de départ du jeu, en pixels (de 300 à 2000) |

**Trouver le code d'un parcours :**
- dans la barre d'outils du texte (Porte-plume), le bouton **PégaseLab** ouvre une recherche dans le catalogue. Le
  bouton « Insérer » d'un résultat ajoute le modèle dans le texte, à la position du curseur ;
- sur la fiche du catalogue PégaseLab, le bouton « Intégrer » donne le modèle à copier ;
- pour un parcours qui n'est pas au catalogue, son auteur donne le modèle : il s'affiche dans l'onglet **Diffusion** de
  l'éditeur, une fois la case **« Intégration web »** cochée.

**Quels parcours peut-on intégrer ?** Un parcours en ligne, si son auteur l'a mis **au catalogue** ou a coché
**« Intégration web »** dans l'onglet Diffusion : jeu de piste, escape game, ExpressLab, visite guidée, et les parcours
des extensions qui le proposent (codes `ext-…`, comme Escape Place ou Diaporama). L'intégration est libre et gratuite.
Un parcours inconnu, hors ligne, ou dont l'auteur ne propose plus l'intégration n'est pas affiché :
- les visiteurs voient « Ce parcours n'est pas disponible pour l'instant » ;
- dans l'espace privé, les rédacteurs voient aussi la raison.

## Personnaliser la carte

On peut personnaliser la carte à trois niveaux, du plus simple au plus complet.

### 1. La page de configuration

Dans **Configuration > PégaseLab**, on règle :
- l'adresse du portail ;
- le mode de jeu par défaut et la hauteur du jeu ;
- la couleur principale, la couleur du texte des boutons et l'arrondi des angles ;
- les éléments affichés : image, description, auteur, niveaux, disciplines, licence, QR code et lien vers le catalogue
  (seulement pour un parcours au catalogue).

### 2. Les variables CSS

Dans la feuille de style du site :

```css
.pegaselab-carte {
	--pegaselab-accent: #c0392b;        /* couleur principale */
	--pegaselab-accent-texte: #ffffff;  /* texte des boutons */
	--pegaselab-fond: #fffaf0;
	--pegaselab-texte: #222;
	--pegaselab-discret: #666;
	--pegaselab-bordure: #e5d9c3;
	--pegaselab-arrondi: 4px;
	--pegaselab-ombre: none;
	--pegaselab-largeur-image: 180px;
}
```

Une couleur ou un arrondi changés dans la page de configuration sont posés sur la carte elle-même (attribut `style`),
et l'emportent sur ces variables. Tant qu'ils gardent leur valeur par défaut, ce sont les variables de la feuille de
style du site qui s'appliquent.

### 3. Le gabarit

Copier `modeles/pegase_carte.html` du plugin dans `squelettes/modeles/pegase_carte.html`, puis le modifier : SPIP
utilisera cette copie.

La fiche du parcours se lit ainsi :

```
#SET{fiche, #ENV{code}|pegaselab_fiche}
[(#GET{fiche}|table_valeur{nom}|entites_html)]
```

Les textes de la fiche viennent du portail. Il faut toujours les passer par `|entites_html` (dans le texte) ou
`|attribut_html` (dans un attribut), et les adresses par `|pegaselab_lien`.

**Contenu de la fiche (format v1)**

| Champ | Contenu |
| --- | --- |
| `code`, `nom`, `langue` | Code, nom et langue du parcours |
| `activite` | `{code, nom}` : jeu de piste, escape game… |
| `description`, `auteur` | Textes bruts, sans balises |
| `datePublication` | `AAAA-MM-JJ`, ou `null` |
| `image` | Adresse de l'image, ou `null`. Le filtre `\|pegaselab_image_locale` en fait une copie locale. |
| `categories`, `niveaux`, `classes` | Listes de `{id, libelle}`. Le filtre `\|pegaselab_libelles{categorie}` (ou `{niveau}`, `{classe}`) les traduit. |
| `motsCles` | Liste de mots-clés |
| `licence` | `{id, libelle, texte}`, ou `null` |
| `jouableEnIframe` | Toujours `true` pour l'instant |
| `liens` | `{jouer, catalogue, qrcode, lecteur}` |
| `erreur` | Présent seulement en cas d'erreur : `code`, `absent` ou `reseau` |

**Filtres utiles**
- `|pegaselab_url_jouer` : adresse du jeu.
- `|pegaselab_mode{#ENV{jeu}}` : mode de jeu.
- `|pegaselab_hauteur` : hauteur du jeu.
- `|pegaselab_style` : variables CSS tirées de la configuration.
- `|pegaselab_afficher` : vrai si un élément est à afficher, d'après la configuration.

**Jouer dans l'article.** Le script du plugin fait fonctionner tout lien qui porte
`data-pegaselab-jouer="article"` (ou `"pleinecran"`), à condition que la même carte (`[data-pegaselab-carte]`)
contienne une zone `[data-pegaselab-zone]`. Le script y crée l'iframe du jeu au clic, puis ajuste sa hauteur à celle
qu'envoie le jeu. Sans script, ce lien ouvre simplement le jeu dans un nouvel onglet.

## Vie privée et cache

- **La carte est construite par le serveur du site.** La fiche est lue sur le portail, puis gardée une heure dans
  `tmp/cache/pegaselab/`. L'image est copiée dans `IMG/distant/`. Afficher la carte ne fait donc pas contacter le
  portail par les visiteurs.
- **Le portail n'est contacté par le visiteur que s'il lance le jeu :** l'iframe n'est créée qu'au clic sur « Jouer ».
  Le portail compte alors la partie à part, avec le domaine du site, jamais l'adresse de la page. Cela permet à
  l'auteur du parcours de voir sur quels sites son parcours est joué.
- **Si le portail ne répond pas,** la dernière fiche connue continue de servir.
- **Constantes à définir dans `config/mes_options.php`, si besoin :**
  - `_PEGASELAB_PORTAIL` : portail par défaut ;
  - `_PEGASELAB_CACHE` : durée de cache d'une fiche, en secondes (3600 par défaut) ;
  - `_PEGASELAB_CACHE_ABSENT` : durée de cache d'un parcours absent, c'est-à-dire non intégrable (300 par défaut).

## Pour les développeurs

La recherche de l'espace privé passe par le serveur du site : `spip.php?action=pegaselab_rechercher&q=…&page=…`
renvoie du JSON, réservé aux personnes qui ont accès à l'espace privé. Elle interroge
`<portail>/api/integration/v1/parcours?q=…`.

Le contrat du portail (fiche JSON, page de jeu `/integrer/{code}`, message de hauteur `pegaselab:hauteur`) est décrit
dans `docs/INTEGRATION-API.md`, dans le dépôt de PégaseLab.
