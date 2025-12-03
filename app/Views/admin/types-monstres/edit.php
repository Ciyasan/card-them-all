<?php
// app/Views/admin/types-monstres/edit.php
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

<?= form_open_multipart('admin/types-monstres/update/' . $type['id'], ['id' => 'monsterTypeForm']) ?>
<input type="hidden" name="id" value="<?= $type['id'] ?>">

<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h3">Modifier le type : <?= esc($type['name']) ?></h1>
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
                               value="<?= old('name', esc($type['name'])) ?>"
                               required
                               maxlength="255">
                    </div>

                    <div class="mb-3">
                        <label for="color" class="form-label">Couleur (HEX) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="color"
                                   class="form-control form-control-color"
                                   id="color"
                                   name="color"
                                   value="<?= old('color', esc($type['color'])) ?>"
                                   required
                                   style="width: 60px;">
                            <input type="text"
                                   class="form-control"
                                   id="colorHex"
                                   value="<?= old('color', esc($type['color'])) ?>"
                                   readonly>
                        </div>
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
                        <?php
                        $imageUrl = !empty($type['image_url'])
                            ? base_url($type['image_url'])
                            : base_url('assets/img/no-img.png');
                        ?>
                        <img src="<?= $imageUrl ?>"
                             alt="Image du type"
                             id="imagePreview"
                             class="rounded border"
                             style="width: 150px; height: 150px; object-fit: cover;">
                        <?php if (!empty($type['image_url'])): ?>
                            <button type="button" class="btn btn-danger btn-sm" onclick="deleteImage()">
                                <i class="fas fa-trash"></i> Supprimer
                            </button>
                        <?php endif; ?>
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
                                <small>Multiplicateurs lorsque ce type <strong>attaque</strong> d'autres types.</small>
                            </p>
                            <div id="attackingEffectiveness">
                                <?php if (!empty($type['effectiveness']['attacking'])): ?>
                                    <?php foreach ($type['effectiveness']['attacking'] as $eff): ?>
                                        <div class="row mb-2 effectiveness-row">
                                            <div class="col-md-6">
                                                <select class="form-select defending-type-select" name="attacking_effectiveness[][defending_type]" required>
                                                    <option value="">-- Sélectionner --</option>
                                                    <?php foreach ($all_types as $t): ?>
                                                        <option value="<?= $t['id'] ?>" <?= $eff['id_defending_type'] == $t['id'] ? 'selected' : '' ?>>
                                                            <?= esc($t['name']) ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <input type="number"
                                                       class="form-control"
                                                       name="attacking_effectiveness[][multiplier]"
                                                       value="<?= esc($eff['multiplier']) ?>"
                                                       step="0.25"
                                                       min="0"
                                                       max="4"
                                                       required>
                                            </div>
                                            <div class="col-md-2">
                                                <button type="button" class="btn btn-danger btn-sm w-100" onclick="removeEffectiveness(this)">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                            <button type="button" class="btn btn-sm btn-success mt-2" onclick="addAttackingEffectiveness()">
                                <i class="fas fa-plus"></i> Ajouter
                            </button>
                        </div>

                        <!-- Efficacités en défense -->
                        <div class="tab-pane fade" id="defending" role="tabpanel">
                            <p class="text-muted">
                                <small>Multiplicateurs lorsque ce type <strong>se défend contre</strong> d'autres types.</small>
                            </p>
                            <div id="defendingEffectiveness">
                                <?php if (!empty($type['effectiveness']['defending'])): ?>
                                    <?php foreach ($type['effectiveness']['defending'] as $eff): ?>
                                        <div class="row mb-2 effectiveness-row">
                                            <div class="col-md-6">
                                                <select class="form-select attacking-type-select" name="defending_effectiveness[][attacking_type]" required>
                                                    <option value="">-- Sélectionner --</option>
                                                    <?php foreach ($all_types as $t): ?>
                                                        <option value="<?= $t['id'] ?>" <?= $eff['id_attacking_type'] == $t['id'] ? 'selected' : '' ?>>
                                                            <?= esc($t['name']) ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <input type="number"
                                                       class="form-control"
                                                       name="defending_effectiveness[][multiplier]"
                                                       value="<?= esc($eff['multiplier']) ?>"
                                                       step="0.25"
                                                       min="0"
                                                       max="4"
                                                       required>
                                            </div>
                                            <div class="col-md-2">
                                                <button type="button" class="btn btn-danger btn-sm w-100" onclick="removeEffectiveness(this)">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                            <button type="button" class="btn btn-sm btn-success mt-2" onclick="addDefendingEffectiveness()">
                                <i class="fas fa-plus"></i> Ajouter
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
                    <i class="fas fa-save"></i> Enregistrer
                </button>
            </div>
        </div>
    </div>
</div>
<?= form_close() ?>

<!-- Templates (identiques à create.php) -->
<template id="attackingEffectivenessTemplate">
    <div class="row mb-2 effectiveness-row">
        <div class="col-md-6">
            <select class="form-select defending-type-select" name="attacking_effectiveness[][defending_type]" required>
                <option value="">-- Sélectionner --</option>
                <?php foreach ($all_types as $t): ?>
                    <option value="<?= $t['id'] ?>"><?= esc($t['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <input type="number" class="form-control" name="attacking_effectiveness[][multiplier]" step="0.25" min="0" max="4" value="1" required>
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
                <option value="">-- Sélectionner --</option>
                <?php foreach ($all_types as $t): ?>
                    <option value="<?= $t['id'] ?>"><?= esc($t['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <input type="number" class="form-control" name="defending_effectiveness[][multiplier]" step="0.25" min="0" max="4" value="1" required>
        </div>
        <div class="col-md-2">
            <button type="button" class="btn btn-danger btn-sm w-100" onclick="removeEffectiveness(this)">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    </div>
</template>

<script>
    // Script identique à create.php
    $(document).ready(function() {
        $('#color').on('input', function() {
            $('#colorHex').val($(this).val().toUpperCase());
        });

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

    function addAttackingEffectiveness() {
        const template = document.getElementById('attackingEffectivenessTemplate');
        const clone = template.content.cloneNode(true);
        document.getElementById('attackingEffectiveness').appendChild(clone);
    }

    function addDefendingEffectiveness() {
        const template = document.getElementById('defendingEffectivenessTemplate');
        const clone = template.content.cloneNode(true);
        document.getElementById('defendingEffectiveness').appendChild(clone);
    }

    function removeEffectiveness(button) {
        $(button).closest('.effectiveness-row').remove();
    }

    function deleteImage() {
        Swal.fire({
            title: 'Supprimer l\'image ?',
            text: "Cette action est irréversible.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Oui, supprimer',
            cancelButtonText: 'Annuler'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '<?= base_url('admin/types-monstres/delete-image/') . $type['id'] ?>',
                    type: 'POST',
                    data: {
                        <?= csrf_token() ?>: '<?= csrf_hash() ?>'
                    },
                    success: function(response) {
                        if (response.success) {
                            $('#imagePreview').attr('src', '<?= base_url('assets/img/no-img.png') ?>');
                            $('.btn-danger.btn-sm').hide();
                            Swal.fire('Supprimé !', response.message, 'success');
                        } else {
                            Swal.fire('Erreur !', response.message, 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Erreur !', 'Une erreur est survenue', 'error');
                    }
                });
            }
        });
    }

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
            </div>
    `,
            icon: 'info',
            width: 600
        });
    }
</script>
<?= $this->endSection() ?>