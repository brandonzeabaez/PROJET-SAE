<?php
/**
 * @file User.php
 * @brief Modèle représentant un utilisateur de l'application.
 *
 * Il gère les opérations liées à l'authentification, à la récupération
 * du mot de passe et à la mise à jour des informations de sécurité.
 *
 * @author Brandon
 * @author Aymen
 * @author Imen
 * @author Milan
 * @date 2026
 */

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use PDO;

/**
 * @brief Modèle représentant un utilisateur de l'application.
 *
 * Il gère les opérations liées à l'authentification, à la récupération
 * du mot de passe et à la mise à jour des informations de sécurité.
 */
final class User extends Model
{
    /**
     * @brief Recherche un utilisateur à partir de son adresse e-mail.
     *
     * @param string $email Adresse e-mail à tester.
     * @return array<string, mixed>|null Données utilisateur si trouvé, sinon null.
     */
    public function findByEmail(string $email): ?array
    {
        // prenom sert à dire « Bonjour {prénom} » dans le mail, id_hierarchie donne le rôle
        $sql = 'SELECT id_user, email, mot_de_passe, prenom, email_verifie, id_hierarchie FROM User WHERE email = :email LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue('email', $email, PDO::PARAM_STR);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user === false ? null : $user;
    }

    /** @var int Durée de validité du lien d'invitation d'un nouvel administrateur, en heures. */
    public const ADMIN_INVITATION_HOURS = 72;

    /**
     * @brief Crée un compte administrateur invité, sans mot de passe utilisable.
     *
     * Le mot de passe est un hash aléatoire que personne ne connaît : le nouvel
     * administrateur choisit le sien via le lien d'invitation, qui réutilise le
     * jeton de réinitialisation (reset_token). L'e-mail est considéré comme vérifié
     * puisque le compte est créé par un administrateur.
     *
     * @param string $nom Nom du nouvel administrateur.
     * @param string $prenom Prénom du nouvel administrateur.
     * @param string $email Adresse e-mail (unique : une PDOException est levée si elle est déjà prise).
     * @param string $token Jeton envoyé dans le lien d'invitation.
     */
    public function createInvitedAdmin(string $nom, string $prenom, string $email, string $token): void
    {
        $sql = 'INSERT INTO User(email, mot_de_passe, nom, prenom, id_hierarchie, email_verifie, reset_token, reset_expire) '
            . 'VALUES (:email, :hash, :nom, :prenom, 2, 1, :token, DATE_ADD(NOW(), INTERVAL ' . self::ADMIN_INVITATION_HOURS . ' HOUR))';
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue('email', $email, PDO::PARAM_STR);
        // mot de passe aléatoire jamais communiqué : le compte reste inutilisable sans l'invitation
        $stmt->bindValue('hash', password_hash(bin2hex(random_bytes(32)), PASSWORD_DEFAULT), PDO::PARAM_STR);
        $stmt->bindValue('nom', $nom, PDO::PARAM_STR);
        $stmt->bindValue('prenom', $prenom, PDO::PARAM_STR);
        $stmt->bindValue('token', $token, PDO::PARAM_STR);
        $stmt->execute();
    }

    /**
     * @brief Enregistre un jeton de réinitialisation associé à un compte.
     *
     * @param int $id Identifiant utilisateur.
     * @param string $token Jeton de sécurité généré pour la réinitialisation.
     */
    public function saveResetToken(int $id, string $token): void
    {
        $sql = 'UPDATE User SET reset_token = :token, reset_expire = DATE_ADD(NOW(), INTERVAL 1 HOUR) WHERE id_user = :id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue('token', $token, PDO::PARAM_STR);
        $stmt->bindValue('id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }

    /**
     * @brief Vérifie qu'un jeton de réinitialisation existe et n'est pas expiré.
     *
     * @param string $token Jeton reçu via le lien de récupération.
     * @return array<string, mixed>|null Données utilisateur associées au token si valides.
     */
    public function findByResetToken(string $token): ?array
    {
        $sql = 'SELECT id_user FROM User WHERE reset_token = :token AND reset_expire > NOW() LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue('token', $token, PDO::PARAM_STR);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user === false ? null : $user;
    }

    /**
     * @brief Met à jour le mot de passe d'un utilisateur et invalide le jeton.
     *
     * @param int $id Identifiant utilisateur.
     * @param string $hash Mot de passe hashé avec PASSWORD_DEFAULT.
     */
    public function updatePassword(int $id, string $hash): void
    {
        $sql = 'UPDATE User SET mot_de_passe = :hash, reset_token = NULL, reset_expire = NULL WHERE id_user = :id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue('hash', $hash, PDO::PARAM_STR);
        $stmt->bindValue('id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }

    /**
     * @brief Vérifie qu'un jeton de vérification d'adresse mail existe et n'est pas expiré.
     *
     * @param string $token Jeton reçu via le lien de confirmation.
     * @return array<string, mixed>|null Données utilisateur associées au token si valides.
     */
    public function findByVerificationToken(string $token): ?array
    {
        $sql = 'SELECT id_user FROM User WHERE verification_token = :token AND verification_expire > NOW() LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue('token', $token, PDO::PARAM_STR);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user === false ? null : $user;
    }

    /**
     * @brief Récupère les informations modifiables d'un utilisateur (jamais le mot de passe).
     *
     * @param int $id Identifiant utilisateur.
     * @return array<string, mixed>|null Nom, prénom et e-mail si l'utilisateur existe.
     */
    public function findProfile(int $id): ?array
    {
        $sql = 'SELECT id_user, nom, prenom, email FROM User WHERE id_user = :id LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue('id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user === false ? null : $user;
    }

    /**
     * @brief Met à jour le nom, le prénom et l'e-mail d'un utilisateur.
     *
     * @param int $id Identifiant utilisateur.
     * @param string $nom Nouveau nom.
     * @param string $prenom Nouveau prénom.
     * @param string $email Nouvelle adresse e-mail (unique : une PDOException est levée si elle est déjà prise).
     */
    public function updateProfile(int $id, string $nom, string $prenom, string $email): void
    {
        $sql = 'UPDATE User SET nom = :nom, prenom = :prenom, email = :email WHERE id_user = :id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue('nom', $nom, PDO::PARAM_STR);
        $stmt->bindValue('prenom', $prenom, PDO::PARAM_STR);
        $stmt->bindValue('email', $email, PDO::PARAM_STR);
        $stmt->bindValue('id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }

    /**
     * @brief Marque l'adresse mail d'un utilisateur comme vérifiée et invalide le jeton.
     *
     * @param int $id Identifiant utilisateur.
     */
    public function markEmailVerified(int $id): void
    {
        $sql = 'UPDATE User SET email_verifie = 1, verification_token = NULL, verification_expire = NULL WHERE id_user = :id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue('id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }
}
