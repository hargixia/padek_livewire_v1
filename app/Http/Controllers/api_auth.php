<?php

namespace App\Http\Controllers;

use App\Http\Controllers\api_support;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class api_auth extends Controller
{


    public function masuk($parcel)
    {

        $data = api_support::my_decrypt($parcel);
        $datas = api_support::splitter(1,$data);

        echo $datas[1];

    }

    public function daftar($parcel){
        $as = new api_support();

        $data = $as->my_decrypt($parcel);
        $datas = $as->splitter(1,$data);
        echo $datas[0];
    }

    public function encrypt_test($parcel)
    {
        $as = new api_support();

        $data = $as->my_encrypt($parcel);
        echo $data;
    }
}
