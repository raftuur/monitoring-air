<?php

namespace Tests;

use App\Services\AutoControlService;
use CodeIgniter\Test\CIUnitTestCase;

class AutoControlTest extends CIUnitTestCase
{
    public function testLogikaAutoControl()
    {
        $service = new AutoControlService();

        $cases = [

            // 1. Toren utama rendah
            [
                'sensor' => [
                    'level_utama' => 50,
                    'level_a' => 40,
                    'level_b' => 30,
                ],
                'expected' => [
                    'pump' => 'ON',
                    'valve_a' => 'CLOSE',
                    'valve_b' => 'CLOSE',
                ],
            ],

            // 2. Hanya Toren A rendah
            [
                'sensor' => [
                    'level_utama' => 80,
                    'level_a' => 50,
                    'level_b' => 70,
                ],
                'expected' => [
                    'pump' => 'OFF',
                    'valve_a' => 'OPEN',
                    'valve_b' => 'CLOSE',
                ],
            ],

            // 3. Hanya Toren B rendah
            [
                'sensor' => [
                    'level_utama' => 80,
                    'level_a' => 70,
                    'level_b' => 50,
                ],
                'expected' => [
                    'pump' => 'OFF',
                    'valve_a' => 'CLOSE',
                    'valve_b' => 'OPEN',
                ],
            ],

            // 4. A lebih rendah dari B
            [
                'sensor' => [
                    'level_utama' => 80,
                    'level_a' => 30,
                    'level_b' => 50,
                ],
                'expected' => [
                    'pump' => 'OFF',
                    'valve_a' => 'OPEN',
                    'valve_b' => 'CLOSE',
                ],
            ],

            // 5. B lebih rendah dari A
            [
                'sensor' => [
                    'level_utama' => 80,
                    'level_a' => 50,
                    'level_b' => 30,
                ],
                'expected' => [
                    'pump' => 'OFF',
                    'valve_a' => 'CLOSE',
                    'valve_b' => 'OPEN',
                ],
            ],

            // 6. A dan B sama-sama rendah
            [
                'sensor' => [
                    'level_utama' => 80,
                    'level_a' => 40,
                    'level_b' => 40,
                ],
                'expected' => [
                    'pump' => 'OFF',
                    'valve_a' => 'OPEN',
                    'valve_b' => 'OPEN',
                ],
            ],

            // 7. A sudah 95%
            [
                'sensor' => [
                    'level_utama' => 80,
                    'level_a' => 95,
                    'level_b' => 40,
                ],
                'expected' => [
                    'pump' => 'OFF',
                    'valve_a' => 'CLOSE',
                    'valve_b' => 'OPEN',
                ],
            ],

            // 8. B sudah 95%
            [
                'sensor' => [
                    'level_utama' => 80,
                    'level_a' => 40,
                    'level_b' => 95,
                ],
                'expected' => [
                    'pump' => 'OFF',
                    'valve_a' => 'OPEN',
                    'valve_b' => 'CLOSE',
                ],
            ],

            // 9. A dan B sudah 95%
            [
                'sensor' => [
                    'level_utama' => 80,
                    'level_a' => 95,
                    'level_b' => 95,
                ],
                'expected' => [
                    'pump' => 'OFF',
                    'valve_a' => 'CLOSE',
                    'valve_b' => 'CLOSE',
                ],
            ],

            // 10. Toren utama mencapai 95%
            [
                'sensor' => [
                    'level_utama' => 95,
                    'level_a' => 70,
                    'level_b' => 70,
                ],
                'expected' => [
                    'pump' => 'OFF',
                    'valve_a' => 'CLOSE',
                    'valve_b' => 'CLOSE',
                ],
            ],
        ];

        foreach ($cases as $index => $case) {

            $result = $service->processAuto($case['sensor']);

            $this->assertSame(
                $case['expected']['pump'],
                $result['pump'],
                'Test pump gagal pada kasus ' . ($index + 1)
            );

            $this->assertSame(
                $case['expected']['valve_a'],
                $result['valve_a'],
                'Test valve A gagal pada kasus ' . ($index + 1)
            );

            $this->assertSame(
                $case['expected']['valve_b'],
                $result['valve_b'],
                'Test valve B gagal pada kasus ' . ($index + 1)
            );
        }
    }
}