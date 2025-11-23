<?php

namespace App\Http\Controllers;

use App\Models\Beasiswa;
use Illuminate\Http\Request;

class BeasiswaController extends Controller
{
    public function index()
    {
        $beasiswas = Beasiswa::get();
        return view('beasiswa', compact('beasiswas'));
    }

    public function create()
    {
        return redirect()->route('beasiswa.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            "name" => "required",
            "desc" => "required",
        ]);

        $data = $request->all();
        Beasiswa::create($data);

        return redirect()->route('beasiswa.index')->with('success','Terbuatlah Data Baru');
    }

    public function show(string $id)
    {
        return redirect()->route('beasiswa.index');
    }

    public function edit(string $id)
    {
        return redirect()->route('beasiswa.index');
    }

    public function update(Request $request, string $id)
    {
        return redirect()->route('beasiswa.index');
    }

    public function destroy(string $id)
    {
        $beasiswa = Beasiswa::findOrFail($id);
        $beasiswa->delete();
        return redirect()->route('beasiswa.index')->with('deleted', 'Data Deleted');
    }
}
