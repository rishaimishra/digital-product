<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Testimonial;
use App\Models\Youtube;
use App\Models\User;
use Carbon\Carbon;
use Auth;
use DB;
use Illuminate\Support\Facades\Redirect;
use Session;
class FrontController extends Controller
{
    public function index()
    {   
        $products = Product::where('status', 'A')->orderBy('id', 'desc')->get();
        return view('welcome', compact('products'));
    }

    public function productDetails($slug)
    {
        $product = Product::where('slug', $slug)->where('status', 'A')->firstOrFail();
        return view('product.details', compact('product'));
    }



}
