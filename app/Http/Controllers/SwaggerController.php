<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SwaggerController extends Controller
{
    public function index()
    {
        return response()->file(public_path('swagger.json'));
    }
}
