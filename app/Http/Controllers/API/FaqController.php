<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Http\Resources\FaqResource;

class FaqController extends Controller
{
    public function index()
    {
        return FaqResource::collection(
            Faq::orderBy('order')->get()
        );
    }
}

