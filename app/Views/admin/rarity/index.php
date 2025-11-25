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
                                <input type="text" class="form-control" id="name" name="name"  required>
                            </div>
                            <div class="col-md-6">
                                <label for="color_background" class="form-label">Couleur</label>
                                <input type="color" class="form-control form-control-color" id="color_background" name="color_background" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="drop_rate" class="form-label">Taux de drop </label>
                                <input type="number" class="number" name="drop_rate"   step="0.001" min="0"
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

<script>
    $(document).ready(function() {
        // Initialisation de DataTables
        const table = $('#rarityTable').DataTable({

            processing: true,
            serverSide: true,
            ajax: {
                url: '<?= base_url('datatable/searchdatatable') ?>',
                type: 'POST',
                data: model = 'RarityModel'

            },
            columns: [
                { data: 'id'},
                { data: 'name'},
                { data: 'drop_rate'},
                { data: 'color_background'}
                {
                    data: null,
                    orderable: false,
                    render: function(data, type, row) {
                        return `
                            <div class="btn-group" role="group">
                                <button onclick="showModal(${row.id},'${row.name}')"  class="btn btn-sm btn-warning" title="Modifier">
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
                url: base_url + 'assets/js/datatable/datatable-2.3.5-fr-FR.json',
            },
            order: [[0, 'desc']], // Tri par ID décroissant par défaut
            pageLength: 25,
            lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Tous"]]
        });
    });
    }
</script>

<?= $this->endSection() ?>
