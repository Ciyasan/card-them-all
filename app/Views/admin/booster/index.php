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
    <div class="col-12">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="card-title mb-0">Liste des Boosters</h5>
          <a href="<?= base_url('admin/boosters/form') ?>" class="btn btn-sm btn-outline-info" data-bs-toggle="tooltip" data-bs-placement="top" title="Ajouter un booster">
            Créer un nouveau booster
          </a>
        </div>
        <div class="card-body">
          <div class="table-responsive-lg">
            <table class="table table-striped table-hover" id="boostersTable">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Nom</th>
                  <th>Génération</th>
                  <th>Quantité de monstres</th>
                  <th>Coût</th>
                  <th>Date de création</th>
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
  </div>
</div>

<script>
  $(document).ready(function() {
    const table = $('#boostersTable').DataTable({
      processing: true,
      serverSide: true,
      ajax: {
        url: '<?= base_url('datatable/searchdatatable') ?>',
        type: 'POST',
        data: function(d) {
          d.model = 'BoosterModel';
          d[csrfName] = csrfHash;
        },
        dataSrc: function(json) {
          csrfHash = json.csrfHash || csrfHash;
          return json.data;
        }
      },
      columns: [{
          data: 'id',
          width: '50px'
        },
        {
          data: 'name',
        },
        {
          data: 'generation_name',
          defaultContent: '-'
        },
        {
          data: 'monster_quantity',
          render: function(data, type, row) {
            return data + ' monstres';
          }
        },
        {
          data: 'base_booster_cost',
          render: function(data, type, row) {
            return data + ' boosters de base';
          }
        },
        {
          data: 'created_at',
          render: function(data, type, row) {
            if (data) {
              const date = new Date(data);
              return date.toLocaleDateString('fr-FR');
            }
            return '-';
          }
        },
        {
          data: null,
          orderable: false,
          render: function(data, type, row) {
            return `
              <div class="btn-group" role="group">
                <a href="<?= base_url('admin/boosters/form/') ?>${row.id}" class="btn btn-sm btn-warning" title="Modifier">
                  <i class="fas fa-edit"></i>
                </a>
                <button onclick="deleteBooster(${row.id})" class="btn btn-sm btn-danger" title="Supprimer">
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

  // Fonction pour supprimer un booster
  function deleteBooster(id) {
    Swal.fire({
      title: 'Êtes-vous sûr ?',
      text: 'Voulez-vous vraiment supprimer ce booster ?',
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#28a745",
      cancelButtonColor: "#6c757d",
      confirmButtonText: 'Oui !',
      cancelButtonText: "Annuler",
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: '<?= base_url('/admin/boosters/delete/') ?>' + id,
          type: 'POST',
          data: {
            [csrfName]: csrfHash
          },
          success: function(response) {
            if (response.success) {
              Swal.fire({
                title: 'Succès !',
                text: response.message,
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
              });
              // Recharger le DataTable
              $('#boostersTable').DataTable().ajax.reload(null, false);
            } else {
              Swal.fire({
                title: 'Erreur !',
                text: response.message || 'Une erreur est survenue',
                icon: 'error'
              });
            }
          },
          error: function(xhr, status, error) {
            console.log('Erreur AJAX:', xhr.responseText);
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