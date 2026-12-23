<?php
// inscription.php
require __DIR__ . '/db.php';
require_once __DIR__ . '/classes/Utilisateur.php';
require_once __DIR__ . '/fonctions.php';

$erreur = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $utilisateur = Utilisateur::creer($_POST['email'] ?? '', $_POST['mot_de_passe'] ?? '');

        $email  = $utilisateur->getEmail();
        $hache  = $utilisateur->getMotDePasseHache();
        $creeLe = date('c');

        $sql = "INSERT INTO php_utilisateurs (email, mot_de_passe_hache, cree_le)
                VALUES (:email, :hache, :cree_le)";
        $requete = $pdo->prepare($sql);

        $requete->bindParam(':email',   $email,  PDO::PARAM_STR);
        $requete->bindParam(':hache',   $hache,  PDO::PARAM_STR);
        $requete->bindParam(':cree_le', $creeLe, PDO::PARAM_STR);
        $requete->execute();

        header('Location: connexion.php?inscrit=1');
        exit;

    } catch (InvalidArgumentException $e) {
        $erreur = $e->getMessage();
    } catch (PDOException $e) {
        error_log('Inscription : ' . $e->getMessage());
        $erreur = "Cette adresse est peut-être déjà utilisée.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🐍 Snake Online - Inscription</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header-brand">
            <h1>🐍 SNAKE</h1>
            <p>Créer un compte</p>
        </div>

        <?php if ($erreur !== null): ?>
            <div class="alert alert-danger"><?= e($erreur) ?></div>
        <?php endif; ?>

        <form method="POST" action="inscription.php">
            <div class="form-group">
                <label for="email">Adresse e-mail :</label>
                <input type="email" id="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="mot_de_passe">Mot de passe (12 caractères minimum) :</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" required minlength="12">
            </div>
            <button type="submit">Créer mon compte</button>
        </form>

        <div class="links" style="justify-content: center; margin-top: 15px;">
            <a href="connexion.php">Déjà un compte ? Se connecter</a>
        </div>
    </div>
</body>
</html>
