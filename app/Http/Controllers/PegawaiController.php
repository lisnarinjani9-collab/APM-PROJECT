<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PegawaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    return view('pages.admin.pegawai.index', [
        'title'       => 'APM | Pegawai',
        'header'      => 'Pegawai',
        'breadcrumb1' => 'Pegawai',
        'breadcrumb2' => 'Index',
        'dataPegawai' => User::where('role','!=','masyarakat')->get(),
    ]);
}

    /**
     * Show the form for creating a new resource.
     */
public function create()
{
    return view('pages.admin.pegawai.create', [
        'title' => 'APM | Pegawai',
        'header' => 'Pegawai',
        'breadcrumb1' => 'Pegawai',
        'breadcrumb2' => 'Create'
    ]);
}
    

    /**
     * Store a newly created resource in storage.
     */

public function store(Request $request)
{
    $request->validate([
            'textNik'        => 'required|unique:users,nik',
            'textNama'      => 'required',
            'selectJenisKelamin' => 'required',
            'textNoTelepon'  => 'required',
            'textAlamat'     => 'required',
            'textEmail'      => 'required|unique:users,email',
            'textPassword'   => 'required'
    ]);
    $dataSimpanPegawai = [
        'nik' => $request->textNik,
        'name' => $request->textNama,
        'jeniskelamin' => $request->selectJenisKelamin,
        'notelepon' => $request->textNoTelepon,
        'alamat' => $request->textAlamat,
        'email' => $request->textEmail,
        'password' => bcrypt($request->textPassword),
        'role' => $request->selectJabatan,
    ];
    User::create($dataSimpanPegawai);
    return redirect('/pegawai');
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
        public function edit($id)
    {
        $dataPegawai = User::findOrFail($id);

        return view('pages.admin.pegawai.edit', [
            'title'       => 'APM | Edit Pegawai',
            'header'      => 'Pegawai',
            'breadcrumb1' => 'Pegawai',
            'breadcrumb2' => 'Edit Pegawai',
            'dataPegawai' => $dataPegawai
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
{
    $pegawai = User::findOrFail($id);

    $pegawai->nik = $request->textNik;
    $pegawai->name = $request->textNama;
    $pegawai->jeniskelamin = $request->selectJenisKelamin;
    $pegawai->notelepon = $request->textNoTelepon;
    $pegawai->alamat = $request->textAlamat;
    $pegawai->email = $request->textEmail;
    $pegawai->role = $request->selectJabatan;

    // Update password hanya jika diisi
    if ($request->filled('textPassword')) {
        $pegawai->password = Hash::make($request->textPassword);
    }

    $pegawai->save();

    return redirect('/pegawai');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
