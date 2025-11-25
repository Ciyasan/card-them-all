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
                    <h5 class="card-title mb-0">Liste des raretés</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive-lg">
                        <table class="table table-striped table-hover" id="rarityTable">
                            <thead>
                            <tr>
                                <th>ID</th>
                                <th>NOM</th>
                                <th>Taux de drop</th>
                                <th>Couleur</th>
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
                    <h5 class="card-title mb-0">Créer une nouvelle rareté</h5>
                </div>
                <?= form_open('admin/rarity/insert') ?>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Nom </label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="col-md-6">
                            <label for="color_background" class="form-label">Couleur</label>
                            <input type="color" class="form-control form-control-color" id="color_background"
                                   name="color_background" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="drop_rate" class="form-label">Taux de drop </label>
                            <input type="number" class="number" name="drop_rate" step="0.001" min="0"
                                   max="1" value="0.500" id="range4">
                        </div>
                    </div>
                    <div class="col-12">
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
<!-- Modal à remplacer dans votre vue index.php -->
<div class="modal" id="modalRarity" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Modifier la rareté</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <div class="form-floating">
                        <input type="text" class="form-control" id="modalNameInput" placeholder="Nom de la rareté" data-id="">
                        <label for="modalNameInput">Nom de la rareté</label>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="modalDropInput" class="form-label">Taux de drop</label>
                    <input type="number" class="form-control" id="modalDropInput" step="0.001" min="0" max="1" placeholder="0.500">
                </div>

                <div class="mb-3">
                    <label for="modalColorInput" class="form-label">Couleur</label>
                    <input type="color" class="form-control form-control-color w-100" id="modalColorInput">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button onclick="saveRarity()" type="button" class="btn btn-primary">Sauvegarder</button>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        // Initialisation de DataTables
        var baseUrl = "<?= base_url(); ?>";
        const table = $('#rarityTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '<?= base_url('datatable/searchdatatable') ?>',
                type: 'POST',
                data: {
                    model: 'RarityModel'
                }
            },
            columns: [
                {data: 'id'},
                {data: 'name'},
                {data: 'drop_rate'},
                {
                    data: 'color_background',
                    render: function(data, type, row) {
                        return `<span style="background-color: ${data}; padding: 5px 15px; border-radius: 3px; color: white;">${data}</span>`;
                    }
                },
                {
                    data: null,
                    orderable: false,
                    render: function (data, type, row) {
                        return `
                        <div class="btn-group" role="group">
                            <button onclick="showModal(${row.id},'${row.name}', ${row.drop_rate}, '${row.color_background}')" class="btn btn-sm btn-warning" title="Modifier">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button onclick="deleteRarity(${row.id})" class="btn btn-sm btn-danger" title="Supprimer">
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

    const myModal = new bootstrap.Modal('#modalRarity');

    // Fonction pour afficher le modal avec toutes les données
    function showModal(id, name, dropRate, color) {
        $('#modalNameInput').val(name);
        $('#modalNameInput').data('id', id);
        $('#modalDropInput').val(dropRate);
        $('#modalColorInput').val(color);
        myModal.show();
    }

    // Fonction pour sauvegarder les modifications
    function saveRarity() {
        let id = $('#modalNameInput').data('id');
        let name = $('#modalNameInput').val();
        let dropRate = $('#modalDropInput').val();
        let color = $('#modalColorInput').val();

        // Validation simple côté client
        if (!name || !dropRate || !color) {
            Swal.fire({
                title: 'Erreur !',
                text: 'Tous les champs sont obligatoires',
                icon: 'error'
            });
            return;
        }

        $.ajax({
            url: '<?= base_url('/admin/rarity/update') ?>',
            type: 'POST',
            data: {
                id: id,
                name: name,
                drop_rate: dropRate,
                color_background: color
            },
            success: function(response) {
                myModal.hide();
                if (response.success) {
                    Swal.fire({
                        title: 'Succès !',
                        text: response.message,
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    });
                    // Actualiser la table
                    $('#rarityTable').DataTable().ajax.reload();
                } else {
                    console.log(response.message);
                    let errorMessage = 'Une erreur est survenue';
                    if (typeof response.message === 'object') {
                        errorMessage = Object.values(response.message).join('<br>');
                    }
                    Swal.fire({
                        title: 'Erreur !',
                        html: errorMessage,
                        icon: 'error'
                    });
                }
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

    // Fonction pour supprimer une rareté
    function deleteRarity(id) {
        Swal.fire({
            title: 'Êtes-vous sûr ?',
            text: 'Voulez-vous vraiment supprimer cette rareté ?',
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#28a745",
            cancelButtonColor: "#6c757d",
            confirmButtonText: 'Oui !',
            cancelButtonText: "Annuler",
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '<?= base_url('/admin/rarity/delete') ?>',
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
                            $('#rarityTable').DataTable().ajax.reload();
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
