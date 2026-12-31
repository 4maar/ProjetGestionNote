<?php
require_once __DIR__ . '/../config/session.php';
exigerConnexion();
require_once __DIR__ . '/../backend/profil.php';
try {
    $profil = chargerProfil();
} catch (Throwable $e) {
    http_response_code(503);
    exit('Profil indisponible. Veuillez réessayer plus tard.');
}
$titre = 'Mon profil';
$peutDeposer = $profil['reference_dossier'] === null;
require __DIR__ . '/header.php';
?>
<main>
    <h1>Mon profil</h1>
    <p>Identifiant <strong><?= texte($profil['identifiant']) ?></strong> · Inscription du <?= date('d/m/Y', strtotime($profil['date_inscription'])) ?></p>
    <div class="fiches">
        <section>
            <h2>Élève</h2>
            <dl>
                <dt>Nom</dt><dd><?= texte($profil['nom_eleve']) ?></dd>
                <dt>Prénom</dt><dd><?= texte($profil['prenom_eleve']) ?></dd>
                <dt>CNI</dt><dd><?= texte($profil['cni']) ?></dd>
            </dl>
        </section>
        <section>
            <h2>Responsable</h2>
            <dl>
                <dt>Nom</dt><dd><?= texte($profil['nom_responsable']) ?></dd>
                <dt>Prénom</dt><dd><?= texte($profil['prenom_responsable']) ?></dd>
                <dt>Numéro de téléphone</dt><dd><?= texte($profil['telephone']) ?></dd>
            </dl>
        </section>
    </div>
    <?php if ($profil['reference_dossier'] !== null): ?>
        <section class="suivi-profil">
            <h2>Mon dossier</h2>
            <dl>
                <div>
                    <dt>Référence du dossier</dt>
                    <dd><?= sprintf('DOS-%06d', $profil['reference_dossier']) ?></dd>
                </div>
                <div>
                    <dt>État du dossier</dt>
                    <dd><?= texte($profil['etat']) ?></dd>
                </div>
            </dl>
            <p><a href="ConsulterDossier.php">Consulter mon dossier</a></p>
        </section>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/footer.php'; ?>
