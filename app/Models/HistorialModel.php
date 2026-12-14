<?php

namespace App\Models;

use CodeIgniter\Model;

class HistorialModel extends Model
{
    protected $table         = 'historial_items';
    protected $returnType    = 'array';
    protected $allowedFields = ['item_id', 'usuario_id', 'accion', 'detalle'];
}