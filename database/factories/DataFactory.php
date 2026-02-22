<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Classes;
use App\Student;
use Faker\Generator as Faker;

$factory->define(Classes::class, function (Faker $faker) {
    return [
        //
        // 'id' => (string) Str::uuid(),
        'name' => $faker->randomElement(['XI-RPL-1', 'XI-TKJ-2', 'XII-MM-1']),
        'major' => $faker->randomElement(['Software Engineering', 'Multimedia', 'Network']),
    ];
});


$factory->define(Student::class, function (Faker $faker) {
    return [
        //
        // 'id' => (string) Str::uuid(),
        'username' => $faker->userName,
        'email' => $faker->unique()->safeEmail,
        'age' => $faker->numberBetween(15, 20),
        'phone_number' => $faker->numerify('08##########'),
        'picture' => 'default.png',
    ];
});
