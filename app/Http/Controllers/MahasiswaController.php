<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('mahasiswa.index')->with([
            'mahasiswa' => Mahasiswa::all(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('mahasiswa.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate ([
            'nim' => 'required|min:9|max:9',
            'nama' => 'required|min:3',
            'jurusan' => 'required|min:3',
            'gambar' => 'required|image|mimes:jpg,png,jpeg'
        ]);

        $gambar = $request->gambar;
        $slug = Str::slug($gambar->getClientOriginalName());
        $new_gambar = time() .'_'. $slug;
        $gambar->move('uploads/mahasiswa/', $new_gambar);

        $mahasiswa = new Mahasiswa;
        $mahasiswa->nim = $request->nim;
        $mahasiswa->nama = $request->nama;
        $mahasiswa->jurusan = $request->jurusan;
        $mahasiswa->gambar = 'uploads/mahasiswa/'.$new_gambar;
        $mahasiswa->save();
        return to_route('mahasiswa.index')->with('success', 'Data berhasil di tambah');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        return view('mahasiswa.edit')->with([
            'mahasiswa' => Mahasiswa::find($id),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate ([
            'nim' => 'required|min:9|max:9',
            'nama' => 'required|min:3',
            'jurusan' => 'required|min:3'
        ], [
            'nim.required' => 'NIM harus diisi.',
            'nim.min' => 'NIM harus terdiri dari 9 karakter.',
            'nim.max' => 'NIM harus terdiri dari 9 karakter.',
            'nama.required' => 'Nama harus diisi.',
            'nama.min' => 'Nama harus terdiri dari minimal 3 karakter.',
            'jurusan.required' => 'Jurusan harus diisi.',
            'jurusan.min' => 'Jurusan harus terdiri dari minimal 3 karakter.'
        ]);
        
        $mahasiswa = Mahasiswa::find($id);
        
        if($request->hasFile('gambar')) {
            $request->validate([
                'gambar' => 'required|image|mimes:png,jpg,jpeg'
            ]);
            File::delete($mahasiswa->gambar);
            $gambar = $request->gambar;
            $slug = Str::slug($gambar->getClientOriginalName());
            $new_gambar = time() .'_'. $slug;
            $gambar->move('uploads/mahasiswa/', $new_gambar);
            $mahasiswa->gambar = 'uploads/mahasiswa/'.$new_gambar;
        }
        
        $mahasiswa->nim = $request->nim;
        $mahasiswa->nama = $request->nama;
        $mahasiswa->jurusan = $request->jurusan;
        $mahasiswa->save();
        // $mahasiswa->update($request->all());
        
        return to_route('mahasiswa.index')->with('success', 'Data berhasil di Diedit');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::find($id);
        File::delete($mahasiswa->gambar);
        $mahasiswa->delete();
        
        return back()->with('success', 'Data Berhasil di hapus');
    }
}