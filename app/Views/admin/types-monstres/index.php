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
                    <a href="<?= base_url('admin/types-monstres/form') ?>" class="btn btn-sm btn-outline-info" data-bs-toggle="tooltip" data-bs-placement="top" title="Ajouter un type">
                        Créer un nouveau type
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
                                <th>FORCE</th>
                                <th>FAIBLESSE</th>
                                <th>ACTIONS</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            foreach($alltypes as $type)
                            { ?>
                            <tr>
                                <td><?=esc($type['id']);?></td>
                                <td>
                                    <?php if(isset($type['logo'])){ ?>
                                    <img class="rounded-circle menu-avatar" src="<?= base_url($type['logo']) ?>">
                                    <?php } else { ?>
                                    <img class="rounded-circle menu-avatar" src="<?= base_url('/assets/img/default.png') ?>">
                                    <?php } ?>
                                </td>
                                <td><?=esc($type['name']);?></td>
                                <td><span style="background-color: <?=esc($type['color']);?>; padding:  5px 15px; border-radius: 3px; color: white;"><?=esc($type['color']);?></span></td>
                                <td>
                                    <?php
                                    foreach($type['effectiveness'] as $effectiveness){
                                        if($effectiveness['multiplier'] > 1){
                                            echo '<div class="d-flex align-items-center mb-1">';
                                            if($effectiveness['logo']){
                                                echo '<img class="rounded-circle me-2" title="'.$effectiveness['multiplier'].'" style="width: 24px; height: 24px;" src="'.base_url($effectiveness['logo']).'">';
                                            }
                                        }
                                    }?>
                                </td>
                                <td><?php
                                    foreach($type['effectiveness'] as $effectiveness){
                                        if($effectiveness['multiplier'] < 1){
                                            echo '<div class="d-flex align-items-center mb-1">';
                                            if($effectiveness['logo']){
                                                echo '<img class="rounded-circle me-2" title="'.$effectiveness['multiplier'].'" style="width: 24px; height: 24px;" src="'.base_url($effectiveness['logo']).'">';
                                            }
                                        }
                                    }
                                    ?></td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="<?= base_url('admin/types-monstres/edit/' . (int) $type['id']) ?>" class="btn btn-sm btn-warning" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button onclick="deleteType(<?= (int) $type['id'] ?>)" class="btn btn-sm btn-danger" title="Supprimer">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                </td>
                    </div>
                    </tr>
                    <?php } ?>
                    </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    </div>

<script>
function deleteType(id) {
    if (!confirm('Êtes-vous sûr de vouloir supprimer ce type de monstre ? Cette action est irréversible.')) {
        return;
    }

    fetch('<?= base_url('admin/types-monstres/delete') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: 'id=' + id
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert('Erreur: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Une erreur est survenue lors de la suppression.');
    });
}
</script>

<?= $this->endSection() ?>