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
          <h5 class="card-title mb-0">Liste des Générations</h5>
        </div>
        <div class="card-body">
          <div class="table-responsive-lg">
            <table class="table table-striped table-hover" id="generationTable">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Nom</th>
                  <th>Logo</th>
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
          <h5 class="card-title mb-0">Créer une nouvelle génération</h5>
        </div>
        <?= form_open_multipart('admin/generation/save', ['id' => 'generation_form']) ?>
        <div class="card-body">
          <div class="row mb-3">
            <div class="col-md-6">
              <label for="name" class="form-label">Nom <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="name" name="name" value="<?= old('name', '') ?>" required>
            </div>
          </div>
          <div class="row mb-3">
            <div class="card h-100">
              <div class="card-header">
                Logo de la génération
              </div>
              <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-2">
                  <img src="<?= base_url('/assets/img/default.png') ?>" alt="Logo" id="logoPreview" class="rounded" style="width: 100px; height: 100px; object-fit: cover;">
                </div>
                <input type="file" class="form-control" id="logo" name="logo" accept="image/*">
                <small class="text-muted">Formats acceptés : JPG, PNG, GIF (Max: 2MB)</small>
              </div>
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
<div class="modal fade" id="generationModal" tabindex="-1" aria-labelledby="generationModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="generationModalLabel">Modifier la génération</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="modalForm" enctype="multipart/form-data">
        <div class="modal-body">
          <input type="hidden" id="modalGenerationId" name="id">

          <div class="mb-3">
            <label for="modalNameInput" class="form-label">Nom <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="modalNameInput" name="name" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Logo actuel</label>
            <div class="d-flex align-items-center gap-3 mb-2">
              <img src="" alt="Logo" id="modalLogoPreview" class="rounded" style="width: 100px; height: 100px; object-fit: cover;">
            </div>
          </div>

          <div class="mb-3">
            <label for="modalLogo" class="form-label">Nouveau logo (optionnel)</label>
            <input type="file" class="form-control" id="modalLogo" name="logo" accept="image/*">
            <small class="text-muted">Formats acceptés : JPG, PNG, GIF (Max: 2MB)</small>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="button" class="btn btn-primary" onclick="saveGeneration()">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  $(document).ready(function() {
    // Initialisation de DataTables
    const table = $('#generationTable').DataTable({

      processing: true,
      serverSide: true,
      ajax: {
        url: '<?= base_url('datatable/searchdatatable') ?>',
        type: 'POST',
        data: {
          model: 'GenerationModel'
        }

      },
      columns: [{
          data: 'id'
        },
        {
          data: 'name'
        },
        {
          data: null,
          orderable: false,
          searchable: false,
          render: function(data, type, row) {
            const logoUrl = data.img_url ? '<?= base_url() ?>' + data.img_url : '<?= base_url('/assets/img/default.png') ?>';
            return '<img src="' + logoUrl + '" alt="Logo" class="rounded-circle menu-avatar" onerror="this.src=\'<?= base_url('/assets/img/default.png') ?>\';">';
          }
        },
        {
          data: null,
          orderable: false,
          render: function(data, type, row) {
            return `
                            <div class="btn-group" role="group">
                                <button onclick="showModal(${row.id},'${row.name}')"  class="btn btn-sm btn-warning" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="deleteGeneration(${row.id})" class="btn btn-sm btn-danger" title="Supprimer">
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
      ], // Tri par ID décroissant par défaut
      pageLength: 25,
      lengthMenu: [
        [10, 25, 50, 100, -1],
        [10, 25, 50, 100, "Tous"]
      ]
    });
  });

  const myModal = new bootstrap.Modal('#generationModal');

  // Fonction pour afficher le modal avec toutes les données
  function showModal(id, name) {
    $('#modalGenerationId').val(id);
    $('#modalNameInput').val(name);

    // Charger le logo actuel via AJAX
    $.ajax({
      url: '<?= base_url('/admin/generation/get/') ?>' + id,
      type: 'GET',
      success: function(response) {
        if (response.success && response.data) {
          const logoUrl = response.data.img_url ? '<?= base_url() ?>' + response.data.img_url : '<?= base_url('/assets/img/default.png') ?>';
          $('#modalLogoPreview').attr('src', logoUrl);
        }
      },
      error: function() {
        $('#modalLogoPreview').attr('src', '<?= base_url('/assets/img/default.png') ?>');
      }
    });

    myModal.show();
  }

  // Fonction pour sauvegarder les modifications
  function saveGeneration() {
    let id = $('#modalGenerationId').val();
    let name = $('#modalNameInput').val();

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

    // Ajouter le fichier logo s'il existe
    let logoFile = $('#modalLogo')[0].files[0];
    if (logoFile) {
      formData.append('logo', logoFile);
    }

    $.ajax({
      url: '<?= base_url('/admin/generation/save/') ?>' + id,
      type: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      success: function(response) {
        myModal.hide();
        Swal.fire({
          title: 'Succès !',
          text: 'Génération mise à jour avec succès',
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

  // Fonction pour supprimer une génération
  function deleteGeneration(id) {
    Swal.fire({
      title: 'Êtes-vous sûr ?',
      text: 'Voulez-vous vraiment supprimer cette génération ?',
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#28a745",
      cancelButtonColor: "#6c757d",
      confirmButtonText: 'Oui !',
      cancelButtonText: "Annuler",
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: '<?= base_url('/admin/generation/delete/') ?>' + id,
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
              $('#generationTable').DataTable().ajax.reload();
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


  // Prévisualisation de l'image avant upload (formulaire création)
  document.getElementById('logo').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function(event) {
        document.getElementById('logoPreview').src = event.target.result;
      };
      reader.readAsDataURL(file);
    }
  });

  // Prévisualisation de l'image avant upload (modal modification)
  document.getElementById('modalLogo').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function(event) {
        document.getElementById('modalLogoPreview').src = event.target.result;
      };
      reader.readAsDataURL(file);
    }
  });
</script>

<?= $this->endSection() ?>