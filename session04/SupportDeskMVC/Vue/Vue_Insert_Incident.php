
    <p>
        <label for="categorie_id">Catégorie :</label>
        <select name="categorie_id" id="categorie_id" required>
            <?php foreach ($categories as $categorie): ?>
                <option value="<?= (int) $categorie['id'] ?>"><?= htmlspecialchars($categorie['libelle']) ?></option>
            <?php endforeach; ?>
        </select>
    </p>

