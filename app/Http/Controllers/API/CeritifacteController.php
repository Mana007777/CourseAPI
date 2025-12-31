<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Certificate;

class CertificateController extends Controller
{
    // GET /api/student/certificates
    public function index()
    {
        $certificates = auth()->user()
            ->certificates()
            ->with('course')
            ->get();

        return response()->json($certificates);
    }

    // GET /api/student/certificates/{certificate}
    public function show(Certificate $certificate)
    {
        abort_unless($certificate->user_id === auth()->id(), 403);

        $certificate->load('course');

        return response()->json($certificate);
    }
}

