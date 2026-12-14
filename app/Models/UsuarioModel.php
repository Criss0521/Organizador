<?php

namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    protected $table         = 'usuarios';
    protected $returnType    = 'array';
    protected $allowedFields = ['nombre', 'email', 'password_hash'];
}