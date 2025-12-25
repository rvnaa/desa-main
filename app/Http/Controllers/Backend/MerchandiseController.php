<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Merchandises;
use Illuminate\Http\Request;

class MerchandiseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $items = Merchandises::all();

        return view('pages.backend.merchandises.index', [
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
        return view('pages.backend.merchandises.create');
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
            'gambar_barang' => '|required|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('gambar_barang')) {
            $resource = $request->file('gambar_barang');
            $name = $resource->getClientOriginalName();
            $finalName = date('His')  . $name;
            $request->file('gambar_barang')->storeAs('images/', $finalName, 'public');
            Merchandises::create([
                'nama_barang' => $request->nama_barang,
                'deskripsi_barang' => $request->deskripsi_barang,
                'harga_barang' => $request->harga_barang,
                'gambar_barang' => $finalName,
                'nomor_telepon_1' => $request->nomor_telepon_1,
                'nomor_telepon_2' => $request->nomor_telepon_2,
            ]);
        }

        return redirect()->route('merchandises.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $item = Merchandises::findOrFail($id);

        return view('pages.backend.merchandises.detail', [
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
        $item = Merchandises::findOrFail($id);

        return view('pages.backend.merchandises.edit', [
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
            'gambar_barang' => 'file|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('gambar_barang')) {
            $resource = $request->file('gambar_barang');
            $name = $resource->getClientOriginalName();
            $finalName = date('His')  . $name;
            $request->file('gambar_barang')->storeAs('images/', $finalName, 'public');
            $item = Merchandises::findOrFail($id);
            $item->update([
                'nama_barang' => $request->nama_barang,
                'deskripsi_barang' => $request->deskripsi_barang,
                'harga_barang' => $request->harga_barang,
                'gambar_barang' => $finalName,
                'nomor_telepon_1' => $request->nomor_telepon_1,
                'nomor_telepon_2' => $request->nomor_telepon_2,
            ]);
        } else {
            $item = Merchandises::findOrFail($id);
            $item->update([
                'nama_barang' => $request->nama_barang,
                'deskripsi_barang' => $request->deskripsi_barang,
                'harga_barang' => $request->harga_barang,
                'nomor_telepon_1' => $request->nomor_telepon_1,
                'nomor_telepon_2' => $request->nomor_telepon_2,
            ]);
        }

        return redirect()->route('merchandises.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $item = Merchandises::findOrFail($id);
        $item->delete();

        return redirect()->route('merchandises.index');
    }
}
