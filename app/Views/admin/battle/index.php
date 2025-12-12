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
          <h5 class="card-title mb-0">Liste des Batailles</h5>
        </div>
        <div class="card-body">
          <div class="table-responsive-lg">
            <table class="table table-striped table-hover" id="battleTable">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Équipe 1</th>
                  <th>Équipe 2</th>
                  <th>Gagnant</th>
                  <th>Type de bataille</th>
                  <th>Récompense</th>
                  <th>Date</th>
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
    // Initialisation de DataTables
    const table = $('#battleTable').DataTable({
      processing: true,
      serverSide: true,
      ajax: {
        url: '<?= base_url('datatable/searchdatatable') ?>',
        type: 'POST',
        data: {
          model: 'BattleModel'
        }
      },
      columns: [{
          data: 'id'
        },
        {
          data: 'team1_name',
          render: function(data, type, row) {
            return data || '<em class="text-muted">N/A</em>';
          }
        },
        {
          data: 'team2_name',
          render: function(data, type, row) {
            return data || '<em class="text-muted">N/A</em>';
          }
        },
        {
          data: 'winner_name',
          render: function(data, type, row) {
            return data ? '<span class="badge bg-success">' + data + '</span>' : '<em class="text-muted">N/A</em>';
          }
        },
        {
          data: 'battle_type_name',
          render: function(data, type, row) {
            return data || '<em class="text-muted">N/A</em>';
          }
        },
        {
          data: null,
          orderable: false,
          render: function(data, type, row) {
            if (row.quantity && row.id_booster) {
              return '<span class="badge bg-info">' + row.quantity + ' booster(s)</span>';
            }
            return '<em class="text-muted">Aucune</em>';
          }
        },
        {
          data: 'created_at',
          render: function(data, type, row) {
            if (data) {
              const date = new Date(data);
              return date.toLocaleString('fr-FR');
            }
            return '<em class="text-muted">N/A</em>';
          }
        },
        {
          data: null,
          orderable: false,
          render: function(data, type, row) {
            return `
              <button onclick="deleteBattle(${row.id})" class="btn btn-sm btn-danger" title="Supprimer">
                <i class="fas fa-trash-alt"></i> Supprimer
              </button>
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

  // Fonction pour supprimer une bataille
  function deleteBattle(id) {
    Swal.fire({
      title: 'Êtes-vous sûr ?',
      html: 'Voulez-vous vraiment supprimer cette bataille ?<br><strong class="text-warning">La récompense sera retirée au gagnant !</strong>',
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#dc3545",
      cancelButtonColor: "#6c757d",
      confirmButtonText: 'Oui, supprimer !',
      cancelButtonText: "Annuler",
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: '<?= base_url('/admin/batailles/delete/') ?>' + id,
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
              $('#battleTable').DataTable().ajax.reload();
            } else {
              Swal.fire({
                title: 'Erreur !',
                text: response.message || 'Une erreur est survenue',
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
