<?php
if (!isset($titre, $_SESSION['id'])) { http_response_code(404); exit; }
function texte(string $valeur): string {
    return htmlspecialchars($valeur, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= texte($titre) ?> | Gestion</title>
    <link rel="stylesheet" href="espace.css">
</head>
<body>
    <header>
        <nav aria-label="Navigation principale">
            <strong>Gestion scolaire</strong>
            <a href="accueil.php" <?= $titre === 'Accueil' ? 'aria-current="page"' : '' ?>>Accueil</a>
            <?php if ($peutDeposer ?? false): ?>
                <a href="DossierEleve.php" <?= $titre === 'Dossier élève' ? 'aria-current="page"' : '' ?>>Déposer mon dossier</a>
            <?php endif; ?>
            <a href="ConsulterDossier.php" <?= $titre === 'Consulter mon dossier' ? 'aria-current="page"' : '' ?>>Consulter mon dossier</a>
            <a href="profil.php" <?= $titre === 'Mon profil' ? 'aria-current="page"' : '' ?>>Mon profil</a>
            <form method="post" action="../backend/deconnexion.php">
                <input type="hidden" name="jeton" value="<?= texte($_SESSION['jeton']) ?>">
                <button type="submit">Se déconnecter</button>
            </form>
        </nav>
    </header>
