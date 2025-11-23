<?php

namespace App\Http\Controllers;

use App\Models\Apply;
use App\Models\Beasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApplyController extends Controller
{
    public function index(Request $request)
    {
        $query = Apply::with('beasiswa');

        $n = 6;
        $applies = $query->paginate($n)->appends($request->all());

        return view('result', compact('applies','n'));
    }

    public function create()
    {
        $beasiswas = Beasiswa::get();
        return view('apply', compact('beasiswas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            "name" => "required|min:3",
            "email" => "required|email|unique:users,email",
            "no_hp" => "required|string|min:8|max:13",
            "semester" => "required|integer|max:8",
            "ipk" => "required|numeric",
            "beasiswa_id" => "required|exists:beasiswas,id",
            "cert" => "required|file",
            "status" => "nullable",
        ], [
            "name.min" => "Name minimal 3 characters.",
        
            "no_hp.min" => "Phone Numbaer minimal 8 character.",
            "no_hp.max" => "Phone Numbaer minimal 8 character.",
        ]);

        if ($request->hasFile('cert')) {
            $certPath = $request->file('cert')->store('certificates', 'public');
        }

        Apply::create([
            "name" => $request->name,
            "email" => $request->email,
            "no_hp" => $request->no_hp,
            "semester" => $request->semester,
            "ipk" => $request->ipk,
            "beasiswa_id" => $request->beasiswa_id,
            "cert" => $certPath ?? null,
            "status" => false,
        ]);

        return redirect()->route('apply.create')->with('success', 'You Have Applied!');
    }

    public function show(string $id)
    {
        return redirect()->route('apply.index');
    }

    public function edit(string $id)
    {
        return redirect()->route('apply.index');
    }

    public function update(Request $request, string $id)
    {
        return redirect()->route('apply.index');
    }

    public function destroy(string $id)
    {
        $daftar = Apply::findorFail($id);
        if ($daftar->cert && Storage::disk('public')->exists($daftar->cert)) {
            Storage::disk('public')->delete($daftar->cert);
        }
        $daftar->delete();
        return redirect()->route('apply.index')->with('deleted','Beasiswa Deleted');
    }
}
