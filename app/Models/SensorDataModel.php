<?php

namespace App\Models;

use CodeIgniter\Model;

class SensorDataModel extends Model
{
    protected $table = 'sensor_data';

    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $allowedFields = [
        'level_utama',
        'level_a',
        'level_b',
        'flow_a',
        'flow_b',
        'volume_a',
        'volume_b',
        'valve_a',
        'valve_b',
        'pump',
        'mode',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = false;
}