<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// use Illuminate\Illuminate\Contracts\Support\Responsable;
use App\Http\Requests\SiswaRequest;
use App\Models\Siswa;
// use function Laravel\Prompts\confirm;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $r)
    {
        // Siswa::latest()->get();
        $siswa = Siswa::when($r->search, function ($query) use ($r) {
            $query->where('nama_lengkap', 'LIKE', '%'.$r->search.'%')
            ->orWhere('nomor_induk', 'LIKE', '%'.$r->search.'%');
        })->latest()->get();
        return view('siswa.index', compact('siswa'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $si = Siswa::get();
        return view('siswa.create',compact('si'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SiswaRequest $request)
    {
        Siswa::create($request->validated());
        return redirect()->route('siswa.index')->with('success', 'data berhasil dibuat');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $show = Siswa::findOrFail($id);
        return view('siswa.show', compact('show'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $updt =  Siswa::findOrFail($id);
        return view('siswa.edit',compact('updt'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SiswaRequest $request, string $id)
    {
        $req = Siswa::findOrFail($id);
        $req->update($request->validated());
        return redirect()->route('siswa.index')->with('success', 'berhasil');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Siswa::destroy($id);
        return redirect()->route('siswa.index')->with('success', 'berhasil di hapus');
    }
}
