<?php
use yii\helpers\Html;
?>

<!-- Bloc principal : formulaire de recherche + zone d'affichage des résultats -->
<div id="section-recherche" class="page-section">
    <div class="page-grid">
        <section class="panel search-panel">
            <h1 class="page-title">Recherche</h1>

            <form id="form-recherche" class="form-box">
                <div class="field">
                    <label class="field-label">Ville de départ</label>
                    <input type="text" name="depart" class="input-control" placeholder="Ex : Marseille" required>
                </div>

                <div class="field">
                    <label class="field-label">Ville d’arrivée</label>
                    <input type="text" name="arrivee" class="input-control" placeholder="Ex : Nice" required>
                </div>

                <div class="field">
                    <label class="field-label">Nombre de voyageurs</label>
                    <input type="number" name="nbPers" value="1" min="1" class="input-control">
                </div>

                <label class="field-label">
                    <input type="checkbox" name="withCorresp" value="1" checked>
                    Inclure les correspondances (jusqu’à 2 arrêts)
                </label>

                <button type="submit" class="button primary full">
                    Rechercher un voyage
                </button>
            </form>
        </section>

        <section class="panel results-panel">
            <h2 class="section-title">Résultats</h2>
            <p class="muted">Affichage des trajets directs et correspondances (jusqu’à 2 arrêts).</p>
            <div id="resultats" class="results-box">
                <p class="muted">Lancez une recherche pour afficher les voyages disponibles.</p>
            </div>
        </section>
    </div>
</div>
