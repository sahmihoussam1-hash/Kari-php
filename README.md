 Kraya : application web de gestion de location de voitures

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

### Import de la base
Depuis la racine du projet :

             C:/xampp/mysql/bin/mysql.exe -u root -e "source sql/schema.sql"
            C:/xampp/mysql/bin/mysql.exe -u root --default-character-set=utf8mb4 -e "source sql/seed.sql"

            `schema.sql` crée la base `kraya` et ses 5 tables, `seed.sql` la remplit avec un jeu d'essai, `kraya_export.sql` est un export complet de la base.
            Le style utilise Tailwind via CDN : une connexion Internet est nécessaire pour l'affichage.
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

## 10. Choix techniques

- **PHP procédural et PDO** : une instance unique via `db()` (exceptions activées, émulation des requêtes préparées désactivée).
- **Requêtes préparées partout** : aucune variable n'est collée dans le SQL.
- **Affichage sûr** : toute donnée affichée passe par `e()` (`htmlspecialchars`).
- **Montants en centimes entiers** : pas d'erreurs d'arrondi, conversion en DH à l'affichage avec `dh()`.
- **Prix total non stocké** : calculé avec `DATEDIFF(date_fin, date_debut) × prix_jour_applique`, il ne peut pas devenir faux si les dates changent.
- **Prix par jour appliqué** : saisi à la réservation, il garde le prix du jour même si le tarif du véhicule change.
- **Pas de suppression de réservation** : on l'annule avec le statut `annulee`, ce qui protège l'historique et les paiements.
- **Clés étrangères** : `ON DELETE RESTRICT` pour client et véhicule, `ON DELETE CASCADE` pour les paiements d'une réservation.
- **Suppression par formulaire POST** avec confirmation, jamais par un simple lien.
- **Redirection après POST** (`redirect()`) pour éviter le double envoi du formulaire.
- **Erreurs** : message générique pour l'utilisateur, détail dans `error_log`, jamais de message PDO à l'écran.

### Jeu d'essai et cas d'erreur provoqué

**Le fichier `sql/seed.sql`** insère des données fictives : 10 clients, 6 véhicules, 23 réservations, 18 paiements et 9 entretiens. Aucune donnée personnelle réelle n'est utilisée.

**Connexion réussie** : la page d'accueil interroge la table `client` et affiche le nombre de clients.

![Connexion réussie](docs/captures/us01_connexion_ok.png)

**Erreur provoquée** : avec un mot de passe MySQL erroné (`DB_PASS = 'mauvais'`), l'application affiche un message générique. Aucune page blanche, aucun identifiant ni message PDO n'est visible.

![Erreur de connexion](docs/captures/us01_erreur_connexion.png)

## 6. US-02 : CRUD clients et véhicules

### Ce qui a été fait

Pages de gestion des clients et des véhicules : liste, ajout, modification et suppression. Chaque entité a son dossier et ses quatre pages.

| Action | Clients | Véhicules |
|---|---|---|
| Liste | `clients/index.php` | `vehicules/index.php` |
| Ajout | `clients/create.php` | `vehicules/create.php` |
| Modification | `clients/edit.php` | `vehicules/edit.php` |
| Suppression | `clients/delete.php` | `vehicules/delete.php` |

Toutes les pages utilisent `config/db.php` (connexion PDO) et le gabarit commun `includes/header.php` / `includes/footer.php`, qui contient le menu et Tailwind (CDN).

### Règles de validation

La validation est faite **côté serveur** en PHP, avec `filter_var` et des expressions régulières. Le formulaire est réaffiché avec les valeurs saisies et la liste des erreurs en haut.

| Champ | Règle | Outil |
|---|---|---|
| Nom, prénom | 2 à 40 caractères | `mb_strlen` |
| Téléphone | `06XXXXXXXX` | `preg_match('/^06[0-9]{8}$/')` |
| E-mail | Facultatif, format valide | `filter_var(..., FILTER_VALIDATE_EMAIL)` |
| Date du permis | Date réelle `AAAA-MM-JJ` | `preg_match` et `checkdate` |
| Immatriculation | `12345-A-6` | `preg_match('/^[0-9]{5}-[A-Z]-[0-9]$/')` |
| Année | Entier de 1990 à 2026 | `filter_var` avec `min_range` et `max_range` |
| Carburant | Valeur d'une liste fixe | `in_array` |
| Prix par jour | Entier de 20000 à 80000 centimes | `filter_var` avec `min_range` et `max_range` |
| Kilométrage | Entier supérieur ou égal à 0 | `filter_var` avec `min_range` |

Les montants sont saisis **directement en centimes**, comme le demande le brief, et affichés en dirhams dans les listes (`number_format($prix / 100, 2, ',', ' ')`).

### Suppression protégée

Avant de supprimer un client, la page compte ses réservations avec une requête `SELECT COUNT(*)` préparée. Pour un véhicule, elle compte ses réservations **et** ses entretiens. Si le compte est supérieur à 0, la suppression est refusée avec un message clair, sans plantage. La clé étrangère `ON DELETE RESTRICT` de la base constitue une seconde protection si le code était contourné.

Le bouton Supprimer envoie un formulaire en **POST** (et non un lien), avec une confirmation dans le navigateur : une suppression ne peut donc pas être déclenchée par une simple adresse.

### Sécurité

- Toutes les requêtes utilisent `prepare()` et `execute()` avec des paramètres nommés (`:nom`, `:id`...). Aucune variable n'est concaténée dans le SQL.
- Tout ce qui est affiché passe par `e()` (`htmlspecialchars`).
- L'identifiant reçu dans l'adresse ou dans le formulaire est vérifié avec `filter_var(..., FILTER_VALIDATE_INT)`.
- Une violation de contrainte d'unicité (téléphone ou immatriculation déjà utilisé) est détectée avec le code SQLSTATE `23000` et transformée en message clair. Toute autre erreur est écrite dans le journal et l'utilisateur voit un message générique.

### Jeu d'essai et cas d'erreur provoqués

![Erreurs de validation client](docs/captures/us02_vehicule_erreurs.png.png)

**Client : tentative d'injection SQL dans le champ nom** (`Robert'); DROP TABLE client;--`). La requête préparée enregistre le texte tel quel : la table n'est pas touchée.

![Injection neutralisée](docs/captures/us02_injection_neutralisee.png)

**Client : modification avec un téléphone invalide.**

![Erreur de modification client](docs/captures/us02_client_modif_erreur.png)

**Client : suppression refusée.** Le client 1 a des réservations.

![Suppression de client refusée](docs/captures/us02_suppression_refusee.png)

**Véhicule : formulaire vide.**

![Erreurs de validation véhicule](docs/captures/us02_vehicule_erreurs.png)

**Véhicule : modification avec un prix hors limites** (`100000`).

![Erreur de modification véhicule](docs/captures/us02_vehicule_modif_erreur.png)


## 7. US-03 : CRUD réservations


### Ce qui est fait
- Liste des réservations avec **jointures** : nom du client et immatriculation du véhicule (tables `reservation`, `client`, `vehicule`).
- Création d'une réservation avec listes déroulantes remplies depuis la base.
- Modification du **statut** directement depuis la liste (`enattente`, `confirmee`, `encours`, `terminee`, `annulee`).

### Règles de validation
| Champ | Règle |
|---|---|
| Client, véhicule | entier valide, et doit exister en base |
| Dates | format `AAAA-MM-JJ`, date réelle, **date de fin strictement après la date de début** |
| Prix par jour appliqué | entier entre 20 000 et 80 000 centimes |
| Caution | entier entre 0 et 500 000 centimes |
| Statut | doit être dans la liste autorisée |
| Chevauchement | un véhicule ne peut pas avoir deux réservations (non annulées) sur les mêmes jours |

### Choix techniques
- Le prix par jour est saisi à la réservation (`prix_jour_applique`) : il garde le prix négocié même si le tarif du véhicule change ensuite.
- Un montant est toujours en centimes en base, et converti en DH à l'affichage.
- Le contrôle de chevauchement utilise : `date_debut < :fin AND date_fin > :debut AND statut <> 'annulee'`.
- Les requêtes sont préparées (PDO), les affichages passent par `e()`, et les erreurs de base sont attrapées par `try/catch` avec un message générique.

### Captures
![Liste des réservations](docs/captures/us03_liste.png)
![Création réservation OK](docs/captures/us03_creation_ok.png)
![Erreur dates réservation](docs/captures/us03_dates_erreur.png)
![Statut modifié](docs/captures/us03_statut_modifie.png)

## 8. US-04 : paiements et entretiens

### Paiements
- Page `paiements/index.php?reservation_id=N` : résumé de la réservation (client, véhicule, prix total, déjà payé, reste à payer) et liste de ses paiements.
- Ajout d'un paiement : date, montant en centimes, mode (`especes`, `carte`, `virement`).
- **Règle métier** : le total payé ne peut pas dépasser le prix de la réservation. Le prix total se calcule (`DATEDIFF(date_fin, date_debut) × prix_jour_applique`), le total payé vient d'un `SUM(montant)` en base, et un montant supérieur au reste est refusé. Un paiement sur une réservation annulée est aussi refusé.
- La fonction `reservation_resume()` (dans `config/db.php`) est partagée par les deux pages.

### Entretiens
- Liste des entretiens avec filtre par véhicule et coût total des lignes affichées.
- Ajout d'un entretien : véhicule, type (2 à 40 caractères), date prévue, date réalisée (facultative), coût en centimes (0 ou plus).

![Paiements d'une réservation](docs/captures/us04_paiements_liste.png)
![Paiement trop élevé](docs/captures/us04_paiement_depasse.png)
![Paiement accepté](docs/captures/us04_paiement_ok.png)
![Historique des entretiens](docs/captures/us04_entretiens_historique.png)
![Erreurs du formulaire entretien](docs/captures/us04_entretien_erreur.png)
![Entretien enregistré](docs/captures/us04_entretien_ok.png)

## 9. US-05 : sécurité et gestion des erreurs

- **Recherche clients avec `LIKE` préparé** : filtrage des clients via requête préparée PDO (`WHERE nom LIKE :q OR prenom LIKE :q`) avec échappement/paramétrage des jokers côté PHP, sans concaténation directe de la saisie utilisateur.
- **Injection SQL neutralisée** : toutes les lectures et écritures (`SELECT`, `INSERT`, `UPDATE`, `DELETE`) passent par `$pdo->prepare()` et `execute()` avec paramètres nommés.
- **Protection XSS** : échappement systématique des sorties HTML via la fonction `e()` (`htmlspecialchars`), y compris sur les messages d'erreur et les termes de recherche réaffichés.
- **Gestion des erreurs génériques** : blocs `try / catch (PDOException $ex)` qui journalisent le détail technique via `error_log()` et affichent un message générique à l'écran (aucune trace SQL exposée).
- **Intégrité métier & flux** : validation stricte des types/bornes (`FILTER_VALIDATE_INT`, dates `Y-m-d` avec `date_fin > date_debut`, listes fermées de statuts) et redirection **PRG** après `POST`.

## 10. Difficultés rencontrées

- **Deux installations de XAMPP** (`C:\xampp` et `C:\Desktop`) lançaient chacune leur Apache et leur MySQL sur les mêmes ports (80 et 3306). Résolution : identifier le programme qui occupait le port avec `Get-NetTCPConnection`, arrêter les anciens processus, puis n'utiliser que le panneau de `C:\xampp`.
- **Un service MySQL 8.4 installé avant XAMPP** occupait aussi le port 3306. Résolution : l'arrêter et le passer en démarrage manuel.
- **Deux copies du dépôt** sur le PC : le travail se fait uniquement dans `C:\xampp\htdocs\kraya-php`, seul dossier servi par Apache.
- **Faute de nom de table** : une requête cherchait `clients` au lieu de `client`. L'erreur PDO brute s'est affichée à l'écran, avec le chemin du serveur. Cela montre pourquoi les requêtes doivent être entourées d'un `try / catch` avec un message générique (traité en US-05).
- **Erreur** : `SQLSTATE[HY093] Invalid parameter number` : dans le `UPDATE`, j'avais écrit `SET statut = statut` au lieu de `SET statut = :statut`. Le paramètre nommé du tableau de `execute()` n'existait pas dans la requête. Corrigé en nommant le paramètre `:statut`.
 - **Une page affichait** : « Not Found » alors que le fichier existait. Cause : deux installations de XAMPP sur le PC, et l'ancienne (`C:\Desktop`) avait repris le port 80. J'ai identifié le programme qui écoutait avec `Get-NetTCPConnection` et `Get-Process`, arrêté l'ancien Apache, puis relancé celui de `C:\xampp`.