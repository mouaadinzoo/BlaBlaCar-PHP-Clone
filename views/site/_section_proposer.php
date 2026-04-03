<?php
use yii\helpers\Html;
?>

<!-- Formulaire pour publier un nouveau voyage (AJAX) -->
<div id="section-proposer" class="page-section">
    <div class="page-grid single-col" style="margin-top:20px;">
        <section class="panel">
            <h2 class="section-title">Proposer un voyage (AJAX)</h2>
            <form id="form-proposer" class="form-box">
                <div class="field">
                    <label class="field-label">Ville de départ</label>
                    <input type="text" name="depart" class="input-control" required>
                </div>
                <div class="field">
                    <label class="field-label">Ville d’arrivée</label>
                    <input type="text" name="arrivee" class="input-control" required>
                </div>
                <div class="field">
                    <label class="field-label">Distance (km)</label>
                    <input type="number" name="distance" class="input-control" min="1" required>
                </div>
                <div class="field">
                    <label class="field-label">Heure de départ (HHmm)</label>
                    <input type="number" name="heuredepart" class="input-control" min="0" max="2359" required>
                </div>
                <div class="field">
                    <label class="field-label">Nombre de places maximum</label>
                    <input type="number" name="nbplacedispo" class="input-control" min="1" required>
                </div>
                <div class="field">
                    <label class="field-label">Tarif (€ / km / voyageur)</label>
                    <input type="number" name="tarif" class="input-control" min="0.1" max="5" step="0.1" required>
                </div>
                <div class="field">
                    <label class="field-label">Nombre de bagages autorisés / voyageur</label>
                    <input type="number" name="nbbagage" class="input-control" min="0" required>
                </div>
                <div class="field">
                    <label class="field-label">Type de véhicule</label>
                    <select name="idtypev" class="input-control" required>
                        <?php foreach ($typeOptions as $id => $label): ?>
                            <option value="<?= Html::encode($id) ?>"><?= Html::encode($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label class="field-label">Marque du véhicule</label>
                    <select name="idmarquev" class="input-control" required>
                        <?php foreach ($marqueOptions as $id => $label): ?>
                            <option value="<?= Html::encode($id) ?>"><?= Html::encode($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label class="field-label">Contraintes / commentaires</label>
                    <textarea name="contraintes" class="input-control" rows="3" placeholder="Animaux acceptés, non-fumeur, etc."></textarea>
                </div>
                <button type="submit" class="button primary full">Publier ce voyage</button>
            </form>
        </section>
    </div>
</div>
