
<?php
/**
 * config/db.php : connexion PDO et fonctions communes (US-01).
 * Toutes les pages du projet incluent ce fichier avec require_once.
 */

// Paramètres de connexion (XAMPP en local : root, sans mot de passe).
const BASE_URL = '/kraya-php';
const DB_HOST = 'localhost';
const DB_NAME = 'kraya';
const DB_USER = 'root';
const DB_PASS = '';

/**
 * Retourne l'instance PDO, créée une seule fois.
 * En cas d'échec, l'utilisateur voit un message générique :
 * le détail technique va dans le journal d'erreurs, jamais à l'écran.
 */
function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        try {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $ex) {
            error_log('Connexion base impossible : ' . $ex->getMessage());
            http_response_code(500);
            echo '<p>Le service est momentanément indisponible. Merci de réessayer plus tard.</p>';
            exit;
        }
    }

    return $pdo;
}

/** Redirige vers une autre page, puis arrête le script. */
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/** Protège un texte avant de l'afficher (neutralise le XSS). */
function e($valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}
/** Convertit des centimes en texte lisible : 25000 devient « 250,00 DH ». */
function dh($centimes): string
{
    return number_format($centimes / 100, 2, ',', ' ') . ' DH';
}

/** Vérifie qu'un texte est une vraie date au format AAAA-MM-JJ. */
function date_valide(string $date): bool
{
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $m)) {
        return false;
    }
    return checkdate((int) $m[2], (int) $m[3], (int) $m[1]);
}

// resume d une reservation : client,vehicule,prixtotal,total paye,renvoi falase s il n existe pas 
function reservation_resume(int $id)
{
    $requete = db()->prepare(
        'SELECT r.id, r.statut, c.nom, c.prenom, v.immatriculation,
        DATEDIFF(r.date_fin, r.date_debut) * r.prix_jour_applique AS prix_total,
        COALESCE((SELECT SUM(p.montant) FROM paiement p WHERE p.reservation_id = r.id), 0) AS total_paye
         FROM reservation r
         JOIN client c ON c.id = r.client_id
         JOIN vehicule v ON v.id = r.vehicule_id
         WHERE r.id = :id'
    );
    $requete->execute(['id' => $id]);
    return $requete->fetch();
   }