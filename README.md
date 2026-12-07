<div align="center">

# 🧩 Noa_chid's XMB

**Site de recherche et de téléchargement de mods.**

![Statut](https://img.shields.io/badge/cr%C3%A9er-en%202022-green)
![Statut](https://img.shields.io/badge/statut-en%20cours%20de%20publication%20sur%20Github-orange)
![Interface](https://img.shields.io/badge/interface-responsive-278B73)

![Capture version web](image.webp)

</div>

---

## Sommaire

- [Pourquoi ce projet ?](#pourquoi-ce-projet-)
- [Fonctionnalités](#fonctionnalités)
- [Stack technique](#stack-technique)
- [Démarrage rapide](#démarrage-rapide)
- [Utilisation](#utilisation)
- [Structure du projet](#structure-du-projet)
- [URLs et publication](#urls-et-publication)
- [Auteur et licences](#auteur-et-licences)

## Pourquoi ce projet ?

Noa_chid’s XMB réunit une communauté de moddeurs débutants autour d’une passion partagée par des milliers de personnes à travers le monde. C’est cette même passion qui anime le développeur à l’origine du projet.

## Fonctionnalités

- Pages d'accueil et de contenus dédiées à PS3, PS4, Xbox 360 et Nintendo 3DS XL.
- Recherche de mods, logiciels et outils depuis la barre de navigation.
- Pages de partenaires, documents juridiques, ressources de téléchargement et pages d'erreur.
- Interface responsive, menu de navigation, réglage de thème et chargement différé des images.
- Anciennes URL conservées par le routeur et les règles Apache.

## Stack technique

| Partie | Technologies et rôle |
| --- | --- |
| Serveur | PHP 8.2; routeur frontal, contrôleurs et modèles sans framework ni Composer. |
| Pages | Les 104 routes PHP `CONSOLE/content/` sont générées depuis des tableaux PHP. Des boucles rendent les options, cartes `.bder` et entrées de scripts. |
| Styles | CSS; règles `@media` isolées sous `responsive/`, blocs de base sous `parts/`; les feuilles d'entrée les importent dans l'ordre d'origine. |
| Interactions | JavaScript; recherche, navigation, thème et chargement différé. |
| Bibliothèques | Lozad (dépendance npm déjà présente, servie localement); Font Awesome et Suez One restent chargés depuis leurs fournisseurs existants. |
| Publication | Apache avec `.htaccess`, ou serveur PHP intégré pour le développement local. |

Une connexion Internet est nécessaire pour les polices, icônes et intégrations externes déjà utilisées par le site.

Les dossiers PHP `content/` de PS3, PS4, Xbox 360 et 3DS XL sont vides : leurs 104 routes sont générées depuis `resources/data/content-pages.php` par le contrôleur de console. Les cartes `.bder` de 106 pages sont regroupées dans `resources/data/bder.php` (660 cartes) et rendues avec une boucle commune. Les options, liens, compteurs, titres et logos sont également stockés sous forme de tableaux PHP. Les six blocs de scripts PS3 sont définis dans `resources/data/scripts.php` et affichés en boucle. Les anciennes URL `/{CONSOLE}/content/{slug}.php` restent actives.

## Démarrage rapide

### Prérequis

- Windows et XAMPP, ou une installation PHP 8.2 équivalente.
- Visual Studio Code et un navigateur récent.

### Lancer le site

Depuis la racine du dépôt, lancez le serveur PHP en pointant vers le dossier public et son routeur :

```powershell
& "C:\xampp\php\php.exe" -S localhost:8000 -t public public/index.php
```

Le dernier argument `public/index.php` est necessaire : il route les anciennes URL de consoles et leurs pages `content/`. Sans lui, le serveur integre cherche ces URL directement sous `public/` et repond 404.

Ouvrez ensuite [http://localhost:8000/](http://localhost:8000/). Le routeur sert les fichiers statiques de `public/`, les pages `/{CONSOLE}/content/{slug}.php` via le générateur du contrôleur de console et les autres vues PHP historiques depuis `resources/views/legacy/`.

Avant la migration, la commande de référence était :

```powershell
php -S localhost:8000 -t .
```

Les selectbars, les 86 cartes `.cache` et leur comportement JavaScript pour PS3, PS4, X360 et 32DSXL sont definis dans `resources/data/console-cache.php`, puis rendus par les composants et le script `public/db/js/console-cache.js`.

## Utilisation

La barre de recherche interroge le site en `GET` avec le paramètre `search` et retourne des résultats JSON. Les liens de navigation, téléchargements et formulaires continuent d'utiliser les URL publiques existantes.

## Structure du projet

```text
.
├── public/                           # Racine web, fichiers statiques et index du routeur
│   ├── index.php                     # Point d'entrée du serveur PHP intégré
│   ├── .htaccess                     # Redirections, erreurs et réécriture Apache
│   ├── db/                           # CSS, JavaScript, images et polices locales
│   │   ├── css/parts/                # Blocs de base importés en séquence
│   │   └── css/responsive/           # Blocs @media extraits et importés en séquence
│   ├── PS3/, PS4/, X360/, 32DSXL/    # Ressources et pages HTML publiques
│   ├── docs/, partners/, error/      # Documents, partenaires et pages d'erreur
│   ├── sitemap.xml
│   └── robots.txt
├── src/
│   ├── Router/                       # Résolution des URL et redirections
│   ├── Controllers/                  # Accueil, générateur de pages console et recherche
│   ├── Models/                       # Catalogue et recherche de contenus
│   ├── Views/components/             # Navigation partagée et widget Discord du pied de page
│   ├── Views/content/                # Six modèles communs des pages générées
│   ├── Support/Paths.php             # Résolution centralisée des chemins et URL
│   └── bootstrap.php
├── resources/data/
│   ├── bder.php                      # 660 cartes .bder associées à 106 pages
│   ├── content-pages.php             # Données des 104 routes content console
│   ├── console-cache.php             # Options et vignettes des quatre consoles
│   └── scripts.php                   # Six entrées de scripts PS3
├── resources/views/legacy/           # Vues PHP historiques hors content console
├── src/Models/BderCatalog.php        # Accès aux cartes centralisées et compte de titres
├── src/Models/ContentPageCatalog.php # Données des pages utilisant un modèle partagé
├── agents.refactorisation/           # Exemples de README fournis
├── .wpc/                             # Ressources historiques conservées à la racine
├── LICENSE                           # Licence MIT du dépôt
├── LICENSE.md                        # Conditions propres aux copies du site
└── README.md
```

Les dossiers `.wpc/` et `agents.refactorisation/` restent à la racine et ne font pas partie de la racine web.

Le compte rendu de migration et les résultats des parcours sont disponibles dans [rapport-refactorisation.md](rapport-refactorisation.md).

## URLs et publication

Les chemins publics tels que `/PS3/index.php`, `/PS3/content/gtav.php` et `/app/content/mobile.php` sont résolus vers leurs vues ou fichiers statiques correspondants. Pour Apache, configurez le document root sur `public/` et activez `mod_rewrite` pour appliquer `.htaccess`.

## Auteur et licences

Projet créé par **Noa_chid** alias RIBOTE--MORAL Noa : [Portfolio](https://www.noaribote.fr) · [GitHub](https://github.com/noaribote) · [LinkedIn](https://www.linkedin.com/in/ribote-noa)


- Le dépôt est distribué sous licence [MIT](LICENSE).
- [LICENSE.md](LICENSE.md) exige de conserver ses mentions sur les copies du site et indique que le site est public et gratuit; la vente du code source est autorisée. Ces conditions restent distinctes de la licence MIT du dépôt.
