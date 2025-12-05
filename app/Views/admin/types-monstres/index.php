<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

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
                    <h5 class="card-title mb-0">Liste des types de monstres</h5>
                    <a href="<?= base_url('admin/types-monstres/create') ?>" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Nouveau type
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive-lg">
                        <table class="table table-striped table-hover" id="monstertypeTable">
                            <thead>
                            <tr>
                                <th>ID</th>
                                <th>IMAGE</th>
                                <th>NOM</th>
                                <th>COULEUR</th>
                                <th>ACTIONS</th>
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

    <!-- Modal pour afficher les efficacités -->
    <div class="modal fade" id="effectivenessModal" tabindex="-1" aria-labelledby="effectivenessModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="effectivenessModalLabel">Efficacités du type : <span id="typeNameDisplay"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="fw-bold">
                                <i class="fas fa-sword text-danger"></i> En attaque
                            </h6>
                            <p class="text-muted small">Multiplicateurs quand ce type attaque d'autres types</p>
                            <div id="attackingEffectiveness" class="list-group">
                                <!-- Chargé dynamiquement -->
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-bold">
                                <i class="fas fa-shield text-primary"></i> En défense
                            </h6>
                            <p class="text-muted small">Multiplicateurs quand ce type se défend contre d'autres types</p>
                            <div id="defendingEffectiveness" class="list-group">
                                <!-- Chargé dynamiquement -->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    <a href="#" id="editTypeBtn" class="btn btn-primary">
                        <i class="fas fa-edit"></i> Modifier les efficacités
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function () {
            var baseUrl = "<?= base_url(); ?>";

            const table = $('#monstertypeTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '<?= base_url('datatable/searchdatatable') ?>',
                    type: 'POST',
                    data: {
                        model: 'MonsterTypeModel'
                    },
                    error: function(xhr, error, code) {
                        console.error('Erreur AJAX:', xhr.responseText);
                        Swal.fire({
                            title: 'Erreur !',
                            text: 'Impossible de charger les données',
                            icon: 'error'
                        });
                    }
                },
                columns: [
                    {data: 'id'},
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            const imgUrl = row.image_url
                                ? baseUrl + '/' + row.image_url
                                : baseUrl + '/assets/img/no-img.png';
                            return '<img style="height:30px;" src="' + imgUrl + '" alt="Type">';
                        }
                    },
                    {data: 'name'},
                    {
                        data: 'color',
                        render: function(data, type, row) {
                            return '<span style="background-color: ' + data + '; padding: 5px 15px; border-radius: 3px; color: white;">' + data + '</span>';
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function (data, type, row) {
                            return `
                        <div class="btn-group" role="group">
                            <button onclick="showEffectiveness(${row.id}, '${row.name}')"
                                    class="btn btn-sm btn-info"
                                    title="Voir les efficacités">
                                <i class="fas fa-chart-line"></i>
                            </button>
                            <a href="${baseUrl}/admin/types-monstres/edit/${row.id}"
                               class="btn btn-sm btn-warning"
                               title="Modifier">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button onclick="deleteMonsterType(${row.id})"
                                    class="btn btn-sm btn-danger"
                                    title="Supprimer">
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

        const effectivenessModal = new bootstrap.Modal('#effectivenessModal');

        /**
         * Affiche les efficacités d'un type dans un modal
         */
        function showEffectiveness(typeId, typeName) {
            $('#typeNameDisplay').text(typeName);
            $('#editTypeBtn').attr('href', '<?= base_url('admin/types-monstres/edit/') ?>' + typeId);

            // Afficher le modal avec un loader
            $('#attackingEffectiveness').html('<div class="text-center"><div class="spinner-border" role="status"></div></div>');
            $('#defendingEffectiveness').html('<div class="text-center"><div class="spinner-border" role="status"></div></div>');
            effectivenessModal.show();

            // Charger les données
            $.ajax({
                url: '<?= base_url('admin/types-monstres/get/') ?>' + typeId,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.success && response.data) {
                        displayEffectiveness(response.data.effectiveness);
                    } else {
                        $('#attackingEffectiveness').html('<p class="text-muted">Erreur de chargement</p>');
                        $('#defendingEffectiveness').html('<p class="text-muted">Erreur de chargement</p>');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Erreur:', xhr.responseText);
                    $('#attackingEffectiveness').html('<p class="text-danger">Erreur de chargement</p>');
                    $('#defendingEffectiveness').html('<p class="text-danger">Erreur de chargement</p>');
                }
            });
        }

        /**
         * Affiche les efficacités dans le modal
         */
        function displayEffectiveness(effectiveness) {
            // Efficacités en attaque
            let attackingHtml = '';
            if (effectiveness.attacking && effectiveness.attacking.length > 0) {
                effectiveness.attacking.forEach(function(eff) {
                    const effectClass = getEffectClass(eff.multiplier);
                    const effectIcon = getEffectIcon(eff.multiplier);
                    attackingHtml += `
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <span class="badge" style="background-color: ${eff.defending_type_color};">
                                ${eff.defending_type_name}
                            </span>
                        </div>
                        <span class="badge ${effectClass}">
                            ${effectIcon} x${eff.multiplier}
                        </span>
                    </div>
                `;
                });
            } else {
                attackingHtml = '<p class="text-muted">Aucune efficacité définie</p>';
            }
            $('#attackingEffectiveness').html(attackingHtml);

            // Efficacités en défense
            let defendingHtml = '';
            if (effectiveness.defending && effectiveness.defending.length > 0) {
                effectiveness.defending.forEach(function(eff) {
                    const effectClass = getEffectClass(eff.multiplier);
                    const effectIcon = getEffectIcon(eff.multiplier);
                    defendingHtml += `
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <span class="badge" style="background-color: ${eff.attacking_type_color};">
                                ${eff.attacking_type_name}
                            </span>
                        </div>
                        <span class="badge ${effectClass}">
                            ${effectIcon} x${eff.multiplier}
                        </span>
                    </div>
                `;
                });
            } else {
                defendingHtml = '<p class="text-muted">Aucune efficacité définie</p>';
            }
            $('#defendingEffectiveness').html(defendingHtml);
        }

        /**
         * Retourne la classe CSS selon le multiplicateur
         */
        function getEffectClass(multiplier) {
            if (multiplier >= 2) return 'bg-success';
            if (multiplier > 1) return 'bg-info';
            if (multiplier === 1) return 'bg-secondary';
            if (multiplier > 0.5) return 'bg-warning';
            return 'bg-danger';
        }

        /**
         * Retourne l'icône selon le multiplicateur
         */
        function getEffectIcon(multiplier) {
            if (multiplier >= 2) return '🔥'; // Super efficace
            if (multiplier > 1) return '✓';   // Efficace
            if (multiplier === 1) return '−'; // Normal
            if (multiplier > 0.5) return '↓'; // Peu efficace
            return '✗';                        // Pas efficace
        }

        /**
         * Supprime un type de monstre
         */
        function deleteMonsterType(id) {
            Swal.fire({
                title: 'Êtes-vous sûr ?',
                text: 'Voulez-vous vraiment supprimer ce type de monstre ? Toutes les efficacités liées seront également supprimées.',
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#6c757d",
                confirmButtonText: 'Oui, supprimer !',
                cancelButtonText: "Annuler",
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '<?= base_url('admin/types-monstres/delete/') ?>' + id,
                        type: 'POST',
                        data: {
                            <?= csrf_token() ?>: '<?= csrf_hash() ?>'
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
                                $('#monstertypeTable').DataTable().ajax.reload();
                            } else {
                                Swal.fire({
                                    title: 'Erreur !',
                                    text: response.message,
                                    icon: 'error'
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('Erreur:', xhr.responseText);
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