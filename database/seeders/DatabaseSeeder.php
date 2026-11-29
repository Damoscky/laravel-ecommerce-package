<?php

namespace Damoscky\Ecommerce\Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Damoscky\Ecommerce\Database\Seeders\EcommerceRoleSeeder;
use Damoscky\Ecommerce\Database\Seeders\EcommercePermissionsTableSeeder;
use Damoscky\Ecommerce\Database\Seeders\EcommerceCategorySeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            EcommercePermissionsTableSeeder::class,
            EcommerceRoleSeeder::class,
            EcommerceCategorySeeder::class,
        ]);
    }
}
