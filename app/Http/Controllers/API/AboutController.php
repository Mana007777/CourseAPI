<?php
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Http\Resources\AboutResource;

class AboutController extends Controller
{
    public function index()
    {
        $about = About::latest()->first();
        return new AboutResource($about);
    }
}

