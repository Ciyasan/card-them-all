<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Traits\DataTableTrait;

class GenerationModel extends Model
{
    use DataTableTrait;
    protected $table            = 'generation';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['name', 'description'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';

    // Validation
    protected $validationRules      = ['name' => 'required|string|max_length[255]', 'description' => 'permit_empty|string'];
    protected $validationMessages   = ['name' => ['required' => 'Le nom est obligatoire.', 'max_length' => 'Le nom ne peut pas dépasser 255 caractères.'], 'description' => ['string' => 'La description doit être une chaîne de caractères.']];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    public function getDataTableConfig(): array
    {
        return [
            'searchable_fields' => [
                'name',
                'description',
            ],
            'joins' => [],
            'select' => 'generation.*, (SELECT file_path FROM media WHERE media.entity_id = generation.id AND media.entity_type = "generation" LIMIT 1) as img_url',
        ];
    }
}
