<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class Monster extends Entity
{
    protected $datamap = [];

    protected $casts   = [
        'name'              => 'string',
        'id_rarity'         => 'int',
        'id_type'           => 'int',
        'attack_power'      => 'int',
        'health_points'     => 'int',
        'evolution_stage'   => 'int',
        'description'       => 'string',
        'created_at'        => 'datetime',
        'updated_at'        => 'datetime',
        'deleted_at'        => 'datetime',
    ];

    protected $dates   = ['created_at', 'updated_at', 'deleted_at'];

    /**
     * Récupère l'avatar du monstre (entité Media)
     *
     * @return Media|null L'instance Media de l'avatar ou null
     */
    public function getAvatar(): ?Media
    {
        $mediaModel = model('MediaModel');

        $avatar = $mediaModel
            ->where('entity_type', 'monster')
            ->where('entity_id', $this->id)
            ->first();

        return $avatar;
    }

    /**
     * Retourne l'URL de l'avatar ou une image par défaut
     *
     * @param string $default URL de l'image par défaut
     * @return string URL de l'avatar
     */
    public function getAvatarUrl(string $default = '/assets/img/default-monster.png'): string
    {
        $avatar = $this->getAvatar();

        if ($avatar && $avatar->fileExists()) {
            return $avatar->getUrl();
        }

        return base_url($default);
    }

    /**
     * Vérifie si le monstre a un avatar valide
     *
     * @return bool
     */
    public function hasAvatar(): bool
    {
        $avatar = $this->getAvatar();
        return $avatar !== null && $avatar->fileExists();
    }

    /**
     * Supprime l'avatar du monstre
     *
     * @return bool Succès de la suppression
     */
    public function deleteAvatar(): bool
    {
        $avatar = $this->getAvatar();

        if ($avatar === null) {
            return false;
        }

        return $avatar->delete();
    }
}
