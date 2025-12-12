<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?= form_open_multipart('admin/boosters/save' . (isset($booster) && $booster ? '/' . $booster['id'] : ''), ['id' => 'booster_form']) ?>
<div class="container-fluid">
  <div class="row mb-3">
    <div class="col-12">
      <div class="d-flex justify-content-between align-items-center">
        <h1 class="h3"><?= esc($page_title) ?></h1>
      </div>
      <?php if (session()->has('errors')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <ul class="mb-0">
            <?php foreach (session('errors') as $error): ?>
              <li><?= esc($error) ?></li>
            <?php endforeach; ?>
          </ul>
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

  <div class="row mb-3">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          Informations du Booster
        </div>
        <div class="card-body">
          <div class="row mb-3">
            <div class="col-md-6">
              <label for="name" class="form-label">Nom <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="name" name="name"
                value="<?= old('name', $booster['name'] ?? '') ?>" required>
            </div>
            <div class="col-md-6">
              <label for="id_generation" class="form-label">Génération <span class="text-danger">*</span></label>
              <select name="id_generation" id="id_generation" class="form-select" required>
                <option value="">Sélectionner une génération</option>
                <?php foreach ($generations as $generation): ?>
                  <option value="<?= esc($generation['id']) ?>"
                    <?= (old('id_generation', $booster['id_generation'] ?? '') == $generation['id']) ? 'selected' : '' ?>>
                    <?= esc($generation['name']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <label for="monster_quantity" class="form-label">Quantité de monstres <span class="text-danger">*</span></label>
              <input type="number" class="form-control" id="monster_quantity" name="monster_quantity" min="1"
                value="<?= old('monster_quantity', $booster['monster_quantity'] ?? '5') ?>" required>
              <small class="text-muted">Nombre de monstres dans le booster</small>
            </div>
            <div class="col-md-6">
              <label for="base_booster_cost" class="form-label">Coût du booster <span class="text-danger">*</span></label>
              <input type="number" class="form-control" id="base_booster_cost" name="base_booster_cost" min="1"
                value="<?= old('base_booster_cost', $booster['base_booster_cost'] ?? '') ?>" required>
              <small class="text-muted">Prix en booster de base</small>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-12">
              <label for="description" class="form-label">Description</label>
              <textarea class="form-control" id="description" name="description" rows="3"><?= old('description', $booster['description'] ?? '') ?></textarea>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row mb-3">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          Contenu du Booster (Monstres disponibles)
        </div>
        <div class="card-body">
          <div class="row mb-3">
            <div class="col-md-12">
              <label class="form-label">Monstres pouvant apparaître dans ce booster</label>
              <div id="monster-container">
                <?php if (isset($booster['monsters']) && !empty($booster['monsters'])): ?>
                  <?php foreach ($booster['monsters'] as $index => $monster): ?>
                    <div class="monster-selector mb-2" data-index="<?= $index + 1 ?>">
                      <div class="input-group">
                        <select class="form-select" name="monsters[]">
                          <option value="">-- Sélectionner un monstre --</option>
                          <?php foreach ($monsters as $m): ?>
                            <option value="<?= $m->id ?>" <?= $monster['id'] == $m->id ? 'selected' : '' ?>>
                              <?= esc($m->name) ?>
                            </option>
                          <?php endforeach; ?>
                        </select>
                        <button type="button" class="btn btn-danger" onclick="removeMonsterSelector(<?= $index + 1 ?>)">
                          <i class="fas fa-times"></i>
                        </button>
                      </div>
                    </div>
                  <?php endforeach; ?>
                <?php endif; ?>
              </div>
              <button type="button" class="btn btn-sm btn-success mt-2" id="add-monster-btn">
                <i class="fas fa-plus"></i> Ajouter un monstre
              </button>
              <small class="text-muted d-block mt-1">Ajoutez les monstres qui peuvent apparaître dans ce booster</small>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row mb-3">
    <div class="col">
      <div class="d-flex justify-content-between">
        <a href="<?= base_url('admin/boosters') ?>" class="btn btn-secondary btn-lg">
          <i class="fas fa-arrow-left"></i> Annuler
        </a>
        <button type="submit" class="btn btn-lg btn-primary">
          <i class="fas fa-save"></i> Enregistrer
        </button>
      </div>
    </div>
  </div>
</div>
<?= form_close() ?>

<script>
  let monsterCount = <?= isset($booster['monsters']) ? count($booster['monsters']) : 0 ?>;

  // Fonction pour ajouter un sélecteur de monstre
  function addMonsterSelector() {
    monsterCount++;
    const monsterDiv = $(`
      <div class="monster-selector mb-2" data-index="${monsterCount}">
        <div class="input-group">
          <select class="form-select" name="monsters[]">
            <option value="">-- Sélectionner un monstre --</option>
            <?php foreach ($monsters as $monster): ?>
              <option value="<?= $monster->id ?>"><?= esc($monster->name) ?></option>
            <?php endforeach; ?>
          </select>
          <button type="button" class="btn btn-danger" onclick="removeMonsterSelector(${monsterCount})">
            <i class="fas fa-times"></i>
          </button>
        </div>
      </div>
    `);

    $('#monster-container').append(monsterDiv);
  }

  // Fonction pour retirer un sélecteur de monstre
  window.removeMonsterSelector = function(index) {
    $(`.monster-selector[data-index="${index}"]`).remove();
  };

  // Event listener pour le bouton d'ajout
  $('#add-monster-btn').on('click', addMonsterSelector);

  // Validation du formulaire
  $('#booster_form').on('submit', function(e) {
    const monsterSelects = $('select[name="monsters[]"]');
    let hasMonsters = false;

    monsterSelects.each(function() {
      if ($(this).val()) {
        hasMonsters = true;
        return false; // break
      }
    });

    if (!hasMonsters) {
      e.preventDefault();
      Swal.fire({
        title: 'Attention !',
        text: 'Vous devez ajouter au moins un monstre au booster',
        icon: 'warning'
      });
      return false;
    }
  });
</script>

<?= $this->endSection() ?>