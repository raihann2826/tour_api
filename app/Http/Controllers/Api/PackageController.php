<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Package;

class PackageController extends Controller
{
    public function index(Request $r)
    {
        $q = $r->query('q');
        $kategori = $r->query('kategori');

        $data = Package::query();

        if($kategori){
            $data->where('kategori', $kategori);
        }
        if($q){
            $data->where(function($s) use ($q){
                $s->where('nama','like',"%$q%")
                  ->orWhere('lokasi','like',"%$q%");
            });
        }

        return response()->json($data->get());
    }

    public function show($id)
    {
        $p = Package::findOrFail($id);
        return response()->json($p);
    }

}
