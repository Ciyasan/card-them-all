<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?= form_open_multipart('admin/monstres/save' . (isset($monster) && $monster ? '/' . $monster->id : ''), ['id' => 'monster_form']) ?>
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
          Informations
        </div>
        <div class="card-body">
          <div class="row mb-3">
            <div class="col-md-6">
              <label for="name" class="form-label">Nom <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="name" name="name"
                value="<?= old('name', $monster->name ?? '') ?>" required>
            </div>
            <div class="col-md-6">

              <div class="row mb-3">
                <label for="" class="form-label">Rareté et Type</label>
                <div class="col-md-5">
                  <select name="rarity" id="rarity" class="form-select" required>
                    <option value="" selected>Sélectionner la rareté</option>
                    <?php foreach ($rarities as $rarity): ?>
                      <option value="<?= esc($rarity['id']) ?>"
                        <?= (old('rarity', $monster->id_rarity ?? '') == $rarity['id']) ? 'selected' : '' ?>>
                        <?= esc($rarity['name']) ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="col-md-5">
                  <select name="type" id="type" class="form-select" required>
                    <option value="" selected>Sélectionner le type</option>
                    <?php foreach ($types as $type): ?>
                      <option value="<?= esc($type['id']) ?>"
                        <?= (old('type', $monster->id_type ?? '') == $type['id']) ? 'selected' : '' ?>>
                        <?= esc($type['name']) ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                  </divc>
                </div>
              </div>
            </div>

            <div class="row mb-3">
              <div class="col-md-6">
                <label for="attack_power" class="form-label">Points d'attaque <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="attack_power" name="attack_power" min="0"
                  value="<?= old('attack_power', $monster->attack_power ?? '') ?>" required>
              </div>
              <div class="col-md-6">
                <label for="health_points" class="form-label">Points de vie <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="health_points" name="health_points" min="0"
                  value="<?= old('health_points', $monster->health_points ?? '') ?>" required>
              </div>
            </div>

            <div class="row mb-3">
              <div class="col-md-4">
                <label for="evolution_stage" class="form-label">Stade d'évolution <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="evolution_stage" name="evolution_stage" min="0" max="3"
                  value="<?= old('evolution_stage', $monster->evolution_stage ?? '') ?>" required>
              </div>
              <div class="col-md-4" id="evolution_container" style="display:none">
                <label for="evolution" class="form-label">De quel monstre évolue-t-il ?</label>
                <select name="evolution" id="evolution" class="form-control">
                  <?php foreach ($monsters as $m): ?>
                    <?php if (isset($monster) && $monster && $monster->id == $m->id) continue; // Ne pas permettre l'auto-évolution 
                    ?>
                    <option value="<?= esc($m->id) ?>"
                      <?= (old('evolution', $monster->evolves_from_id ?? '') == $m->id) ? 'selected' : '' ?>>
                      <?= esc($m->name) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
                <label for="quantity" class="form-label">Combien de monstre faut-il pour son évolution ?</label>
                <input type="number" class="form-control" id="quantity" name="quantity" min="5" required
                  value="<?= old('quantity', $monster->evolution_quantity ?? '5') ?>">
              </div>
              <div class="col-md-4">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3"><?= old('description', $monster->description ?? '') ?></textarea>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-6 mb-3">
          <div class="card h-100">
            <div class="card-header">
              Avatar
            </div>
            <div class="card-body">
              <?php
              $hasAvatar = isset($monster) && $monster && $monster->hasAvatar();
              $avatarUrl = $hasAvatar ? $monster->getAvatarUrl() : base_url('/assets/img/default.png');
              ?>
              <div class="d-flex align-items-center gap-3 mb-2">
                <img src="<?= $avatarUrl ?>" alt="Avatar" id="avatarPreview" class="rounded" style="width: 100px; height: 100px; object-fit: cover;">
                <?php if ($hasAvatar): ?>
                  <button type="button" class="btn btn-danger btn-sm" id="deleteAvatarBtn" onclick="deleteAvatar(<?= $monster->id ?>)">
                    <i class="fas fa-trash"></i> Supprimer
                  </button>
                <?php endif; ?>
              </div>
              <input type="file" class="form-control" id="avatar" name="avatar" accept="image/*">
              <small class="text-muted">Formats acceptés : JPG, PNG, GIF (Max: 2MB)</small>
            </div>
          </div>
        </div>
      </div>
      <div class="row mb-3">
        <div class="col">
          <div class="d-flex justify-content-between">
            <a href="<?= base_url('admin/monstres') ?>" class="btn btn-secondary btn-lg">
              <i class="fas fa-arrow-left"></i> Annuler
            </a>
            <button type="submit" class="btn btn-lg btn-primary">
              <i class="fas fa-save"></i> Enregistrer
            </button>

          </div>
        </div>
      </div>
      <?php form_close() ?>
    </div>

    <script>
      $(document).ready(function() {
        // Initialiser l'aperçu de l'avatar
        initImagePreview('#avatar', '#avatarPreview', '<?= base_url('/assets/img/default.png') ?>', 2);
      });

      function deleteAvatar(monsterId) {
        Swal.fire({
          title: 'Supprimer l\'avatar ?',
          text: "Cette action est irréversible.",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#d33',
          cancelButtonColor: '#3085d6',
          confirmButtonText: 'Oui, supprimer',
          cancelButtonText: 'Annuler',
          reverseButtons: true
        }).then((result) => {
          if (result.isConfirmed) {
            $.ajax({
              url: '<?= base_url('admin/monstres/delete-avatar/') ?>' + monsterId,
              type: 'POST',
              headers: {
                'X-Requested-With': 'XMLHttpRequest'
              },
              data: {
                [csrfName]: csrfHash
              },
              dataType: 'json',
              success: function(response) {
                if (response.success) {
                  // Mettre à jour l'aperçu avec l'image par défaut
                  $('#avatarPreview').attr('src', '<?= base_url('/assets/img/default.png') ?>');
                  // Masquer le bouton supprimer
                  $('#deleteAvatarBtn').hide();

                  Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: response.message,
                    showConfirmButton: false,
                    timer: 2000
                  });
                } else {
                  Swal.fire({
                    title: 'Erreur !',
                    text: response.message,
                    icon: 'error',
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'OK'
                  });
                }
              },
              error: function(xhr, status, error) {
                Swal.fire({
                  title: 'Erreur !',
                  text: 'Une erreur est survenue lors de la suppression.',
                  icon: 'error',
                  confirmButtonColor: '#d33',
                  confirmButtonText: 'OK'
                });
              }
            });
          }
        });
      }

      // Fonction pour afficher/cacher le champ d'évolution
      function toggleEvolutionField() {
        var evolutionStage = document.getElementById("evolution_stage").value;
        var evolutionContainer = document.getElementById("evolution_container");

        if (evolutionStage && parseInt(evolutionStage) > 0) {
          evolutionContainer.style.display = "block";
        } else {
          evolutionContainer.style.display = "none";
        }
      }

      // Attacher l'événement au champ evolution_stage
      document.getElementById("evolution_stage").addEventListener("input", toggleEvolutionField);

      // Vérifier l'état initial au chargement de la page
      document.addEventListener("DOMContentLoaded", toggleEvolutionField);
    </script>

    <?= $this->endSection() ?>