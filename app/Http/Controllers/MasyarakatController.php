<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Masyarakat;
use App\Models\User;


class MasyarakatController extends Controller
{
    public function index()
    {
        return view('pages.admin.masyarakat.index', [
        'title' => 'APM | Masyarakat',
        'header'     => 'Masyarakat',
        'breadcrumb1' => 'Masyarakat',
        'breadcrumb2' => 'Index',
        'dataMasyarakat' => User::where('role', 'Masyarakat')->get()
        ]);
    }
    public function create()
    {
        return view('pages.admin.masyarakat.create', [
        'title' => 'APM | Masyarakat',
        'header'     => 'Masyarakat',
        'breadcrumb1' => 'Masyarakat',
        'breadcrumb2' => 'Create'
        ]);
    } 

    public function store(Request $request)
    {
        $request->validate([
            'textNik'        => 'required|unique:users,nik',
            'textNama'      => 'required',
            'selectJenisKelamin' => 'required',
            'textNoTelepon'  => 'required',
            'textAlamat'     => 'required',
            'textEmail'      => 'required|email|unique:users,email',
            'textPassword'   => 'required'
        ]);
        $dataSimpanMasyarakat = [  
            'nik'          => $request->textNik,
            'name'         => $request->textNama,
            'jeniskelamin' => $request->selectJenisKelamin,
            'notelepon'    => $request->textNoTelepon,
            'alamat'       => $request->textAlamat, 
            'email'        => $request->textEmail,
            'password'     => bcrypt($request->textPassword),
            'role'         => 'Masyarakat'
        ];
        User::create($dataSimpanMasyarakat);
        return redirect('/masyarakat');
    }

    public function edit(string $id)
    {
        return view('pages.admin.masyarakat.edit', [
         'title' => 'APM | Masyarakat',
        'header'     => 'Masyarakat',
        'breadcrumb1' => 'Masyarakat',
        'breadcrumb2' => 'Edit',
        'dataMasyarakat'  => User::where('id', $id)->first()
        ]);
    }

    public function update(Request $request, string $id)
    {
{
    $request->validate([
        'textNik' => 'required|unique:users,nik,' . $id,
        'textNama' => 'required',
        'selectJenisKelamin' => 'required',
        'textNoTelepon' => 'required',
        'textAlamat' => 'required',
        'textEmail' => 'required|email|unique:users,email,' . $id,
    ]);

    $dataUpdate = [
        'nik'          => $request->textNik,
        'name'         => $request->textNama,
        'jeniskelamin' => $request->selectJenisKelamin,
        'notelepon'    => $request->textNoTelepon,
        'alamat'       => $request->textAlamat,
        'email'        => $request->textEmail,
    ];

    if (!empty($request->textPassword)) {
        $dataUpdate['password'] = bcrypt($request->textPassword);
    }

    User::where('id', $id)->update($dataUpdate);

    return redirect('/masyarakat');
}
    }

    public function destroy(string $id)
    {
        //
    }
}