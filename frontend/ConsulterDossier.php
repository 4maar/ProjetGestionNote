<?php
require_once __DIR__ . '/../config/session.php';
exigerConnexion();
require_once __DIR__ . '/../backend/ConsulterDossier.php';

$titre = 'Consulter mon dossier';
$erreur = '';
try {
    $fiche = consulterDossier(connexion(), (int) $_SESSION['id']);
} catch (LogicException $e) {
    $erreur = $e->getMessage();
} catch (Throwable $e) {
    http_response_code(503);
    $erreur = 'La consultation est momentanément indisponible. Veuillez réessayer.';
}
$peutDeposer = !$erreur && !isset($fiche);
require __DIR__ . '/header.php';
?>
<main class="consultation">
    <?php if ($erreur): ?>
        <section><h1>Consultation indisponible</h1><p role="alert"><?= texte($erreur) ?></p></section>
    <?php elseif (!$fiche): ?>
        <section>
            <h1>Aucun dossier déposé</h1>
            <p>Choisissez votre niveau et vos matières pour enregistrer votre première demande.</p>
            <a href="DossierEleve.php">Déposer mon dossier</a>
        </section>
    <?php else: ?>
        <section class="recu">
            <h1>Demande de vérification des notes</h1>
            <div class="suivi">
                <strong>Référence <?= texte($fiche['reference']) ?></strong>
                <span>État du dossier · <?= texte($fiche['etat']) ?></span>
            </div>
            <div class="identites">
                <div>
                    <h2>Élève</h2>
                    <dl>
                        <dt>Nom</dt><dd><?= texte($fiche['nom']) ?></dd>
                        <dt>Prénom</dt><dd><?= texte($fiche['prenom']) ?></dd>
                        <dt>Niveau d’études</dt><dd><?= texte($fiche['niveau']) ?></dd>
                    </dl>
                </div>
                <div>
                    <h2>Responsable</h2>
                    <dl>
                        <dt>Nom</dt><dd><?= texte($fiche['nom_responsable']) ?></dd>
                        <dt>Prénom</dt><dd><?= texte($fiche['prenom_responsable']) ?></dd>
                    </dl>
                </div>
            </div>
            <h2>Matières à vérifier</h2>
            <ol>
                <?php foreach ($fiche['matieres'] as $matiere): ?>
                    <li><?= texte($matiere) ?></li>
                <?php endforeach; ?>
            </ol>
            <div class="actions">
                <button type="button" onclick="window.print()">Imprimer la fiche</button>
                <a href="DossierEleve.php?mode=modifier">Modifier mes matières</a>
            </div>
        </section>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/footer.php'; ?>
