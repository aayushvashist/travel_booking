<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;


class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::all();
        return view('frontend.packages.index', compact('packages'));
    }
}
