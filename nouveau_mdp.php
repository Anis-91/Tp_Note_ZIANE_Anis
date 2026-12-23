<?php
// nouveau_mdp.php - choix du nouveau mot de passe
require __DIR__ . '/db.php';
require_once __DIR__ . '/classes/Utilisateur.php';
require_once __DIR__ . '/fonctions.php';
require __DIR__ . '/session.php';

$message = null;
$erreur = null;

// le token vient du lien (GET) puis du formulaire (POST)
$token = $_POST['token'] ?? $_GET['token'] ?? '';
if (!is_string($token)) {
    $token = '';
}

// on cherche le compte, seulement si le lien n'a pas expiré
$stmt = $pdo->prepare("SELECT id, email FROM php_utilisateurs WHERE token_reset = :token AND token_expiration > :maintenant");
$stmt->execute([
    ':token'      => $token,
    ':maintenant' => date('Y-m-d H:i:s')
]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    $erreur = "Ce lien n'est plus valable.";
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_csrf();

    try {
        // creer() vérifie les 12 caractères et hache
        $utilisateur = Utilisateur::creer($user['email'], $_POST['mot_de_passe'] ?? '');

        // on efface le token : le lien ne marche qu'une fois
        $update = $pdo->prepare("UPDATE php_utilisateurs SET mot_de_passe_hache = :hache, token_reset = NULL, token_expiration = NULL WHERE id = :id");
        $update->execute([
            ':hache' => $utilisateur->getMotDePasseHache(),
            ':id'    => $user['id']
        ]);

        $message = "Mot de passe modifié, vous pouvez vous connecter.";
    } catch (InvalidArgumentException $e) {
        $erreur = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>🐍 Snake Online - Nouveau mot de passe</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header-brand">
            <h1>🐍 SNAKE</h1>
            <p>Nouveau mot de passe</p>
        </div>

        <?php if ($erreur): ?>
            <div class="alert alert-danger"><?= e($erreur) ?></div>
        <?php endif; ?>
        <?php if ($message): ?>
            <div class="alert alert-success"><?= e($message) ?></div>
        <?php endif; ?>

        <?php if ($user && !$message): ?>
        <form method="POST" action="nouveau_mdp.php">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="token" value="<?= e($token) ?>">
            <div class="form-group">
                <label for="mot_de_passe">Nouveau mot de passe (12 caractères minimum)</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" required minlength="12">
            </div>
            <button type="submit">Valider</button>
        </form>
        <?php endif; ?>

        <div class="links" style="justify-content: center;">
            <a href="connexion.php">Retour à la connexion</a>
        </div>
    </div>
</body>
</html>
