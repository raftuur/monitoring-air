<?php

namespace App\Models;

use CodeIgniter\Model;

class ControlModel extends Model
{
    protected $table = 'control';

    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $allowedFields = [
        'mode',
        'pump',
        'valve_a',
        'valve_b',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = false;
}