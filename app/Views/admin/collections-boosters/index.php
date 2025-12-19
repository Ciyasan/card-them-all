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
            <div class="col">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-item-center">
                        <h5 class="card-title mb-0">Liste des collections de boosters</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive-lg">
                            <table class="table table-striped table-hover" id="boostercollection">
                                <thead>
                                <tr>
                                    <th>Utilisateur</th>
                                    <th>Booster</th>
                                    <th>Quantité</th>
                                    <th>Date de création</th>
                                    <th>Date de mise à jour</th>
                                    <th>ACTION</th>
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
        $(document).ready(function () {
            // Initialisation de DataTables
            var baseUrl = "<?= base_url(); ?>";
            const table = $('#boostercollection').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '<?= base_url('datatable/searchdatatable') ?>',
                    type: 'POST',
                    data: {
                        model: 'BoosterCollectionModel'
                    }
                },
                columns: [
                    {data: 'users.username'},
                    {data: 'booster.name'},
                    {data: 'quantity'},
                    {data: 'created_at'},
                    {data: 'updated_at'},
                    {
                        data: null,
                        orderable: false,
                        render: function (data, type, row) {
                            return `
                        <div class="btn">
                            <button onclick="deleteCollectionBooster(${row.id})" class="btn btn-sm btn-danger" title="Supprimer">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    `;
                        }
                    }
                ],
                language: {
                    url: baseUrl + 'assets/js/datatable/datatable-2.3.5-fr-FR.json',
                },
                order: [[0, 'desc']],
                pageLength: 10,
                lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Tous"]]
            });
        });

        // Fonction pour supprimer une collection de booster
        function deleteCollectionBooster(id) {
            Swal.fire({
                title: 'Êtes-vous sûr ?',
                text: 'Voulez-vous vraiment supprimer cette collection ?',
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#28a745",
                cancelButtonColor: "#6c757d",
                confirmButtonText: 'Oui !',
                cancelButtonText: "Annuler",
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '<?= base_url('/admin/collections-boosters/delete') ?>',
                        type: 'POST',
                        data: {
                            id: id,
                        },
                        success: function (response) {
                            if (response.success) {
                                Swal.fire({
                                    title: 'Succès !',
                                    text: response.message,
                                    icon: 'success',
                                    timer: 2000,
                                    showConfirmButton: false
                                });
                                // Actualiser la table
                                $('#boostercollection').DataTable().ajax.reload();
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