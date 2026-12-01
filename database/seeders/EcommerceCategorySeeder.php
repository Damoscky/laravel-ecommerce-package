<?php

namespace Damoscky\Ecommerce\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Damoscky\Ecommerce\Interfaces\UserStatusInterface;
use App\Models\User;
use Damoscky\Ecommerce\Models\Category;

class EcommerceCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $categories = [
            [
                'slug' => 'electronics',
                'name' => 'Electronics',
                'short_description' => '',
                'file_path' => '',
                'created_by' => 1,
                'is_active' => true,
                'status' => 'Approved'
            ],
            [
                'slug' => 'clothing',
                'name' => 'Clothing',
                'short_description' => '',
                'file_path' => '',
                'created_by' => 1,
                'is_active' => true,
                'status' => 'Approved'
            ],
            [
                'slug' => 'furniture',
                'name' => 'Furniture',
                'short_description' => '',
                'file_path' => '',
                'created_by' => 1,
                'is_active' => true,
                'status' => 'Approved'
            ],
            [
                'slug' => 'grocery',
                'name' => 'Grocery',
                'short_description' => '',
                'file_path' => '',
                'created_by' => 1,
                'is_active' => true,
                'status' => 'Approved'
            ],
            [
                'slug' => 'sports',
                'name' => 'Sports',
                'short_description' => '',
                'file_path' => '',
                'created_by' => 1,
                'is_active' => true,
                'status' => 'Approved'
            ],
            [
                'slug' => 'books',
                'name' => 'Books',
                'short_description' => '',
                'file_path' => '',
                'created_by' => 1,
                'is_active' => true,
                'status' => 'Approved'
            ],
        ];


        /*
         * Add Categories Items
         *
         */
        foreach ($categories as $category) {
            $newcategory = Category::where('slug', '=', $category['slug'])->first();
            if ($newcategory === null) {
                $createnewcategory = Category::create([
                    'name' => $category['name'],
                    'slug' => $category['slug'],
                    'short_description' => $category['short_description'],
                    'file_path' => $category['file_path'],
                    'created_by' => $category['created_by'],
                    'is_active' => $category['is_active'],
                    'status'   => $category['status'],
                ]);
            }
        }
    }
}
