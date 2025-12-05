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
          <h5 class="card-title mb-0">Liste des monstres</h5>
          <a href="<?= base_url('admin/monstres/form') ?>" class="btn btn-sm btn-outline-info" data-bs-toggle="tooltip" data-bs-placement="top" title="Ajouter un monstre">
            Créer un nouveau monstre
          </a>
        </div>
        <div class="card-body">
          <div class="table-responsive-lg">
            <table class="table table-striped table-hover" id="monstersTable">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Avatar</th>
                  <th>Nom</th>
                  <th>Rareté</th>
                  <th>Type</th>
                  <th>Points d'attaque</th>
                  <th>Points de vie</th>
                  <th>Stade d'évolution</th>
                  <th>Date de création</th>
                  <th data-orderable="false">Actions</th>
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
    const table = $('#monstersTable').DataTable({

      processing: true,
      serverSide: true,
      ajax: {
        url: '<?= base_url('datatable/searchdatatable') ?>',
        type: 'POST',
        data: function(d) {
          d.model = 'MonsterModel';
          d[csrfName] = csrfHash;
        },
        dataSrc: function(json) {
          // Mettre à jour le token CSRF après chaque requête
          csrfHash = json.csrfHash || csrfHash;
          return json.data;
        }
      },
      columns: [{
          data: 'id',
          width: '50px'
        },
        {
          data: null,
          orderable: false,
          searchable: false,
          render: function(data, type, row) {
            const avatarUrl = row.img_url ? '<?= base_url() ?>' + row.img_url : '<?= base_url('/assets/img/default.png') ?>';
            return '<img src="' + avatarUrl + '" alt="Avatar" class="rounded-circle menu-avatar" onerror="this.src=\'<?= base_url('/assets/img/default.png') ?>\';">';
          }
        },
        {
          data: 'name',
        },
        {
          data: 'rarity_name',
          defaultContent: '-'
        },
        {
          data: 'type_name',
          defaultContent: '-'
        },
        {
          data: 'attack_power',
        },
        {
          data: 'health_points',
        },
        {
          data: 'evolution_stage',
        },
        {
          data: 'created_at',
          render: function(data) {
            if (!data) return '-';
            const date = new Date(data);
            return date.toLocaleDateString('fr-FR');
          }
        },
        {
          data: null,
          orderable: false,
          searchable: false,
          render: function(data, type, row) {
            return `
                        <a href="<?= base_url('admin/monstres/form/') ?>${row.id}" class="btn btn-sm btn-warning" title="Modifier">
                            <i class="fas fa-edit"></i>
                        </a>
                                <button onclick="deleteMonster(${row.id})" class="btn btn-sm btn-danger" title="Supprimer">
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

  function deleteMonster(id) {
    Swal.fire({
      title: `
                        Êtes - vous sûr ? `,
      text: `
                        Voulez - vous vraiment supprimer ce monstre ? `,
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#28a745",
      cancelButtonColor: "#6c757d",
      confirmButtonText: `
                        Oui!`,
      cancelButtonText: "Annuler",
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: '<?= base_url('/admin/monstres/delete') ?>',
          type: 'POST',
          data: {
            id: id,
          },
          success: function(response) {
            if (response.success) {
              Swal.fire({
                title: 'Succès !',
                text: response.message,
                icon: 'success',
                timer: 2000,
                showConfirmButton: false,
                willClose: () => {
                  // Recharger la page quand le message se ferme
                  location.reload();
                }
              });
            } else {
              console.log(response.message)
              Swal.fire({
                title: 'Erreur !',
                text: 'Une erreur est survenue',
                icon: 'error'
              });
            }
          }
        })
      }
    });
  }
</script>

<?= $this->endSection() ?>