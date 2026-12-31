<?php
require_once __DIR__ . '/../config/session.php';
exigerConnexion();
require_once __DIR__ . '/../backend/DossierEleve.php';
$peutDeposer = false;
try {
    $peutDeposer = lireDossier(connexion(), (int) $_SESSION['id']) === null;
} catch (PDOException $e) {
    $erreurDossier = 'Le service des dossiers est momentanément indisponible.';
}
$titre = 'Accueil';
require __DIR__ . '/header.php';
?>
<main>
    <section>
        <h1>Mon espace</h1>
        <p>Bienvenue, <?= texte($_SESSION['nom']) ?>.</p>
        <a href="profil.php">Consulter mon profil</a>
    </section>
    <div class="fiches acces-dossiers">
        <?php if (isset($erreurDossier)): ?>
        <p role="alert"><?= texte($erreurDossier) ?></p>
        <?php elseif ($peutDeposer): ?>
        <section>
            <h2>Demande de vérification</h2>
            <p>Sélectionnez votre niveau et jusqu’à trois matières à vérifier.</p>
            <a href="DossierEleve.php">Déposer mon dossier</a>
        </section>
        <?php endif; ?>
        <section>
            <h2>Suivi de la demande</h2>
            <p>Retrouvez votre référence, vérifiez l’état de votre demande et imprimez la fiche.</p>
            <a href="ConsulterDossier.php">Consulter mon dossier</a>
        </section>
    </div>
</main>
<?php require __DIR__ . '/footer.php'; ?>
