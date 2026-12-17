<?php
/**
 * Créer un compte (secrétariat ou administrateur) / modifier un compte secrétariat
 * (maquette Figma « 09b – Administration – Compte »).
 *
 * Pas de style ici : les classes reprennent les blocs de la maquette pour le CSS.
 *
 * @var string $error
 * @var string $message
 * @var string $csrfToken
 * @var bool $isEdit
 * @var bool $configure
 * @var string $formAction
 * @var string $nom
 * @var string $email
 * @var string $role
 * @var string $adminNom
 * @var string $adminPrenom
 */
?>
<section class="admin-page">
    <div class="admin-header">
        <p class="admin-badge">Accès administrateur uniquement</p>
        <h1><?= $isEdit ? 'Modifier un compte secrétariat' : 'Créer un compte' ?></h1>
        <p class="admin-subtitle"><?= $isEdit ? 'Un accès partagé pour l\'ensemble de l\'équipe du département.' : 'Un accès partagé pour un département, ou un compte administrateur.' ?></p>
        <p><a class="admin-back" href="/admin">← Retour aux comptes</a></p>
    </div>

    <?php // erreur du dernier envoi, en haut de la page et en gras pour ne pas passer inaperçue ?>
    <?php if ($error !== '') : ?>
        <p class="admin-alert admin-alert--error" role="alert"><strong><?= htmlspecialchars($error) ?></strong></p>
    <?php endif; ?>

    <div class="card admin-form-card">
        <div class="admin-form-header">
            <div>
                <h2><?= $isEdit ? 'Compte existant' : 'Nouveau compte' ?></h2>
                <p class="admin-form-hint">Les champs marqués d'un * sont obligatoires.</p>
            </div>
        </div>

        <aside class="admin-info">
            <p class="admin-info-title">Un seul compte par département</p>
            <p>Avant de créer un accès, vérifiez que le département n'a pas déjà de compte. Utilisez une adresse de service partagée, pas une adresse personnelle.</p>
        </aside>

        <form action="<?= htmlspecialchars($formAction) ?>" method="post">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

            <div class="field">
                <label for="role">Rôle *</label>
                <?php if ($isEdit) : ?>
                    <?php // un compte existant garde son rôle de secrétariat ?>
                    <select id="role" disabled aria-describedby="role-aide">
                        <option selected>Secrétariat</option>
                    </select>
                    <p class="field-hint" id="role-aide">Le rôle d'un compte existant ne peut pas être changé.</p>
                <?php else : ?>
                    <select id="role" name="role" aria-describedby="role-aide" required>
                        <option value="departement"<?= $role !== 'admin' ? ' selected' : '' ?>>Département (secrétariat)</option>
                        <option value="admin"<?= $role === 'admin' ? ' selected' : '' ?>>Administrateur</option>
                    </select>
                    <p class="field-hint" id="role-aide">Un administrateur n'est rattaché à aucun département.</p>
                <?php endif; ?>
            </div>

            <?php // champs du rôle département : désactivés (donc ni obligatoires ni envoyés) pour un administrateur ?>
            <fieldset class="admin-role-fields" data-role="departement"<?= !$isEdit && $role === 'admin' ? ' disabled hidden' : '' ?>>
                <div class="field">
                    <label for="nom_departement">Nom du département *</label>
                    <input type="text" id="nom_departement" name="nom_departement" maxlength="100"
                           value="<?= htmlspecialchars($nom) ?>" aria-describedby="nom-aide" required>
                    <p class="field-hint" id="nom-aide">Doit être unique.</p>
                </div>
            </fieldset>

            <?php if (!$isEdit) : ?>
                <?php // champs du rôle administrateur : la table User exige un nom et un prénom ?>
                <fieldset class="admin-role-fields admin-form-row" data-role="admin"<?= $role !== 'admin' ? ' disabled hidden' : '' ?>>
                    <div class="field">
                        <label for="admin_nom">Nom *</label>
                        <input type="text" id="admin_nom" name="admin_nom" maxlength="50"
                               value="<?= htmlspecialchars($adminNom) ?>" autocomplete="family-name" required>
                    </div>
                    <div class="field">
                        <label for="admin_prenom">Prénom *</label>
                        <input type="text" id="admin_prenom" name="admin_prenom" maxlength="50"
                               value="<?= htmlspecialchars($adminPrenom) ?>" autocomplete="given-name" required>
                    </div>
                </fieldset>
            <?php endif; ?>

            <div class="field">
                <label for="email">E-mail *</label>
                <input type="email" id="email" name="email" maxlength="100"
                       value="<?= htmlspecialchars($email) ?>" aria-describedby="email-aide" required>
                <p class="field-hint" id="email-aide">Adresse de service partagée pour un département, adresse personnelle pour un administrateur : l'invitation y sera envoyée.</p>
            </div>

            <section class="admin-invitation">
                <h2>Accès initial par invitation</h2>
                <?php if (!$isEdit) : ?>
                    <p>À l'enregistrement, une invitation est envoyée à l'e-mail partagé pour définir l'accès initial. Aucun mot de passe n'est affiché ou transmis dans ce formulaire.</p>
                <?php elseif (!$configure) : ?>
                    <p>Le secrétariat n'a pas encore fait sa première connexion. Si vous changez l'e-mail partagé, l'ancien lien est annulé et une nouvelle invitation est envoyée à la nouvelle adresse.</p>
                <?php else : ?>
                    <p>Le secrétariat a déjà défini son accès. Si vous changez l'e-mail partagé, il devra utiliser la nouvelle adresse pour se connecter. Aucun mot de passe n'est affiché ou transmis dans ce formulaire.</p>
                <?php endif; ?>
                <p class="field-hint">En mode modification, les informations du compte sélectionné sont préremplies ; l'enregistrement met à jour ce même compte, sans créer de doublon.</p>
            </section>

            <div class="admin-form-actions">
                <button class="button button--primary" type="submit">Enregistrer</button>
                <a class="button button--secondary" href="/admin">Annuler</a>
            </div>
        </form>
    </div>
</section>

<?php if (!$isEdit) : ?>
<script>
    // affiche seulement les champs du rôle choisi ; un fieldset désactivé n'est ni validé ni envoyé
    document.getElementById('role').addEventListener('change', function () {
        document.querySelectorAll('.admin-role-fields').forEach(function (fieldset) {
            var actif = fieldset.dataset.role === this.value;
            fieldset.disabled = !actif;
            fieldset.hidden = !actif;
        }, this);
    });
</script>
<?php endif; ?>
