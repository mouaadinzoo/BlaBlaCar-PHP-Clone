<!-- Section inscription (appel AJAX vers inscription-ajax) -->
<div id="section-inscription" class="page-section">
    <div class="page-grid single-col" style="margin-top:20px;">
        <section class="panel">
            <h2 class="section-title">Inscription (AJAX)</h2>
            <form id="form-inscription" class="form-box">
                <div class="field">
                    <label class="field-label">Pseudo</label>
                    <input type="text" name="pseudo" class="input-control" required>
                </div>
                <div class="field">
                    <label class="field-label">Mot de passe</label>
                    <input type="password" name="pass" class="input-control" required>
                </div>
                <div class="field">
                    <label class="field-label">Nom</label>
                    <input type="text" name="nom" class="input-control" required>
                </div>
                <div class="field">
                    <label class="field-label">Prénom</label>
                    <input type="text" name="prenom" class="input-control" required>
                </div>
                <div class="field">
                    <label class="field-label">Adresse mail</label>
                    <input type="email" name="mail" class="input-control" required>
                </div>
                <div class="field">
                    <label class="field-label">URL de photo (optionnel)</label>
                    <input type="url" name="photo" class="input-control" placeholder="https://...">
                </div>
                <div class="field">
                    <label class="field-label">Permis (numéro, optionnel)</label>
                    <input type="number" name="permis" class="input-control" min="0">
                </div>
                <button type="submit" class="button primary full">Créer mon compte</button>
            </form>
        </section>
    </div>
</div>
