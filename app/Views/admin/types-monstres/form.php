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

    <div class="row">
        <div class="col">
            <div class="card">
                <?php
                if(!isset($type)) :
                    echo form_open_multipart('admin/types-monstres/insert');
                else:
                    echo form_open_multipart('admin/types-monstres/update'); ?>
                    <input type="hidden" name="id" value="<?= $type['id'] ?>">
                    <?php
                endif;
                ?>

                <div class="card-header h4">
                    <?php
                    if (!isset($type)) :
                    echo 'Créer un type de monstre';
                    else:
                    echo 'Modifier le type de monstre "' . esc($type['name']) . '"';
                    endif;
                    ?>
                </div>
                <div class="card-body">
                    <div class="form-floating mb-3">
                        <input id="name" class="form-control" placeholder="Nom du type" type="text" name="name" value="<?= isset($type) ? esc($type['name']) : '' ?>" required>
                        <label for="name">Nom du type de monstre</label>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="color" class="form-label">Couleur</label>
                        <input type="color" class="form-control form-control-color" id="color"
                               name="color" value="<?= isset($type) ? esc($type['color']) : '#000000' ?>" required>
                    </div>
                    <div class="col">
                        <label for="image" class="form-label">
                            Image <?= !isset($type) ? '<span class="text-danger">*</span>' : '(optionnel)' ?>
                        </label>
                        <input class="form-control <?= session('errors.image') ? 'is-invalid' : '' ?>"
                               type="file"
                               id="image"
                               name="image"
                               accept="image/*"
                                <?= !isset($type) ? 'required' : '' ?>>
                        <?php if (session('errors.image')): ?>
                            <div class="invalid-feedback"><?= session('errors.image') ?></div>
                        <?php endif; ?>
                        <?php if (isset($type) && !empty($type['logo'])): ?>
                            <small class="text-muted">Image actuelle : <img src="<?= base_url($type['logo']) ?>" style="max-height: 30px;" alt="<?= esc($type['name']) ?>"></small>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header bg-success text-white">
                                <i class="fas fa-arrow-up"></i> Forces (Efficace contre - x1.5)
                            </div>
                            <div class="card-body">
                                <div id="strengths-container">
                                    <?php
                                    $selectedStrengths = [];
                                    if (isset($type['strengths']) && !empty($type['strengths'])):
                                        foreach ($type['strengths'] as $strength):
                                            $selectedStrengths[] = $strength['id_defending_type'];
                                        endforeach;
                                    endif;
                                    ?>

                                    <?php if (!empty($selectedStrengths)): ?>
                                        <?php foreach ($selectedStrengths as $index => $strengthId): ?>
                                            <div class="strength-selector mb-2" data-index="<?= $index + 1 ?>">
                                                <div class="input-group">
                                                    <select class="form-select" name="strengths[]">
                                                        <option value="">-- Sélectionner un type --</option>
                                                        <?php foreach ($types as $t): ?>
                                                            <?php if (!isset($type['id']) || $t['id'] != $type['id']): ?>
                                                                <option value="<?= $t['id'] ?>" <?= $strengthId == $t['id'] ? 'selected' : '' ?>>
                                                                    <?= esc($t['name']) ?>
                                                                </option>
                                                            <?php endif; ?>
                                                        <?php endforeach; ?>
                                                    </select>
                                                    <button type="button" class="btn btn-danger" onclick="removeSelector('strength', <?= $index + 1 ?>)">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                                <button type="button" class="btn btn-sm btn-success mt-2" id="add-strength-btn">
                                    <i class="fas fa-plus"></i> Ajouter une force
                                </button>
                                <small class="text-muted d-block mt-1">Types contre lesquels ce type est efficace</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header bg-danger text-white">
                                <i class="fas fa-arrow-down"></i> Faiblesses (Peu efficace contre - x0.5)
                            </div>
                            <div class="card-body">
                                <div id="weaknesses-container">
                                    <?php
                                    $selectedWeaknesses = [];
                                    if (isset($type['weaknesses']) && !empty($type['weaknesses'])):
                                        foreach ($type['weaknesses'] as $weakness):
                                            $selectedWeaknesses[] = $weakness['id_defending_type'];
                                        endforeach;
                                    endif;
                                    ?>

                                    <?php if (!empty($selectedWeaknesses)): ?>
                                        <?php foreach ($selectedWeaknesses as $index => $weaknessId): ?>
                                            <div class="weakness-selector mb-2" data-index="<?= $index + 1 ?>">
                                                <div class="input-group">
                                                    <select class="form-select" name="weaknesses[]">
                                                        <option value="">-- Sélectionner un type --</option>
                                                        <?php foreach ($types as $t): ?>
                                                            <?php if (!isset($type['id']) || $t['id'] != $type['id']): ?>
                                                                <option value="<?= $t['id'] ?>" <?= $weaknessId == $t['id'] ? 'selected' : '' ?>>
                                                                    <?= esc($t['name']) ?>
                                                                </option>
                                                            <?php endif; ?>
                                                        <?php endforeach; ?>
                                                    </select>
                                                    <button type="button" class="btn btn-danger" onclick="removeSelector('weakness', <?= $index + 1 ?>)">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                                <button type="button" class="btn btn-sm btn-success mt-2" id="add-weakness-btn">
                                    <i class="fas fa-plus"></i> Ajouter une faiblesse
                                </button>
                                <small class="text-muted d-block mt-1">Types contre lesquels ce type est peu efficace</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <button class="btn btn-primary btn-lg" type="submit">
                            <i class="fas fa-save"></i> <?= isset($type) ? 'Modifier' : 'Créer' ?>
                        </button>
                        <a href="<?= base_url('admin/types-monstres') ?>" class="btn btn-secondary btn-lg">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                    </div>
                </div>
                <?= form_close() ?>
            </div>
        </div>
    </div>

<script>
    let strengthCount = <?= !empty($selectedStrengths) ? count($selectedStrengths) : 0 ?>;
    let weaknessCount = <?= !empty($selectedWeaknesses) ? count($selectedWeaknesses) : 0 ?>;

    // Types disponibles pour les selects
    const typesOptions = `
        <option value="">-- Sélectionner un type --</option>
        <?php foreach ($types as $t): ?>
            <?php if (!isset($type['id']) || $t['id'] != $type['id']): ?>
                <option value="<?= $t['id'] ?>"><?= esc($t['name']) ?></option>
            <?php endif; ?>
        <?php endforeach; ?>`;

    // Fonction pour ajouter un sélecteur de force

    function addStrengthSelector() {
        strengthCount++;
        const strengthDiv = `
            <div class="strength-selector mb-2" data-index="${strengthCount}">
                <div class="input-group">
                    <select class="form-select" name="strengths[]">
                        ${typesOptions}
                    </select>
                    <button type="button" class="btn btn-danger" onclick="removeSelector('strength', ${strengthCount})">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        `;
        document.getElementById('strengths-container').insertAdjacentHTML('beforeend', strengthDiv);
    }

    // Fonction pour ajouter un sélecteur de faiblesse

    function addWeaknessSelector() {
        weaknessCount++;
        const weaknessDiv = `
            <div class="weakness-selector mb-2" data-index="${weaknessCount}">
                <div class="input-group">
                    <select class="form-select" name="weaknesses[]">
                        ${typesOptions}
                    </select>
                    <button type="button" class="btn btn-danger" onclick="removeSelector('weakness', ${weaknessCount})">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        `;
        document.getElementById('weaknesses-container').insertAdjacentHTML('beforeend', weaknessDiv);
    }

    // Fonction pour supprimer un sélecteur
    function removeSelector(type, index) {
        const selector = document.querySelector(`.${type}-selector[data-index="${index}"]`);
        if (selector) {
            selector.remove();
        }
    }

    // Événements pour les boutons d'ajout
    document.getElementById('add-strength-btn').addEventListener('click', addStrengthSelector);
    document.getElementById('add-weakness-btn').addEventListener('click', addWeaknessSelector);


</script>

<?= $this->endSection() ?>