<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Masyarakat;

class MasyarakatController extends Controller
{
    public function index()
    {
        return view('pages.admin.masyarakat.index', [
        'title' => 'APM | Masyarakat',
        'header'     => 'Masyarakat',
        'breadcrumb1' => 'Masyarakat',
        'breadcrumb2' => 'Index'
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
        //
    }

    public function edit(string $id)
    {
        return view('pages.admin.masyarakat.edit', [
         'title' => 'APM | Masyarakat',
        'header'     => 'Masyarakat',
        'breadcrumb1' => 'Masyarakat',
        'breadcrumb2' => 'Edit'
        ]);
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}