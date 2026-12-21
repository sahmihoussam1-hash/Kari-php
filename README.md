# Kraya : application web de gestion de location de voitures

Application web en **PHP procédural** connectée à **MySQL via PDO** pour l'agence de location Kraya (Nador). Elle permet de gérer les clients, les véhicules, les réservations, les paiements et les entretiens, de façon sécurisée (requêtes préparées, protection XSS).

> Projet individuel (Brief PHP), suite du brief SQL Kraya. Données fictives uniquement.

## 1. Environnement

| Élément | Version |
|---|---|
| Système | Windows 11 |
| Serveur local | XAMPP |
| PHP | 8.6.0 |
| Serveur web | Apache 2.4.72 |
| Base de données | MariaDB 10.11.20 (fournie par XAMPP, compatible MySQL) |
| Éditeur | Visual Studio Code |
| Versionnement | Git et GitHub |

## 2. Installation et lancement

1. Placer le projet dans `C:\xampp\htdocs\kraya-php`.
2. Démarrer **Apache** et **MySQL** dans le panneau de contrôle XAMPP.
3. Créer la base et les tables :

```powershell
C:\xampp\mysql\bin\mysql.exe -u root -e "source sql/schema.sql"
```

4. Ouvrir `http://localhost/kraya-php/` dans le navigateur.

## 3. Architecture

```
kraya-php/
├── config/db.php        connexion PDO et fonctions communes
├── sql/schema.sql       création de la base et des tables
├── includes/            parties communes des pages (en-tête, pied de page)
├── clients/             pages du CRUD clients
├── vehicules/           pages du CRUD véhicules
├── reservations/        pages du CRUD réservations
├── paiements/           pages des paiements
├── entretiens/          pages des entretiens
├── docs/captures/       captures d'écran du README
├── index.php            page d'accueil
└── README.md
```

## 4. Règles de format

- Dates au format `AAAA-MM-JJ`.
- Montants en **centimes**, sous forme d'entiers.
- Immatriculations : `12345-A-6`. Téléphones : `06XXXXXXXX`.
- Statuts d'une réservation : `enattente`, `confirmee`, `encours`, `terminee`, `annulee`.

## 5. US-01 : connexion PDO et structure

### Ce qui a été fait

Le fichier `config/db.php` centralise la connexion à la base. Toutes les pages l'incluent avec `require_once`, ce qui évite de répéter les identifiants.

| Élément | Rôle |
|---|---|
| Constantes `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` | Paramètres de connexion, modifiables à un seul endroit |
| `db()` | Retourne la connexion PDO, créée une seule fois (variable `static`) |
| `redirect($url)` | Redirige vers une autre page, puis arrête le script |
| `e($valeur)` | Applique `htmlspecialchars` pour neutraliser le XSS à l'affichage |

### Choix techniques

- **`PDO::ERRMODE_EXCEPTION`** : une erreur SQL lance une exception, que l'on peut attraper avec `try / catch` au lieu de la laisser passer en silence.
- **`PDO::FETCH_ASSOC`** : les résultats sont des tableaux associatifs (`$ligne['nom']`), plus lisibles.
- **`PDO::ATTR_EMULATE_PREPARES => false`** : les requêtes préparées sont exécutées par MySQL lui-même, ce qui renforce la protection contre l'injection SQL.
- **`charset=utf8mb4`** : les accents et les caractères spéciaux sont enregistrés correctement.
- **Connexion unique** (`static`) : une seule connexion est ouverte par page, quel que soit le nombre d'appels à `db()`.
- **Message d'erreur générique** : en cas d'échec de connexion, le détail technique va dans le journal d'erreurs (`error_log`) et l'utilisateur voit seulement un message neutre, sans identifiants.

### Jeu d'essai et cas d'erreur provoqué

**Connexion réussie** : la page d'accueil interroge la table `client` et affiche le nombre de clients.

![Connexion réussie](docs/captures/us01_connexion_ok.png)

**Erreur provoquée** : avec un mot de passe MySQL erroné (`DB_PASS = 'mauvais'`), l'application affiche un message générique. Aucune page blanche, aucun identifiant ni message PDO n'est visible.

![Erreur de connexion](docs/captures/us01_erreur_connexion.png)

## 6. US-02 : CRUD clients et véhicules

*À venir.*

## 7. US-03 : CRUD réservations

*À venir.*

## 8. US-04 : paiements et entretiens

*À venir.*

## 9. US-05 : sécurité et gestion des erreurs

*À venir.*

## 10. Difficultés rencontrées

- **Deux installations de XAMPP** (`C:\xampp` et `C:\Desktop`) lançaient chacune leur Apache et leur MySQL sur les mêmes ports (80 et 3306). Résolution : identifier le programme qui occupait le port avec `Get-NetTCPConnection`, arrêter les anciens processus, puis n'utiliser que le panneau de `C:\xampp`.
- **Un service MySQL 8.4 installé avant XAMPP** occupait aussi le port 3306. Résolution : l'arrêter et le passer en démarrage manuel.
- **Deux copies du dépôt** sur le PC : le travail se fait uniquement dans `C:\xampp\htdocs\kraya-php`, seul dossier servi par Apache.