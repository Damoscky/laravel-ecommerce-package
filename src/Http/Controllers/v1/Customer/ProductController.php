<?php

namespace Damoscky\Ecommerce\Http\Controllers\v1\Customer;

use Damoscky\Ecommerce\Helpers\ProcessAuditLog;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use App\Models\User;
use Damoscky\Ecommerce\Models\EcommerceUserShipping;
use Damoscky\Ecommerce\Models\EcommerceUserBilling;
use Damoscky\Ecommerce\Responser\JsonResponser;
use Damoscky\Ecommerce\Helpers\UserMgtHelper;
use Illuminate\Support\Facades\Storage;
use Damoscky\Ecommerce\Helpers\FileUploadHelper;
use Damoscky\Ecommerce\Models\Category;
use Damoscky\Ecommerce\Models\EcommerceProduct;
use Validator, Hash, DB;

class ProductController extends BaseController
{

    public function getProductsByCategories()
    {
        $categories = Category::where('is_active', 1)->get();
        collect($categories)->map(function ($producs){
            return $products = EcommerceProduct::whereIn('category_id', $categories);
        });

        // if(count($categories) == 0 ){
        //     return JsonResponser::send(true, "Record not found", [], 400);
        // }

        // foreach ($categories as $category) {
        //     # code...
        // }

        // $products = EcommerceProduct::
    }

}