<?php

namespace App\Models;

use CodeIgniter\Model;

class JardinModel extends Model
{
    protected $table         = 'jardin';
    protected $returnType    = 'array';
    protected $allowedFields = ['usuario_id', 'agua'];
}