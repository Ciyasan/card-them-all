<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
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
    <div class="col-8">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="card-title mb-0">Liste des Types de batailles</h5>
        </div>
        <div class="card-body">
          <div class="table-responsive-lg">
            <table class="table table-striped table-hover" id="battleTypeTable">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Nom</th>
                  <th>Booster</th>
                  <th>Quantité</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <!-- Chargé via AJAX par DataTables -->
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
    <div class="col-4">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="card-title mb-0">Créer un nouveau type de bataille</h5>
        </div>
        <?= form_open('admin/types-batailles/save') ?>
        <div class="card-body">
          <div class="row mb-3">
            <div class="col-md-12">
              <label for="name" class="form-label">Nom <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="name" name="name" value="<?= old('name', '') ?>" required>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-md-12">
              <label for="id_booster" class="form-label">Booster <span class="text-danger">*</span></label>
              <select class="form-select" id="id_booster" name="id_booster" required>
                <option value="">Sélectionner un booster</option>
                <?php foreach ($boosters as $booster): ?>
                  <option value="<?= $booster['id'] ?>"><?= esc($booster['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-md-12">
              <label for="quantity" class="form-label">Quantité <span class="text-danger">*</span></label>
              <input type="number" class="form-control" id="quantity" name="quantity" value="<?= old('quantity', '1') ?>" min="1" required>
            </div>
          </div>
          <div>
            <button class="btn btn-primary"
              style="--bs-btn-padding-y: 0.5rem; --bs-btn-padding-x: 9rem; --bs-btn-font-size: 1rem;"
              type="submit">Créer
            </button>
          </div>
        </div>
        <?= form_close() ?>
      </div>
    </div>
  </div>
</div>

<!-- Modal de modification -->
<div class="modal fade" id="battleTypeModal" tabindex="-1" aria-labelledby="battleTypeModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="battleTypeModalLabel">Modifier le type de bataille</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="modalForm">
        <div class="modal-body">
          <input type="hidden" id="modalBattleTypeId" name="id">

          <div class="mb-3">
            <label for="modalNameInput" class="form-label">Nom <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="modalNameInput" name="name" required>
          </div>

          <div class="mb-3">
            <label for="modalBoosterSelect" class="form-label">Booster <span class="text-danger">*</span></label>
            <select class="form-select" id="modalBoosterSelect" name="id_booster" required>
              <option value="">Sélectionner un booster</option>
              <?php foreach ($boosters as $booster): ?>
                <option value="<?= $booster['id'] ?>"><?= esc($booster['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="mb-3">
            <label for="modalQuantityInput" class="form-label">Quantité <span class="text-danger">*</span></label>
            <input type="number" class="form-control" id="modalQuantityInput" name="quantity" min="1" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="button" class="btn btn-primary" onclick="saveBattleType()">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  $(document).ready(function() {
    // Initialisation de DataTables
    const table = $('#battleTypeTable').DataTable({
      processing: true,
      serverSide: true,
      ajax: {
        url: '<?= base_url('datatable/searchdatatable') ?>',
        type: 'POST',
        data: {
          model: 'BattleTypeModel'
        }
      },
      columns: [{
          data: 'id'
        },
        {
          data: 'name'
        },
        {
          data: 'booster_name'
        },
        {
          data: 'quantity'
        },
        {
          data: null,
          orderable: false,
          render: function(data, type, row) {
            return `
              <div class="btn-group" role="group">
                <button onclick="showModal(${row.id},'${row.name}',${row.id_booster},${row.quantity})" class="btn btn-sm btn-warning" title="Modifier">
                  <i class="fas fa-edit"></i>
                </button>
                <button onclick="deleteBattleType(${row.id})" class="btn btn-sm btn-danger" title="Supprimer">
                  <i class="fas fa-trash-alt"></i>
                </button>
              </div>
            `;
          }
        }
      ],
      language: {
        url: base_url + 'assets/js/datatable/datatable-2.3.5-fr-FR.json',
      },
      order: [
        [0, 'desc']
      ],
      pageLength: 25,
      lengthMenu: [
        [10, 25, 50, 100, -1],
        [10, 25, 50, 100, "Tous"]
      ]
    });
  });

  const myModal = new bootstrap.Modal('#battleTypeModal');

  // Fonction pour afficher le modal avec toutes les données
  function showModal(id, name, id_booster, quantity) {
    $('#modalBattleTypeId').val(id);
    $('#modalNameInput').val(name);
    $('#modalBoosterSelect').val(id_booster);
    $('#modalQuantityInput').val(quantity);
    myModal.show();
  }

  // Fonction pour sauvegarder les modifications
  function saveBattleType() {
    let id = $('#modalBattleTypeId').val();
    let name = $('#modalNameInput').val();
    let id_booster = $('#modalBoosterSelect').val();
    let quantity = $('#modalQuantityInput').val();

    // Validation simple côté client
    if (!name || !id_booster || !quantity) {
      Swal.fire({
        title: 'Erreur !',
        text: 'Tous les champs sont obligatoires',
        icon: 'error'
      });
      return;
    }

    let formData = new FormData();
    formData.append('name', name);
    formData.append('id_booster', id_booster);
    formData.append('quantity', quantity);

    $.ajax({
      url: '<?= base_url('/admin/types-batailles/save/') ?>' + id,
      type: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      success: function(response) {
        myModal.hide();
        Swal.fire({
          title: 'Succès !',
          text: 'Type de bataille mis à jour avec succès',
          icon: 'success',
          timer: 2000,
          showConfirmButton: false
        }).then(() => {
          // Recharger la page pour voir les changements
          window.location.reload();
        });
      },
      error: function(xhr, status, error) {
        myModal.hide();
        Swal.fire({
          title: 'Erreur !',
          text: 'Une erreur de communication est survenue',
          icon: 'error'
        });
      }
    });
  }

  // Fonction pour supprimer un type de bataille
  function deleteBattleType(id) {
    Swal.fire({
      title: 'Êtes-vous sûr ?',
      text: 'Voulez-vous vraiment supprimer ce type de bataille ?',
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#28a745",
      cancelButtonColor: "#6c757d",
      confirmButtonText: 'Oui !',
      cancelButtonText: "Annuler",
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: '<?= base_url('/admin/types-batailles/delete/') ?>' + id,
          type: 'POST',
          success: function(response) {
            if (response.success) {
              Swal.fire({
                title: 'Succès !',
                text: response.message,
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
              });
              // Actualiser la table
              $('#battleTypeTable').DataTable().ajax.reload();
            } else {
              console.log(response.message);
              Swal.fire({
                title: 'Erreur !',
                text: 'Une erreur est survenue',
                icon: 'error'
              });
            }
          },
          error: function(xhr, status, error) {
            Swal.fire({
              title: 'Erreur !',
              text: 'Une erreur de communication est survenue',
              icon: 'error'
            });
          }
        });
      }
    });
  }
</script>

<?= $this->endSection() ?>
