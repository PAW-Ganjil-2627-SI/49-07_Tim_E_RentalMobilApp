<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\KendaraanResource;
use App\Models\Kendaraan;
use Illuminate\Http\Request;

class KendaraanController extends Controller
{
    public function index()
    {
        return KendaraanResource::collection(Kendaraan::all());
    }

    public function store(Request $request)
    {
        return new KendaraanResource(Kendaraan::create($request->all()));
    }

    public function show(Kendaraan $kendaraan)
    {
        return new KendaraanResource($kendaraan);
    }

    public function update(Request $request, Kendaraan $kendaraan)
    {
        $kendaraan->update($request->all());

        return new KendaraanResource($kendaraan);
    }

    public function destroy(Kendaraan $kendaraan)
    {
        $kendaraan->delete();

        return response()->noContent();
    }
}