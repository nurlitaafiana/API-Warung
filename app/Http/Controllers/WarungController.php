<?php

namespace App\Http\Controllers;

use App\Models\Warung;
use Illuminate\Http\Request;

class WarungController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Warung::all(); //mengambil semua data

        return response() ->json($data); //mengembalikan data dalam bentuk JSON
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = Warung::create([
            'Nama' => $request->Nama,
            'Harga' => $request->Harga,
        ]);

        return response()->json([
            'message' => 'Data berhasil ditambahkan',
            'data' => $data
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Warung $warung)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Warung $warung)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $data = Warung::find($id);

        // 👇 ini sengaja aku kasih, tapi coba kamu pikirin kenapa ini penting
        if (!$data) {
            return response()->json([
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $data->delete();

        return response()->json([
            'message' => 'Data berhasil dihapus'
        ]);        
    }
}
