<?php

namespace App\Http\Controllers;

use App\Http\Controllers\api_support;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

use Illuminate\Http\Request;

class file_req_controller extends Controller
{
    public function get_image_private($data){
        $as = new api_support();
        $denkripsi = $as->my_decrypt($data);
        $splitter = $as->splitter(1, $denkripsi);

        if($splitter[0] == "Gambar-Private"){
            $path = $splitter[1];
            if (!Storage::disk('local')->exists($path)) {
                abort(404);
            }
        }

        $fullPath = Storage::disk('local')->path($path);

        return response()->file($fullPath);

    }
}
