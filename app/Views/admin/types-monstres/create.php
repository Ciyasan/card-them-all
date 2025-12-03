<?php
// app/Views/admin/types-monstres/create.php
?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="row mb-3">
    <div class="col-12">
        <?php if (session()->has('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= session('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->has('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= session('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= form_open_multipart('admin/types-monstres/store', ['id' => 'monsterTypeForm']) ?>
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h3">Créer un nouveau type de monstre</h1>
                <a href="<?= base_url('admin/types-monstres') ?>" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Informations de base -->
        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-header">
                    <i class="fas fa-info-circle"></i> Informations de base
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nom du type <span class="text-danger">*</span></label>
                        <input type="text"
                               class="form-control"
                               id="name"
                               name="name"
                               value="<?= old('name', '') ?>"
                               required
                               maxlength="255">
                        <small class="text-muted">Ex: Feu, Eau, Plante, etc.</small>
                    </div>

                    <div class="mb-3">
                        <label for="color" class="form-label">Couleur (HEX) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="color"
                                   class="form-control form-control-color"
                                   id="color"
                                   name="color"
                                   value="<?= old('color', '#FF0000') ?>"
                                   required
                                   style="width: 60px;">
                            <input type="text"
                                   class="form-control"
                                   id="colorHex"
                                   value="<?= old('color', '#FF0000') ?>"
                                   readonly>
                        </div>
                        <small class="text-muted">Couleur représentative du type</small>
                    </div>
                </div>
            </div>

            <!-- Image du type -->
            <div class="card mb-3">
                <div class="card-header">
                    <i class="fas fa-image"></i> Image du type
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <img src="<?= base_url('assets/img/no-img.png') ?>"
                             alt="Image du type"
                             id="imagePreview"
                             class="rounded border"
                             style="width: 150px; height: 150px; object-fit: cover;">
                    </div>
                    <input type="file"
                           class="form-control"
                           id="image"
                           name="image"
                           accept="image/*">
                    <small class="text-muted">Formats acceptés : JPG, PNG, GIF (Max: 2MB)</small>
                </div>
            </div>
        </div>

        <!-- Efficacités du type -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-chart-line"></i> Efficacités du type
                    </div>
                    <button type="button" class="btn btn-sm btn-info" onclick="showEffectivenessHelp()">
                        <i class="fas fa-question-circle"></i> Aide
                    </button>
                </div>
                <div class="card-body">
                    <ul class="nav nav-tabs" id="effectivenessTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="attacking-tab" data-bs-toggle="tab" data-bs-target="#attacking" type="button" role="tab">
                                <i class="fas fa-sword text-danger"></i> En attaque
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="defending-tab" data-bs-toggle="tab" data-bs-target="#defending" type="button" role="tab">
                                <i class="fas fa-shield text-primary"></i> En défense
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content mt-3" id="effectivenessTabContent">
                        <!-- Efficacités en attaque -->
                        <div class="tab-pane fade show active" id="attacking" role="tabpanel">
                            <p class="text-muted">
                                <small>Définissez les multiplicateurs de dégâts lorsque ce type <strong>attaque</strong> d'autres types.</small>
                            </p>
                            <div id="attackingEffectiveness">
                                <!-- Sera rempli dynamiquement -->
                            </div>
                            <button type="button" class="btn btn-sm btn-success mt-2" onclick="addAttackingEffectiveness()">
                                <i class="fas fa-plus"></i> Ajouter une efficacité
                            </button>
                        </div>

                        <!-- Efficacités en défense -->
                        <div class="tab-pane fade" id="defending" role="tabpanel">
                            <p class="text-muted">
                                <small>Définissez les multiplicateurs de dégâts lorsque ce type <strong>se défend contre</strong> d'autres types.</small>
                            </p>
                            <div id="defendingEffectiveness">
                                <!-- Sera rempli dynamiquement -->
                            </div>
                            <button type="button" class="btn btn-sm btn-success mt-2" onclick="addDefendingEffectiveness()">
                                <i class="fas fa-plus"></i> Ajouter une efficacité
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-12">
            <div class="d-flex justify-content-end gap-2">
                <a href="<?= base_url('admin/types-monstres') ?>" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Annuler
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Créer le type
                </button>
            </div>
        </div>
    </div>
</div>
<?= form_close() ?>

<!-- Templates cachés -->
<template id="attackingEffectivenessTemplate">
    <div class="row mb-2 effectiveness-row">
        <div class="col-md-6">
            <select class="form-select defending-type-select" name="attacking_effectiveness[][defending_type]" required>
                <option value="">-- Sélectionner un type défenseur --</option>
                <?php if (!empty($all_types)): ?>
                    <?php foreach ($all_types as $type): ?>
                        <option value="<?= $type['id'] ?>"><?= esc($type['name']) ?></option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>
        <div class="col-md-4">
            <input type="number"
                   class="form-control"
                   name="attacking_effectiveness[][multiplier]"
                   placeholder="Multiplicateur"
                   step="0.25"
                   min="0"
                   max="4"
                   value="1"
                   required>
        </div>
        <div class="col-md-2">
            <button type="button" class="btn btn-danger btn-sm w-100" onclick="removeEffectiveness(this)">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    </div>
</template>

<template id="defendingEffectivenessTemplate">
    <div class="row mb-2 effectiveness-row">
        <div class="col-md-6">
            <select class="form-select attacking-type-select" name="defending_effectiveness[][attacking_type]" required>
                <option value="">-- Sélectionner un type attaquant --</option>
                <?php if (!empty($all_types)): ?>
                    <?php foreach ($all_types as $type): ?>
                        <option value="<?= $type['id'] ?>"><?= esc($type['name']) ?></option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>
        <div class="col-md-4">
            <input type="number"
                   class="form-control"
                   name="defending_effectiveness[][multiplier]"
                   placeholder="Multiplicateur"
                   step="0.25"
                   min="0"
                   max="4"
                   value="1"
                   required>
        </div>
        <div class="col-md-2">
            <button type="button" class="btn btn-danger btn-sm w-100" onclick="removeEffectiveness(this)">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    </div>
</template>

<script>
    $(document).ready(function() {
        // Synchroniser le color picker avec l'input texte
        $('#color').on('input', function() {
            $('#colorHex').val($(this).val().toUpperCase());
        });

        // Prévisualisation de l'image
        $('#image').on('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    $('#imagePreview').attr('src', event.target.result);
                };
                reader.readAsDataURL(file);
            }
        });
    });

    /**
     * Ajoute une ligne d'efficacité en attaque
     */
    function addAttackingEffectiveness() {
        const template = document.getElementById('attackingEffectivenessTemplate');
        const clone = template.content.cloneNode(true);
        document.getElementById('attackingEffectiveness').appendChild(clone);
    }

    /**
     * Ajoute une ligne d'efficacité en défense
     */
    function addDefendingEffectiveness() {
        const template = document.getElementById('defendingEffectivenessTemplate');
        const clone = template.content.cloneNode(true);
        document.getElementById('defendingEffectiveness').appendChild(clone);
    }

    /**
     * Supprime une ligne d'efficacité
     */
    function removeEffectiveness(button) {
        $(button).closest('.effectiveness-row').remove();
    }

    /**
     * Affiche l'aide sur les efficacités
     */
    function showEffectivenessHelp() {
        Swal.fire({
            title: 'Guide des efficacités',
            html: `
            <div class="text-start">
                <h6>Multiplicateurs courants :</h6>
                <ul>
                    <li><strong>2.0</strong> : Super efficace (double dégâts)</li>
                    <li><strong>1.5</strong> : Efficace</li>
                    <li><strong>1.0</strong> : Normal (dégâts standards)</li>
                    <li><strong>0.5</strong> : Peu efficace (dégâts réduits)</li>
                    <li><strong>0.25</strong> : Très peu efficace</li>
                    <li><strong>0.0</strong> : Immunisé (aucun dégât)</li>
                </ul>
                <hr>
                <h6>Exemples :</h6>
                <p><strong>Type Feu en attaque :</strong></p>
                <ul>
                    <li>Contre Plante : x2.0 (super efficace)</li>
                    <li>Contre Eau : x0.5 (peu efficace)</li>
                </ul>
                <p><strong>Type Feu en défense :</strong></p>
                <ul>
                    <li>Contre Eau : x2.0 (reçoit plus de dégâts)</li>
                    <li>Contre Plante : x0.5 (reçoit moins de dégâts)</li>
                </ul>
            </div>
        `,
            icon: 'info',
            width: 600,
            confirmButtonText: 'Compris !'
        });
    }
</script>

<?= $this->endSection() ?>
