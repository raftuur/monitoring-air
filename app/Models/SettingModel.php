<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table = 'settings';

    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $allowedFields = [

        'level_utama_min',
        'level_utama_max',

        'level_a_min',
        'level_a_max',

        'level_b_min',
        'level_b_max',

        'created_at',
        'updated_at',

    ];

    protected $useTimestamps = false;
}