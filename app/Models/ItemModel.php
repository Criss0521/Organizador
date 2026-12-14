<?php

namespace App\Models;

use CodeIgniter\Model;

class ItemModel extends Model
{
    protected $table          = 'items';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'usuario_id', 'categoria_id', 'titulo', 'descripcion',
        'fecha_vencimiento', 'monto', 'completado', 'fecha_completado',
    ];

        protected $validationRules = [
        'titulo'            => 'required|max_length[120]',
        'fecha_vencimiento' => 'required|valid_date[Y-m-d]',
    ];
}