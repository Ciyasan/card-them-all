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
                  <th>Monstres</th>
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
          <div class="row mb-3">
            <div class="col-md-12">
              <label class="form-label">Monstres (max 3)</label>
              <div id="monster-container">
                <!-- Les sélecteurs de monstres seront ajoutés ici -->
              </div>
              <button type="button" class="btn btn-sm btn-success mt-2" id="add-monster-btn">
                <i class="fas fa-plus"></i> Ajouter un monstre
              </button>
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
          <div class="mb-3">
            <label class="form-label">Monstres (max 3)</label>
            <div id="modal-monster-container">
              <!-- Les sélecteurs de monstres seront ajoutés ici -->
            </div>
            <button type="button" class="btn btn-sm btn-success mt-2" id="modal-add-monster-btn">
              <i class="fas fa-plus"></i> Ajouter un monstre
            </button>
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
  let monsterCount = 0;
  let modalMonsterCount = 0;
  const maxMonsters = 3;

  // Fonction pour ajouter un sélecteur de monstre (formulaire de création)
  function addMonsterSelector() {
    if (monsterCount >= maxMonsters) {
      Swal.fire({
        title: 'Limite atteinte',
        text: 'Vous ne pouvez ajouter que 3 monstres maximum',
        icon: 'warning',
        timer: 2000
      });
      return;
    }

    monsterCount++;
    const monsterDiv = $(`
      <div class="monster-selector mb-2" data-index="${monsterCount}">
        <div class="input-group">
          <select class="form-select" name="monsters[]" required>
            <option value="">-- Sélectionner un monstre --</option>
            <?php if(isset($monsters)): foreach ($monsters as $monster): ?>
              <option value="<?= $monster->id ?>"><?= esc($monster->name) ?></option>
            <?php endforeach; endif; ?>
          </select>
          <button type="button" class="btn btn-danger" onclick="removeMonsterSelector(${monsterCount})">
            <i class="fas fa-times"></i>
          </button>
        </div>
      </div>
    `);

    $('#monster-container').append(monsterDiv);
    updateAddButton();
  }

  // Fonction pour ajouter un sélecteur de monstre dans le modal
  function addModalMonsterSelector(selectedMonsterId = '') {
    if (modalMonsterCount >= maxMonsters) {
      Swal.fire({
        title: 'Limite atteinte',
        text: 'Vous ne pouvez ajouter que 3 monstres maximum',
        icon: 'warning',
        timer: 2000
      });
      return;
    }

    modalMonsterCount++;
    const monsterDiv = $(`
      <div class="modal-monster-selector mb-2" data-index="${modalMonsterCount}">
        <div class="input-group">
          <select class="form-select" name="monsters[]" required>
            <option value="">-- Sélectionner un monstre --</option>
            <?php if(isset($monsters)): foreach ($monsters as $monster): ?>
              <option value="<?= $monster->id ?>" ${selectedMonsterId == <?= $monster->id ?> ? 'selected' : ''}><?= esc($monster->name) ?></option>
            <?php endforeach; endif; ?>
          </select>
          <button type="button" class="btn btn-danger" onclick="removeModalMonsterSelector(${modalMonsterCount})">
            <i class="fas fa-times"></i>
          </button>
        </div>
      </div>
    `);

    $('#modal-monster-container').append(monsterDiv);
    
    // Sélectionner le monstre si spécifié
    if (selectedMonsterId) {
      $(`#modal-monster-container .modal-monster-selector[data-index="${modalMonsterCount}"] select`).val(selectedMonsterId);
    }
    
    updateModalAddButton();
  }

  // Fonction pour retirer un sélecteur de monstre (formulaire)
  window.removeMonsterSelector = function(index) {
    $(`.monster-selector[data-index="${index}"]`).remove();
    monsterCount--;
    updateAddButton();
  };

  // Fonction pour retirer un sélecteur de monstre (modal)
  window.removeModalMonsterSelector = function(index) {
    $(`.modal-monster-selector[data-index="${index}"]`).remove();
    modalMonsterCount--;
    updateModalAddButton();
  };

  // Mettre à jour l'état du bouton d'ajout (formulaire)
  function updateAddButton() {
    if (monsterCount >= maxMonsters) {
      $('#add-monster-btn').prop('disabled', true);
    } else {
      $('#add-monster-btn').prop('disabled', false);
    }
  }

  // Mettre à jour l'état du bouton d'ajout (modal)
  function updateModalAddButton() {
    if (modalMonsterCount >= maxMonsters) {
      $('#modal-add-monster-btn').prop('disabled', true);
    } else {
      $('#modal-add-monster-btn').prop('disabled', false);
    }
  }

  // Event listeners pour les boutons d'ajout
  $('#add-monster-btn').on('click', addMonsterSelector);
  $('#modal-add-monster-btn').on('click', function() {
    addModalMonsterSelector();
  });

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
          data: 'monsters',
          orderable: false,
          render: function(data, type, row) {
            if (!data || data.length === 0) {
              return '<span class="text-muted">Aucun monstre</span>';
            }
            let html = '<div class="d-flex gap-1">';
            data.forEach(monster => {
              const avatarUrl = monster.avatar ? base_url + monster.avatar : base_url + 'uploads/monsters/default.png';
              html += `<img src="${avatarUrl}" alt="${monster.name}" 
                       title="${monster.name}" style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px;" />`;
            });
            html += '</div>';
            return html;
          }
        },
        {
          data: null,
          orderable: false,
          render: function(data, type, row) {
            const monstersJson = JSON.stringify(row.monsters || []).replace(/"/g, '&quot;');
            return `
              <div class="btn-group" role="group">
                <button onclick='showModal(${row.id},"${row.name}",${row.id_user},${monstersJson})' class="btn btn-sm btn-warning" title="Modifier">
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
  function showModal(id, name, id_user, monsters = []) {
    $('#modalBattleTeamId').val(id);
    $('#modalNameInput').val(name);
    $('#modalIdUserInput').val(id_user);
    
    // Réinitialiser le conteneur de monstres
    $('#modal-monster-container').empty();
    modalMonsterCount = 0;
    
    // Charger les monstres existants
    if (monsters && monsters.length > 0) {
      monsters.forEach(monster => {
        addModalMonsterSelector(monster.id);
      });
    }
    
    updateModalAddButton();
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

    // Utiliser FormData pour gérer les données
    let formData = new FormData();
    formData.append('name', name);
    formData.append('id_user', id_user);
    
    // Récupérer les monstres sélectionnés
    $('#modal-monster-container select[name="monsters[]"]').each(function() {
      const monsterId = $(this).val();
      if (monsterId) {
        formData.append('monsters[]', monsterId);
      }
    });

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