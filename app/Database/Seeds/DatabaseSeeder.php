<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call('GrupAuthSeeder');
        $this->call('UserPrototype');
        $this->call('LaporanExample');
        $this->call('InputConfig');
        $this->call('LokasiSarprasSeeder');
    }
}
