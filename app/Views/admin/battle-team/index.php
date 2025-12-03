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
          <h5 class="card-title mb-0">Liste des Équipes de Bataille</h5>
        </div>
        <div class="card-body">
          <div class="table-responsive-lg">
            <table class="table table-striped table-hover" id="battleTeamTable">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Nom</th>
                  <th>Propriétaire</th>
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
          <h5 class="card-title mb-0">Créer une nouvelle équipe de bataille</h5>
        </div>
        <?= form_open_multipart('admin/equipe-bataille/save', ['id' => 'battle_team_form']) ?>
        <div class="card-body">
          <div class="row mb-3">
            <div class="col-md-6">
              <label for="name" class="form-label">Nom <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="name" name="name" value="<?= old('name', '') ?>" required>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-md-12">
              <label for="id_user" class="form-label">Propriétaire <span class="text-danger">*</span></label>
              <select class="form-select" id="id_user" name="id_user" required>
                <option value="">-- Sélectionner un utilisateur --</option>
                <?php foreach ($users as $user): ?>
                  <option value="<?= $user->id ?>" <?= old('id_user') == $user->id ? 'selected' : '' ?>>
                    <?= esc($user->username) ?> (<?= esc($user->email) ?>)
                  </option>
                <?php endforeach; ?>
              </select>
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
<div class="modal fade" id="battleTeamModal" tabindex="-1" aria-labelledby="battleTeamModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="battleTeamModalLabel">Modifier l'équipe de bataille</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="modalForm" enctype="multipart/form-data">
        <div class="modal-body">
          <input type="hidden" id="modalBattleTeamId" name="id">

          <div class="mb-3">
            <label for="modalNameInput" class="form-label">Nom <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="modalNameInput" name="name" required>
          </div>
          <div class="mb-3">
            <label for="modalIdUserInput" class="form-label">Propriétaire <span class="text-danger">*</span></label>
            <select class="form-select" id="modalIdUserInput" name="id_user" required>
              <option value="">-- Sélectionner un utilisateur --</option>
              <?php foreach ($users as $user): ?>
                <option value="<?= $user->id ?>">
                  <?= esc($user->username) ?> (<?= esc($user->email) ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
            <button type="button" class="btn btn-primary" onclick="saveBattleTeam()">Enregistrer</button>
          </div>
      </form>
    </div>
  </div>
</div>

<script>
  $(document).ready(function() {
    // Initialisation de DataTables
    const table = $('#battleTeamTable').DataTable({
      processing: true,
      serverSide: true,
      ajax: {
        url: '<?= base_url('datatable/searchdatatable') ?>',
        type: 'POST',
        data: {
          model: 'BattleTeamModel'
        }
      },
      columns: [{
          data: 'id'
        },
        {
          data: 'name'
        },
        {
          data: 'id_user'
        },
        {
          data: null,
          orderable: false,
          render: function(data, type, row) {
            return `
              <div class="btn-group" role="group">
                <button onclick="showModal(${row.id},'${row.name}',${row.id_user})" class="btn btn-sm btn-warning" title="Modifier">
                  <i class="fas fa-edit"></i>
                </button>
                <button onclick="deleteBattleTeam(${row.id})" class="btn btn-sm btn-danger" title="Supprimer">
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

  const myModal = new bootstrap.Modal('#battleTeamModal');

  // Fonction pour afficher le modal avec toutes les données
  function showModal(id, name, id_user) {
    $('#modalBattleTeamId').val(id);
    $('#modalNameInput').val(name);
    $('#modalIdUserInput').val(id_user);
    myModal.show();
  }

  // Fonction pour sauvegarder les modifications
  function saveBattleTeam() {
    let id = $('#modalBattleTeamId').val();
    let name = $('#modalNameInput').val();
    let id_user = $('#modalIdUserInput').val();

    // Validation simple côté client
    if (!name) {
      Swal.fire({
        title: 'Erreur !',
        text: 'Le nom est obligatoire',
        icon: 'error'
      });
      return;
    }

    // Utiliser FormData pour gérer les fichiers
    let formData = new FormData();
    formData.append('name', name);
    formData.append('id_user', id_user);

    $.ajax({
      url: '<?= base_url('/admin/equipe-bataille/save/') ?>' + id,
      type: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      success: function(response) {
        myModal.hide();
        Swal.fire({
          title: 'Succès !',
          text: 'Equipe de bataille mise à jour avec succès',
          icon: 'success',
          timer: 2000,
          showConfirmButton: false
        }).then(() => {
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

  // Fonction pour supprimer une équipe de bataille
  function deleteBattleTeam(id) {
    Swal.fire({
      title: 'Êtes-vous sûr ?',
      text: 'Voulez-vous vraiment supprimer cette équipe de bataille ?',
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#28a745",
      cancelButtonColor: "#6c757d",
      confirmButtonText: 'Oui !',
      cancelButtonText: "Annuler",
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: '<?= base_url('/admin/equipe-bataille/delete/') ?>' + id,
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
              $('#battleTeamTable').DataTable().ajax.reload();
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