<?php
require_once __DIR__ . '/../config/session.php';
exigerConnexion();
require_once __DIR__ . '/../backend/DossierEleve.php';

$titre = 'Dossier élève';
$erreur = '';
$succes = $_SERVER['REQUEST_METHOD'] === 'GET' && !empty($_SESSION['dossier_enregistre']);
unset($_SESSION['dossier_enregistre']);
$dossier = null;
$disponible = true;
try {
    $db = connexion();
    $dossier = lireDossier($db, $_SESSION['id']);
    if ($dossier && !$succes && ($_GET['mode'] ?? '') !== 'modifier') {
        header('Location: ConsulterDossier.php', true, 303);
        exit;
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!is_string($_POST['jeton'] ?? null) || !hash_equals($_SESSION['jeton'], $_POST['jeton'])) {
            throw new InvalidArgumentException('Formulaire expiré. Actualisez la page.');
        }
        enregistrerDossier($db, $_SESSION['id'], $_POST);
        $_SESSION['dossier_enregistre'] = true;
        header('Location: DossierEleve.php', true, 303);
        exit;
    }
} catch (InvalidArgumentException $e) {
    http_response_code(422);
    $erreur = $e->getMessage();
} catch (PDOException $e) {
    $disponible = false;
    $erreur = in_array($e->errorInfo[1] ?? 0, [1142,1146], true)
        ? 'Enregistrement indisponible. La table note et ses droits doivent être configurés avec database/note.sql.'
        : 'Le dossier est indisponible. Vérifiez la connexion à MySQL.';
} catch (RuntimeException $e) {
    $disponible = false;
    $erreur = 'Ce compte est indisponible.';
}
$peutDeposer = $disponible && !$dossier;
if ($dossier) $titre = $succes ? 'Dossier enregistré' : 'Modifier mes matières';
$niveauActuel = $dossier['niveau'] ?? '';
$selection = [$dossier['matiere_1'] ?? null, $dossier['matiere_2'] ?? null, $dossier['matiere_3'] ?? null];
require __DIR__ . '/header.php';
?>
<main>
    <section class="dossier">
        <h1><?= texte($titre) ?></h1>
        <p><?= texte($_SESSION['nom']) ?> · Demande de vérification des notes</p>
        <?php if ($erreur): ?>
            <p class="alerte" role="alert"><?= texte($erreur) ?></p>
        <?php endif; ?>
        <?php if (!$succes || $erreur): ?>
        <form method="post">
            <input type="hidden" name="jeton" value="<?= texte($_SESSION['jeton']) ?>">
            <label for="niveau"><strong>Niveau d’études</strong></label>
            <select id="niveau" name="niveau" <?= $dossier ? 'disabled' : 'required' ?>>
                <option value="">Choisissez votre niveau</option>
                <option value="6AP" <?= $niveauActuel === '6AP' ? 'selected' : '' ?>>6ᵉ AP</option>
                <option value="3AC" <?= $niveauActuel === '3AC' ? 'selected' : '' ?>>3ᵉ AC</option>
            </select>
            <?php if ($dossier): ?>
                <p>Votre niveau est définitif. Vous pouvez modifier votre sélection de matières, dans la limite de trois.</p>
            <?php else: ?>
                <p>Choisissez une à trois matières. Vous ne pourrez plus modifier votre niveau après le dépôt.</p>
            <?php endif; ?>
            <?php foreach (EPREUVES as $niveau => $matieres): ?>
                <?php if ($dossier && $niveau !== $niveauActuel) continue; ?>
                <fieldset data-niveau="<?= $niveau ?>" hidden disabled>
                    <legend>Matières d’examen</legend>
                    <?php foreach ($matieres as $code => [$nom, $detail]): ?>
                        <label class="matiere">
                            <input type="checkbox" name="matieres[]" value="<?= texte($code) ?>"
                                <?= $niveauActuel === $niveau && in_array($nom, $selection, true) ? 'checked' : '' ?>>
                            <span><?= texte($nom) ?></span>
                            <?php if ($detail): ?><small><?= texte($detail) ?></small><?php endif; ?>
                        </label>
                    <?php endforeach; ?>
                </fieldset>
            <?php endforeach; ?>
            <p id="compteur" role="status"></p>
            <button id="enregistrer" type="submit" disabled <?= !$disponible ? 'data-indisponible' : '' ?>>
                <?= $dossier ? 'Enregistrer les modifications' : 'Enregistrer ma demande' ?>
            </button>
        </form>
        <?php endif; ?>
    </section>
</main>
<?php if ($succes && !$erreur): ?>
<dialog id="confirmation-dossier" aria-labelledby="titre-confirmation">
    <h2 id="titre-confirmation">Dossier enregistré</h2>
    <p>Votre demande de vérification a bien été enregistrée.</p>
    <form method="dialog"><button type="submit" autofocus>OK</button></form>
</dialog>
<script>
    const confirmation = document.getElementById('confirmation-dossier');
    confirmation.addEventListener('close', () => {
        window.location.replace('ConsulterDossier.php');
    }, {once: true});
    confirmation.showModal();
</script>
<noscript><meta http-equiv="refresh" content="0;url=ConsulterDossier.php"></noscript>
<?php else: ?>
<script>
    const niveau = document.getElementById('niveau');
    const groupes = document.querySelectorAll('[data-niveau]');
    const bouton = document.getElementById('enregistrer');
    function actualiser() {
        let nombre = 0;
        for (const groupe of groupes) {
            const actif = groupe.dataset.niveau === niveau.value;
            groupe.hidden = groupe.disabled = !actif;
            if (!actif) continue;
            nombre = groupe.querySelectorAll('input:checked').length;
            for (const caseMatiere of groupe.querySelectorAll('input')) {
                caseMatiere.disabled = !caseMatiere.checked && nombre >= 3;
            }
        }
        document.getElementById('compteur').textContent = niveau.value
            ? nombre + ' / 3' + (nombre === 3 ? ' · Décochez une matière pour changer votre choix.' : '')
            : '';
        bouton.disabled = bouton.hasAttribute('data-indisponible') || nombre < 1 || nombre > 3;
    }
    niveau.form.addEventListener('change', actualiser);
    window.addEventListener('pageshow', actualiser);
    actualiser();
</script>
<?php endif; ?>
<?php require __DIR__ . '/footer.php'; ?>
