<?php

namespace App\Http\Controllers;

use App\Support\Referentiel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReferentielController extends Controller
{
    public function index(Request $request, string $source): JsonResponse
    {
        abort_unless(Referentiel::estAjax($source), 404);

        return response()->json(Referentiel::rechercher($source, $request->string('q')->toString()));
    }
}
