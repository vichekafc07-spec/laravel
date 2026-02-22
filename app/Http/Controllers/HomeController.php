<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
{
    $totalCategories = DB::table('categories')->count();
    $totalProducts   = DB::table('products')->count();

    return view('dashboard_home', compact('totalCategories', 'totalProducts'));
}

}

// $arr = [1,2,3,4,5];
        // $address = '123 Rangkrol City';
        // $name = "Sorl Vichika";

        // $path = $request -> path();
        // $url = $request -> url();

        // return view('welcome',[
        //     'arr'=> $arr,
        //     'address' => $address,
        //     'names' => $name,
        //     'url' => $url,
        //     'path' => $path
        // ]);

        //  $cate = DB::table('categories')->where('name', 'LIKE', '%'.$request->name.'%')->get();
        // // dd($cate);

        // $studentsCollection = collect([
        //     [
        //         'id' => 1,
        //         'name' => 'John Doe',
        //         'dob' => '2005-05-15',
        //         'phone' => '(555) 123-4567',
        //         'address' => '123 Maple Ave, Springfield, IL'
        //     ],
        //     [
        //         'id' => 2,
        //         'name' => 'Jane Smith',
        //         'dob' => '2006-08-22',
        //         'phone' => '(555) 987-6543',
        //         'address' => '456 Oak Dr, Metropolis, NY'
        //     ],
        //     [
        //         'id' => 3,
        //         'name' => 'Sam Wilson',
        //         'dob' => '2005-11-30',
        //         'phone' => '(555) 555-0199',
        //         'address' => '789 Pine Ln, Gotham, NJ'
        //     ],
        //     [
        //         'id' => 4,
        //         'name' => 'Chanthy',
        //         'dob' => '2005-11-30',
        //         'phone' => '(555) 555-0199',
        //         'address' => '789 Pine Ln, Gotham, NJ'
        //     ]
        // ]);

        // return view('welcome',[
        //     'students' => $studentsCollection,
        //     'cate' => $cate
        // ]);
