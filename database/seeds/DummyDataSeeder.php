<?php

use Illuminate\Database\Seeder;

use App\Classes;
use App\Student;
use App\Student_class;

class DummyDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //

       // 1. Bersihin table dulu biar nggak numpuk pas di-run ulang (opsional)
        // DB::table('student_class')->truncate();

        // 2. Bikin 5 Master Class
        $classes = factory(Classes::class, 5)->create();

        // 3. Bikin 20 Master Student
        factory(Student::class, 20)->create()->each(function ($student) use ($classes) {
            
            // Ambil satu class secara acak buat ditaruh di table transaksi
            $randomClass = $classes->random();
            
            // 4. Input langsung ke table transaksi (Student_class)
            DB::table('student_class')->insert([
                // 'id'            => (string) Str::uuid(),
                'student_id'    => $student->id,
                'class_id'      => $randomClass->id,
                'major'         => $randomClass->major, // Ambil major dari master class-nya
                'created_date'  => now(),
                'modified_date' => now(),
            ]);
        });
    }
}
