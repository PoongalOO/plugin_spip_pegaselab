# PégaseLab : intégrer des parcours pédagogiques dans vos articles

**Le plugin PégaseLab affiche dans un article la carte d'un parcours [PégaseLab](https://pegaselab.org), et
permet à vos visiteurs d'y jouer sans quitter votre site.** Un raccourci suffit : `<pegase|code=27xwn>`.

- **Plugin :** PégaseLab, préfixe `pegaselab`
- **Version :** 1.1.1, en test
- **Compatibilité :** SPIP 4.0 à 5.x, PHP 7.4 à 8.4
- **Licence :** GPL 3
- **Auteur :** Poongaloo
- **Sources :** [github.com/PoongalOO/plugin_spip_pegaselab](https://github.com/PoongalOO/plugin_spip_pegaselab)

---

## PégaseLab, qu'est-ce que c'est ?

[PégaseLab](https://pegaselab.org) est une plateforme de création de parcours pédagogiques et culturels : jeux de
piste, escape games, visites guidées… Enseignants, médiateurs et associations y créent leurs parcours. Ils peuvent les
publier dans un **catalogue public**, où chacun peut les retrouver, ou seulement proposer de les **intégrer dans
d'autres sites**.

On joue à ces parcours dans un navigateur, ou dans l'application mobile PégaseLab, qui fonctionne aussi sans réseau.

Ce plugin fait le lien entre ces parcours et votre site SPIP. Il sert par exemple :
- à un collège qui présente sur son site le jeu de piste créé par une classe ;
- à un musée qui propose sa visite ludique dans la page d'une exposition ;
- à une médiathèque qui rassemble les parcours de son territoire dans une rubrique.

## Ce que fait le plugin

![Carte d'un parcours dans un article](carte.png)

Dans un article, le raccourci `<pegase|code=…>` affiche une **carte** du parcours :
- son image, son type (jeu de piste, escape game…) et son titre ;
- les niveaux scolaires, l'auteur, la description et les disciplines ;
- un bouton **« Jouer »** ;
- un lien **« Voir au catalogue »**, pour un parcours au catalogue ;
- un **QR code** pour ajouter le parcours dans l'application PégaseLab ;
- la licence de diffusion choisie par l'auteur, et le code du parcours.

Au clic sur « Jouer », le parcours s'ouvre **dans l'article, sous la carte**. La hauteur du jeu s'ajuste toute seule à
son contenu. Il peut aussi s'ouvrir en plein écran ou dans un nouvel onglet.

## Installation

Le plugin s'installe comme tous les plugins SPIP :

1. Télécharger l'archive, puis la décompresser dans le dossier `plugins/` du site. Avec spip-cli :
   `spip plugins:activer pegaselab`.
2. Activer **PégaseLab** dans **Configuration > Gestion des plugins**.
3. C'est tout : les réglages par défaut conviennent pour la plupart des sites.

Il ne demande aucun autre plugin. Le bouton de la barre d'outils utilise le Porte-plume, livré avec SPIP.

## Utilisation dans un article

### Trouver le code d'un parcours

Chaque parcours a un **code** : quelques chiffres et lettres, par exemple `27xwn`. Deux façons de
l'obtenir :
- **Depuis l'article :** dans la barre d'outils du texte, le bouton **PégaseLab** ouvre une recherche dans le catalogue,
  par nom, auteur, mot-clé ou code. Chaque résultat montre l'image, le type, l'auteur, les niveaux et la description du
  parcours. Le bouton **« Insérer »** ajoute le raccourci dans le texte, à la position du curseur.
- **Depuis le catalogue :** sur la fiche du parcours dans le [catalogue PégaseLab](https://pegaselab.org/catalogue/), le
  bouton **« Intégrer »** donne le raccourci à copier.
- **Depuis l'auteur :** pour un parcours qui n'est pas au catalogue, l'auteur trouve le raccourci dans l'onglet
  **Diffusion** de son éditeur, une fois la case **« Intégration web »** cochée. La recherche du bouton PégaseLab, elle,
  ne montre que les parcours du catalogue.

> **Quels parcours peut-on intégrer ?** Un parcours en ligne, si son auteur l'a mis **au catalogue** ou a coché
> **« Intégration web »** dans l'onglet Diffusion : c'est son accord pour que le parcours soit diffusé dans d'autres
> sites. Jeux de piste, escape games, ExpressLab, visites guidées, et parcours des extensions qui le proposent (codes
> `ext-…`, comme Escape Place ou Diaporama). L'intégration est libre et gratuite.

### Le raccourci

Dans le texte de l'article :

```
<pegase|code=27xwn>
```

Des paramètres facultatifs s'ajoutent après une barre verticale :

| Raccourci | Effet |
| --- | --- |
| `<pegase\|code=27xwn>` | Carte et bouton « Jouer », selon la configuration |
| `<pegase\|code=27xwn\|jeu=non>` | Carte seule, sans bouton « Jouer » |
| `<pegase\|code=27xwn\|mode=article>` | Le jeu s'ouvre dans l'article, sous la carte |
| `<pegase\|code=27xwn\|mode=pleinecran>` | Le jeu s'ouvre en plein écran |
| `<pegase\|code=27xwn\|mode=onglet>` | Le jeu s'ouvre dans un nouvel onglet |
| `<pegase\|code=27xwn\|hauteur=700>` | Hauteur de départ du jeu, en pixels (de 300 à 2000) |

Les paramètres se combinent, par exemple `<pegase|code=27xwn|mode=pleinecran|hauteur=800>`.

On peut placer plusieurs parcours dans le même article.

### Si le parcours ne s'affiche pas

- **Pour les visiteurs,** une carte qui ne peut pas s'afficher est remplacée par une simple phrase : « Ce parcours
  n'est pas disponible pour l'instant ».
- **Dans l'espace privé,** le rédacteur voit la raison :
  - **code invalide :** une faute de frappe dans le raccourci ;
  - **parcours non intégrable :** code inconnu, parcours hors ligne, ou son auteur ne propose plus de l'intégrer ;
  - **portail injoignable :** PégaseLab ne répond pas pour l'instant. La carte réapparaîtra d'elle-même.

## Configuration

![Page de configuration](configuration.png)

La page **Configuration > PégaseLab** règle :

- **l'adresse du portail :** à laisser vide pour pegaselab.org ;
- **le mode de jeu par défaut :** dans l'article, en plein écran ou dans un nouvel onglet. Un article peut en choisir
  un autre avec `mode=…` ;
- **la hauteur de départ du jeu ;**
- **l'apparence de la carte :** couleur principale, couleur du texte des boutons, arrondi des angles ;
- **les éléments affichés :** image, description, auteur, niveaux, disciplines, licence, QR code, lien vers le
  catalogue.

## Personnaliser la carte

La carte s'adapte au style de votre site, à trois niveaux.

### 1. Les réglages

Couleurs, arrondi et éléments affichés se règlent dans la page de configuration, sans toucher au code.

### 2. Les variables CSS

Le plugin déclare des variables CSS, qu'on peut redéfinir dans la feuille de style du site :

```css
.pegaselab-carte {
	--pegaselab-accent: #c0392b;        /* couleur principale : bouton, liens, type du parcours */
	--pegaselab-accent-texte: #ffffff;  /* texte des boutons */
	--pegaselab-fond: #fffaf0;          /* fond de la carte */
	--pegaselab-texte: #222;            /* texte */
	--pegaselab-discret: #666;          /* libellés secondaires */
	--pegaselab-bordure: #e5d9c3;       /* bordure */
	--pegaselab-arrondi: 4px;           /* arrondi des angles */
	--pegaselab-ombre: none;            /* ombre portée */
	--pegaselab-largeur-image: 180px;   /* largeur de l'image sur grand écran */
}
```

Une couleur ou un arrondi modifiés dans la page de configuration l'emportent sur ces variables. Tant qu'ils gardent
leur valeur par défaut, ce sont les variables de votre feuille de style qui s'appliquent.

### 3. Le squelette de la carte

Pour une carte entièrement à votre goût, copiez le fichier `modeles/pegase_carte.html` du plugin dans le dossier
`squelettes/modeles/` de votre site, puis modifiez la copie. C'est le mécanisme habituel de surcharge de SPIP : votre
version remplace celle du plugin.

Dans ce squelette, la fiche du parcours se lit avec le filtre `pegaselab_fiche` :

```
#SET{fiche, #ENV{code}|pegaselab_fiche}
<h3>[(#GET{fiche}|table_valeur{nom}|entites_html)]</h3>
<p>[(#GET{fiche}|table_valeur{description}|entites_html)]</p>
<a href="[(#ENV{code}|pegaselab_url_jouer)]">Jouer</a>
```

La fiche contient :

| Champ | Contenu |
| --- | --- |
| `code`, `nom`, `langue` | Code, nom et langue du parcours |
| `activite` | Type de parcours : `{code, nom}` |
| `description`, `auteur` | Textes, sans balises |
| `datePublication` | Date de publication, `AAAA-MM-JJ` |
| `image` | Adresse de l'image. Le filtre `pegaselab_image_locale` en fait une copie locale. |
| `categories`, `niveaux`, `classes` | Disciplines, niveaux et classes. Le filtre `pegaselab_libelles` les traduit. |
| `motsCles` | Mots-clés |
| `licence` | Licence de diffusion : `{id, libelle, texte}` |
| `liens` | Adresses `jouer`, `catalogue`, `qrcode` et `lecteur` |

> **Sécurité :** les textes de la fiche viennent de PégaseLab. Passez-les toujours par `|entites_html` (dans le texte)
> ou `|attribut_html` (dans un attribut).

**Pour garder le jeu dans l'article** avec votre propre squelette :
- le bouton porte `data-pegaselab-jouer="article"` ;
- la carte (`data-pegaselab-carte`) contient une zone vide `data-pegaselab-zone hidden`.

Le script du plugin y ouvre le jeu au clic. Le squelette fourni par le plugin sert d'exemple complet.

## Vie privée et performances

Le plugin a été pensé pour ménager vos visiteurs et votre serveur.

- **La carte est construite par votre serveur.**
  - Le plugin lit la fiche du parcours sur PégaseLab, puis la garde une heure en cache, dans `tmp/cache/pegaselab/`.
  - L'image est copiée dans `IMG/distant/`.
  - Afficher la carte ne fait donc **pas** contacter PégaseLab par vos visiteurs.
- **PégaseLab n'est contacté par le visiteur que s'il clique sur « Jouer »,** quand le jeu se charge.
- **Statistiques de l'auteur :** PégaseLab compte les parties lancées depuis votre site, avec le seul **nom de domaine**
  de votre site, jamais l'adresse de la page. L'auteur du parcours voit ainsi sur quels sites son parcours est joué.
  Ces parties sont comptées à part des autres statistiques du catalogue.
- **Si PégaseLab ne répond pas,** la dernière fiche connue continue de servir : vos articles ne se vident pas.
- **Aucun cookie** n'est déposé par la carte.

Les durées de cache se règlent dans `config/mes_options.php` :

```php
define('_PEGASELAB_CACHE', 3600);        // fiche d'un parcours, en secondes
define('_PEGASELAB_CACHE_ABSENT', 300);  // parcours non intégrable, en secondes
```

## Accessibilité

- Le bouton « Jouer » est un vrai lien. Sans JavaScript, il ouvre le jeu dans un nouvel onglet.
- Ouvert dans l'article, le jeu reçoit le focus. Le bouton devient « Fermer le jeu » et indique son état
  (`aria-expanded`).
- L'iframe du jeu porte un titre : le nom du parcours.
- La carte s'adapte aux petits écrans : l'image passe au-dessus du texte.

## Langues

Le plugin est traduit en **français** et en **anglais**. Dans un article en anglais, les libellés de la carte, ainsi
que les disciplines et les niveaux scolaires, sont traduits.

## Questions fréquentes

**Puis-je intégrer un parcours qui n'est pas au catalogue ?**
Oui, si son auteur a coché « Intégration web » dans l'onglet Diffusion de son parcours en ligne. Demandez-lui le
raccourci : il s'affiche à cet endroit.

**Le parcours a été modifié par son auteur : ma carte est-elle à jour ?**
La fiche est relue au plus tard une heure après la modification, puis la carte se met à jour au prochain recalcul de
la page. Le jeu, lui, est toujours la dernière version publiée.

**Que se passe-t-il si l'auteur retire son parcours du catalogue, ou ne propose plus de l'intégrer ?**
La carte est remplacée par « Ce parcours n’est pas disponible pour l’instant », au plus tard une heure après. Un jeu lancé depuis votre site affiche aussitôt
« Ce parcours n'est plus disponible ».

**Le jeu de piste utilise la géolocalisation ou l'appareil photo : est-ce que ça marche dans l'article ?**
L'iframe du jeu autorise la géolocalisation, l'appareil photo et le plein écran. Le navigateur demande l'accord du
visiteur, comme sur PégaseLab. Pour jouer sur le terrain, l'application mobile PégaseLab reste le plus confortable :
c'est à cela que sert le QR code de la carte.

**Puis-je utiliser un autre portail que pegaselab.org ?**
Oui. Indiquez son adresse dans la configuration, si votre établissement dispose de sa propre installation de PégaseLab.

## Feuille de route

- **Fait en 1.1.0 :** le bouton PégaseLab de la barre d'outils, avec la recherche dans le catalogue ; le bouton
  « Intégrer » sur la fiche du catalogue PégaseLab.
- **Fait en 1.1.1 :** les parcours hors catalogue dont l'auteur a choisi l'intégration web, et ceux des extensions.
- **Sur le même principe :** le plugin PégaseLab pour WordPress et le filtre PégaseLab pour Moodle.

Vos retours sont les bienvenus sur le [dépôt du plugin](https://github.com/PoongalOO/plugin_spip_pegaselab).
