<form method="post" class="content-panel form-panel">
    <?php messageErreurs($erreurs); ?>
    <div class="form-grid">
        <div class="form-field">
            <label for="nom">Nom <span class="required-mark">*</span></label>
            <input id="nom" name="nom" type="text" maxlength="100" value="<?= e($membre['nom']) ?>" required>
        </div>
        <div class="form-field">
            <label for="prenom">Prénom <span class="required-mark">*</span></label>
            <input id="prenom" name="prenom" type="text" maxlength="100" value="<?= e($membre['prenom']) ?>" required>
        </div>
        <div class="form-field">
            <label for="date_naissance">Date de naissance <span class="required-mark">*</span></label>
            <input id="date_naissance" name="date_naissance" type="date" max="<?= e(date('Y-m-d')) ?>" value="<?= e($membre['date_naissance']) ?>" required>
        </div>
        <div class="form-field">
            <label for="sexe">Sexe <span class="required-mark">*</span></label>
            <select id="sexe" name="sexe" required>
                <option value="">Choisir une option</option>
                <?php foreach (['Femme', 'Homme', 'Autre'] as $sexe): ?>
                    <option value="<?= e($sexe) ?>"<?= $membre['sexe'] === $sexe ? ' selected' : '' ?>><?= e($sexe) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-field">
            <label for="telephone">Téléphone</label>
            <input id="telephone" name="telephone" type="tel" maxlength="30" value="<?= e($membre['telephone']) ?>" autocomplete="tel">
        </div>
        <div class="form-field">
            <label for="email">Adresse courriel</label>
            <input id="email" name="email" type="email" maxlength="150" value="<?= e($membre['email']) ?>" autocomplete="email">
        </div>
        <div class="form-field">
            <label for="date_inscription">Date d’inscription <span class="required-mark">*</span></label>
            <input id="date_inscription" name="date_inscription" type="date" value="<?= e($membre['date_inscription']) ?>" required>
        </div>
        <div class="form-field">
            <label for="statut">Statut <span class="required-mark">*</span></label>
            <select id="statut" name="statut" required>
                <?php foreach (['Actif', 'Inactif'] as $statut): ?>
                    <option value="<?= e($statut) ?>"<?= $membre['statut'] === $statut ? ' selected' : '' ?>><?= e($statut) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <div class="form-actions">
        <a class="button button-secondary" href="membres.php">Annuler</a>
        <button class="button button-primary" type="submit"><?= e($libelleBouton) ?></button>
    </div>
</form>
