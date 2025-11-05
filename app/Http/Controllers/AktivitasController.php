<?php

namespace App\Http\Controllers;

use App\Models\Aktivitas;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class AktivitasController extends Controller
{
    function index(){
       $data= Aktivitas::latest()->get();
       return view('aktivitas.index', compact('data'));
    }

    public function create()
    {
        return view('aktivitas.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'nama_aktivitas' => 'required|string|max:255',
            'deskripsi' => 'required|string', 
            'tanggal' => 'required|date',
        ]);

        Aktivitas::create($request->all());

        return redirect()->route('aktivitas')
                         ->with('success', 'Aktivitas created successfully.');
    }
    public function edit(Aktivitas $aktivitas)
    {
        return view('aktivitas.edit', compact('aktivitas'));
    }
    public function update(Request $request, Aktivitas $aktivitas)
    {
        $request->validate([
            'nama_aktivitas' => 'required|string|max:255',
            'deskripsi' => 'required|string',
        ]);

        $aktivitas->update($request->all());

        return redirect()->route('aktivitas')
                         ->with('success', 'Aktivitas updated successfully.');
    }
    public function destroy(Aktivitas $aktivitas)
    {
        $aktivitas->delete();

        return redirect()->route('aktivitas')
                         ->with('success', 'Aktivitas deleted successfully.');
    }
    public function show(Aktivitas $aktivitas)
    {
        return view('aktivitas.show', compact('aktivitas'));
    }
}
