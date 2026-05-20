<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\TailwindSetup;

class SetupController extends Controller
{
    public function index(Request $request)
    {

        $service = new TailwindSetup();
        $result = $service->runSetup();
        return view('reload', ['result' => $result]);
    }
}
