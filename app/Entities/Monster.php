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
}
