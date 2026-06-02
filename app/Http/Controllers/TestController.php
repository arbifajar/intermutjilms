<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Faker\Factory as Faker;

class TestController extends Controller
{
    function tambah() {
        $faker = Faker::create("id_ID");
        $users = collect();
        for ($i=1; $i <= 100; $i++) { 
            $name = $faker->firstName();
            $id = $i;
            $users->push(['id' => $id, 'name' => $name]);
        }

        return view('ayam', compact('users'));
    }
}
