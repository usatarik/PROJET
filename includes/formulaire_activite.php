<form method="post" class="content-panel form-panel">
    <?php messageErreurs($erreurs); ?>
    <div class="form-grid">
        <div class="form-field">
            <label for="nom">Nom de l’activité <span class="required-mark">*</span></label>
            <input id="nom" name="nom" type="text" maxlength="120" value="<?= e($activite['nom']) ?>" required>
        </div>
        <div class="form-field">
            <label for="entraineur">Entraîneur <span class="required-mark">*</span></label>
            <input id="entraineur" name="entraineur" type="text" maxlength="150" value="<?= e($activite['entraineur']) ?>" required>
        </div>
        <div class="form-field">
            <label for="capacite_max">Capacité maximale <span class="required-mark">*</span></label>
            <input id="capacite_max" name="capacite_max" type="number" min="1" step="1" value="<?= e($activite['capacite_max']) ?>" required>
        </div>
        <div class="form-field">
            <label for="horaire">Horaire <span class="required-mark">*</span></label>
            <input id="horaire" name="horaire" type="text" maxlength="120" placeholder="Ex. mardi et jeudi, 18 h" value="<?= e($activite['horaire']) ?>" required>
        </div>
        <div class="form-field form-field-wide">
            <label for="description">Description</label>
            <textarea id="description" name="description" maxlength="5000" rows="5"><?= e($activite['description']) ?></textarea>
        </div>
    </div>
    <div class="form-actions">
        <a class="button button-secondary" href="activites.php">Annuler</a>
        <button class="button button-primary" type="submit"><?= e($libelleBouton) ?></button>
    </div>
</form>
