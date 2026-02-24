<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware("auth");
        $this->middleware("security:auth");
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        $search = $request->query("search");
        $query = Product::query();

        if (!empty($search)) {
            $query->where("name", "LIKE", "%{$search}%");
        }

        $products = $query->paginate(8);

        return view("home", compact("products", "search"));
    }
}
