<?php

use Illuminate\Database\Seeder;
use App\Admin;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //

        Admin::create([
            // 'id'       => 'ADM001', 
            'username' => 'admin',
            'email'    => 'admin@mail.com',
            'password' => Hash::make('123')
        ]);
    }
}
