<?php

/**
 * Vue partielle : Carte de monstre réutilisable
 * 
 * Variables attendues :
 * - $monster : objet Monster avec toutes ses propriétés
 * - $type : array avec les données du type (name, color, logo)
 * - $rarity : array avec les données de la rareté (name, color_background)
 * - $weaknesses : array des faiblesses du type (multiplier 0.5) (optionnel)
 * - $strengths : array des forces du type (multiplier 1.5) (optionnel)
 * 
 * @var App\Entities\Monster $monster
 * @var array $type
 * @var array $rarity
 * @var array $weaknesses
 * @var array $strengths
 */
?>

<?php
// Déterminer la couleur du texte en fonction du type
$textColor = 'text-white';
if (isset($type['name']) && strtolower($type['name']) === 'lumière') {
  $textColor = 'text-dark';
}
?>

<div class="monster-card">
  <!-- En-tête de la carte -->
  <div class="monster-card-header d-flex align-items-center justify-content-between p-3" style="background: 
    linear-gradient(to bottom, rgba(255,255,255,0.4) 0%, rgba(255,255,255,0) 20%, rgba(0,0,0,0) 50%, rgba(0,0,0,0.2) 100%),
    linear-gradient(135deg, rgba(255,255,255,0.3) 0%, transparent 30%, transparent 70%, rgba(0,0,0,0.2) 100%),
    radial-gradient(ellipse at center, rgba(255,255,255,0.5) 0%, transparent 50%),
    linear-gradient(135deg, <?= esc($type['color'] ?? '#6c757d') ?> 0%, <?= esc($type['color'] ?? '#6c757d') ?>dd 50%, <?= esc($type['color'] ?? '#6c757d') ?> 100%); 
    position: relative;">
    <div class="header-pattern"></div>
    <div class="type-logo" style="position: relative; z-index: 2;">
      <?php if (!empty($type['logo'])): ?>
        <img src="<?= base_url($type['logo']) ?>" alt="<?= esc($type['name'] ?? 'Type') ?>" class="type-logo-img">
      <?php else: ?>
        <i class="fas fa-question-circle <?= $textColor ?> type-logo-icon"></i>
      <?php endif; ?>
    </div>
    <h5 class="monster-name <?= $textColor ?> fw-bold mb-0 flex-grow-1 text-end" style="position: relative; z-index: 2; text-shadow: 1px 1px 2px rgba(0,0,0,0.3);">
      <?= esc($monster->name ?? 'Monstre Inconnu') ?>
    </h5>
  </div>

  <!-- Corps de la carte -->
  <div class="monster-card-body-wrapper" style="background-color: <?= esc($rarity['color_background'] ?? '#cccccc') ?>; position: relative; padding: 10px;">
    <div class="monster-card-body-inner" style="background: linear-gradient(135deg, #d9d9d9 0%, #c5c5c5 50%, #d9d9d9 100%); position: relative; border-radius: 12px; padding: 15px;">
      <div class="body-inner-pattern"></div>
      <!-- Image du monstre -->
      <div class="monster-image-container">
        <img
          src="<?= $monster->getAvatarUrl('/assets/img/default-monster.png') ?>"
          alt="<?= esc($monster->name ?? 'Monstre') ?>"
          class="monster-image"
          onerror="this.src='<?= base_url('/assets/img/default-monster.png') ?>'">
      </div>

      <!-- Description du monstre -->
      <?php if (!empty($monster->description)): ?>
        <div class="monster-description">
          <p class="text-dark small mb-0 text-center monster-description-text">
            <?= esc($monster->description) ?>
          </p>
        </div>
      <?php endif; ?>

      <!-- Stats du monstre -->
      <div class="monster-stats">
        <div class="stat-item text-center">
          <div class="stat-icon stat-icon-attack">
            <i class="fas fa-fist-raised fa-2x"></i>
          </div>
          <div class="stat-value fw-bold text-dark">
            <?= esc($monster->attack_power ?? 0) ?>
          </div>
          <div class="stat-label text-dark small fw-semibold">
            Attaque
          </div>
        </div>
        <div class="stat-item text-center">
          <div class="stat-icon stat-icon-health">
            <i class="fas fa-heart fa-2x"></i>
          </div>
          <div class="stat-value fw-bold text-dark">
            <?= esc($monster->health_points ?? 0) ?>
          </div>
          <div class="stat-label text-dark small fw-semibold">
            PV
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Pied de page de la carte -->
  <div class="monster-card-footer p-3" style="background: 
    linear-gradient(to bottom, rgba(255,255,255,0.4) 0%, rgba(255,255,255,0) 20%, rgba(0,0,0,0) 50%, rgba(0,0,0,0.2) 100%),
    linear-gradient(135deg, rgba(255,255,255,0.3) 0%, transparent 30%, transparent 70%, rgba(0,0,0,0.2) 100%),
    radial-gradient(ellipse at center, rgba(255,255,255,0.5) 0%, transparent 50%),
    linear-gradient(135deg, <?= esc($type['color'] ?? '#6c757d') ?> 0%, <?= esc($type['color'] ?? '#6c757d') ?>dd 50%, <?= esc($type['color'] ?? '#6c757d') ?> 100%); 
    position: relative;">
    <div class="footer-pattern"></div>
    <div class="d-flex align-items-center justify-content-between" style="position: relative; z-index: 2;">
      <!-- Faiblesses (à gauche) -->
      <div class="monster-weaknesses d-flex align-items-center gap-1">
        <?php if (!empty($weaknesses) && is_array($weaknesses)): ?>
          <small class="<?= $textColor ?> me-1" style="text-shadow: 1px 1px 2px rgba(0,0,0,0.3);">Faible:</small>
          <?php foreach (array_slice($weaknesses, 0, 3) as $weakness): ?>
            <?php if (!empty($weakness['logo'])): ?>
              <div class="weakness-icon" title="<?= esc($weakness['name'] ?? '') ?>">
                <img src="<?= base_url($weakness['logo']) ?>" alt="<?= esc($weakness['name'] ?? '') ?>" class="effectiveness-logo">
              </div>
            <?php endif; ?>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <!-- Forces (à droite) -->
      <div class="monster-strengths d-flex align-items-center gap-1">
        <?php if (!empty($strengths) && is_array($strengths)): ?>
          <small class="<?= $textColor ?> me-1" style="text-shadow: 1px 1px 2px rgba(0,0,0,0.3);">Fort:</small>
          <?php foreach (array_slice($strengths, 0, 3) as $strength): ?>
            <?php if (!empty($strength['logo'])): ?>
              <div class="strength-icon" title="<?= esc($strength['name'] ?? '') ?>">
                <img src="<?= base_url($strength['logo']) ?>" alt="<?= esc($strength['name'] ?? '') ?>" class="effectiveness-logo">
              </div>
            <?php endif; ?>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<style>
  .monster-card {
    width: 280px;
    border-radius: 15px;
    overflow: hidden;
    border: 4px solid #000;
    box-shadow:
      0 0 10px rgba(255, 255, 255, 0.3),
      0 0 20px rgba(255, 255, 255, 0.2),
      0 6px 15px rgba(0, 0, 0, 0.6),
      0 10px 30px rgba(0, 0, 0, 0.4),
      inset 0 0 0 1px rgba(255, 255, 255, 0.1);
    transition: transform 0.3s, box-shadow 0.3s;
  }

  .monster-card:hover {
    transform: translateY(-5px);
    box-shadow:
      0 0 15px rgba(255, 255, 255, 0.4),
      0 0 30px rgba(255, 255, 255, 0.3),
      0 10px 25px rgba(0, 0, 0, 0.6),
      0 15px 40px rgba(0, 0, 0, 0.5),
      inset 0 0 0 1px rgba(255, 255, 255, 0.15);
  }

  .type-logo {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    overflow: hidden;
  }

  .type-logo-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 50%;
  }

  .type-logo-icon {
    font-size: 30px;
  }

  .monster-name {
    font-size: 1.2rem;
  }

  .monster-card-body-wrapper {
    position: relative;
    overflow: hidden;
  }

  .monster-card-body-inner {
    display: flex;
    flex-direction: column;
    gap: 10px;
    overflow: hidden;
  }

  .monster-card-body-inner>* {
    position: relative;
    z-index: 2;
  }

  .monster-image-container {
    height: 180px;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .monster-image {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
    border-radius: 10px;
  }

  .monster-description {
    background-color: rgba(255, 255, 255, 0.5);
    border-radius: 8px;
    padding: 8px;
    max-height: 60px;
    overflow-y: auto;
  }

  .monster-description-text {
    font-size: 0.85rem;
    line-height: 1.3;
  }

  .monster-stats {
    height: 90px;
    display: flex;
    justify-content: space-around;
    align-items: center;
    background-color: rgba(255, 255, 255, 0.7);
    border-radius: 10px;
    padding: 12px;
  }

  .stat-item {
    padding: 5px;
  }

  .stat-icon-attack {
    color: #dc3545;
  }

  .stat-icon-health {
    color: #28a745;
  }

  .stat-value {
    font-size: 1.3rem;
    margin-top: 5px;
  }

  .monster-card-footer {
    min-height: 60px;
  }

  /* Effet brillant pour header et footer */
  .monster-card-header,
  .monster-card-footer {
    position: relative;
    overflow: hidden;
    box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.2);
  }

  /* Motif géométrique pour header, footer et body */
  .header-pattern,
  .footer-pattern,
  .body-pattern,
  .body-inner-pattern {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    opacity: 0.25;
    z-index: 1;
    background-image:
      repeating-linear-gradient(45deg, transparent, transparent 8px, rgba(255, 255, 255, 0.15) 8px, rgba(255, 255, 255, 0.15) 16px),
      repeating-linear-gradient(-45deg, transparent, transparent 8px, rgba(0, 0, 0, 0.1) 8px, rgba(0, 0, 0, 0.1) 16px);
  }

  .weakness-icon,
  .strength-icon {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    overflow: hidden;
  }

  .effectiveness-logo {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 50%;
  }
</style>