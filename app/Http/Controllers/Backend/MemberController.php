<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Members;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $items = Members::all();

        return view('pages.backend.members.index', [
            'items' => $items
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('pages.backend.members.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'foto' => 'file|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $resource = $request->file('foto');
            $name = $resource->getClientOriginalName();
            $finalName = date('His')  . $name;
            $request->file('foto')->storeAs('images/', $finalName, 'public');
            Members::create([
                'nomor_tanda_anggota' => $request->nomor_tanda_anggota,
                'nama' => $request->nama,
                'alamat' => $request->alamat,
                'handphone' => $request->handphone,
                'gender' => $request->gender,
                'angkatan' => $request->angkatan,
                'tahun_masuk' => $request->tahun_masuk,
                'ambalan' => $request->ambalan,
                'foto' => $finalName,
                'instagram' => $request->instagram,
                'twitter' => $request->twitter,
                'facebook' => $request->facebook,

            ]);
        } else {
            Members::create([
                'nomor_tanda_anggota' => $request->nomor_tanda_anggota,
                'nama' => $request->nama,
                'alamat' => $request->alamat,
                'handphone' => $request->handphone,
                'gender' => $request->gender,
                'angkatan' => $request->angkatan,
                'tahun_masuk' => $request->tahun_masuk,
                'ambalan' => $request->ambalan,
                'foto' => 'default.jpg',
                'instagram' => $request->instagram,
                'twitter' => $request->twitter,
                'facebook' => $request->facebook,

            ]);
        }

        return redirect()->route('members.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $item = Members::findOrFail($id);

        return view('pages.backend.members.detail', [
            'item' => $item
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $item = Members::findOrFail($id);

        return view('pages.backend.members.edit', [
            'item' => $item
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
        $data = $request->all();

        $this->validate($request, [
            'foto' => 'file|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $resource = $request->file('foto');
            $name = $resource->getClientOriginalName();
            $finalName = date('His')  . $name;
            $request->file('foto')->storeAs('images/', $finalName, 'public');
            $item = Members::findOrFail($id);
            $item->update([
                'nomor_tanda_anggota' => $request->nomor_tanda_anggota,
                'nama' => $request->nama,
                'alamat' => $request->alamat,
                'handphone' => $request->handphone,
                'gender' => $request->gender,
                'angkatan' => $request->angkatan,
                'tahun_masuk' => $request->tahun_masuk,
                'ambalan' => $request->ambalan,
                'foto' => $finalName,
                'instagram' => $request->instagram,
                'twitter' => $request->twitter,
                'facebook' => $request->facebook,
            ]);
        } else {
            $item = Members::findOrFail($id);
            $item->update($data);
        }

        return redirect()->route('members.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $item = Members::findOrFail($id);
        $item->delete();

        return redirect()->route('members.index');
    }
}
