<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Favorite;

class FavoriteController extends Controller
{
    public function index(Request $r)
    {
        $userId = $r->user()->id;

        $rows = Favorite::with('package')
            ->where('user_id',$userId)
            ->get()
            ->map(fn($f) => $f->package);

        return response()->json($rows);
    }

    public function toggle(Request $r, $packageId)
    {
        $userId = $r->user()->id;

        $fav = Favorite::where('user_id',$userId)
            ->where('package_id',$packageId)
            ->first();

        if($fav){
            $fav->delete();
            return response()->json(['favorite'=>false]);
        }

        Favorite::create([
            'user_id'=>$userId,
            'package_id'=>$packageId
        ]);

        return response()->json(['favorite'=>true]);
    }
}
