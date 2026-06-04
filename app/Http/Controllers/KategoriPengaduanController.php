<?php

namespace App\Http\Controllers;

use App\Models\KategoriPengaduan;
use Illuminate\Http\Request;


class KategoriPengaduanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $dataKategori = KategoriPengaduan::all();

    return view('pages.admin.kategori.index', [
        'title' => 'APM | Kategori',
        'header' => 'Kategori',
        'breadcrumb1' => 'Kategori',
        'breadcrumb2' => 'Index',
        'dataKategori' => $dataKategori
    ]);
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    return view('pages.admin.kategori.create', [
        'title' => 'APM | Kategori',
        'header'     => 'Kategori',
        'breadcrumb1' => 'Kategori',
        'breadcrumb2' => 'Create'
    ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'textNamaKategori' => 'required|unique:kategoripengaduan,namakategori',
            'textDeskripsi' => 'required',
        ]);
        $dataSimpanKategori = [
            'namakategori' => $request->textNamaKategori,
            'deskripsi' => $request->textDeskripsi,
        ];
        KategoriPengaduan::create($dataSimpanKategori);
        return redirect('/kategori')->with('succes', 'Data Kategori Pengaduan Berhsil Ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
{
    $kategori = KategoriPengaduan::findOrFail($id);

    return view('pages.admin.kategori.edit', [
        'title' => 'APM | Kategori',
        'header' => 'Kategori',
        'breadcrumb1' => 'Kategori',
        'breadcrumb2' => 'Edit',
        'kategori' => $kategori
    ]);
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
