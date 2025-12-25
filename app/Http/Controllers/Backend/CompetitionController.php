<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Competitions;
use App\Models\ActiveCompetition;

class CompetitionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $items = Competitions::all();

        return view('pages.backend.competitions.index', [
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
        $items = ActiveCompetition::all();
        return view('pages.backend.competitions.create', compact('items'));
    }

    public function createviafrontend()
    {
        $items = ActiveCompetition::all();
        return view('pages.frontend.competitions.create', compact('items'));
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
            'bukti_pembayaran' => 'required|file|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('bukti_pembayaran')) {
            $resource = $request->file('bukti_pembayaran');
            $name = $resource->getClientOriginalName();
            $finalName = date('His') . $name;
            $request->file('bukti_pembayaran')->storeAs('images/', $finalName, 'public');
            Competitions::create([
                'nomor_peserta' => $request->nomor_peserta,
                'nama_peserta' => $request->nama_peserta,
                'nama_tim' => $request->nama_tim,
                'nomor_handphone' => $request->nomor_handphone,
                'nama_sekolah' => $request->nama_sekolah,
                'nama_lomba' => $request->nama_lomba,
                'bukti_pembayaran' => $finalName,


            ]);
        } else {
            echo "gagal tot";
        }

        return redirect()->back()->with(['success' => 'Selamat, kamu telah terdaftar!']);
    }

    /**
     * Display the specified resource.
     * -*
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $item = Competitions::findOrFail($id);

        return view('pages.backend.competitions.detail', [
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
        $item = Competitions::findOrFail($id);

        return view('pages.backend.competitions.edit', [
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
            'bukti_pembayaran' => 'file|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('bukti_pembayaran')) {
            $resource = $request->file('bukti_pembayaran');
            $name = $resource->getClientOriginalName();
            $finalName = date('His') . $name;
            $request->file('bukti_pembayaran')->storeAs('images/', $finalName, 'public');
            $item = Competitions::findOrFail($id);
            $item->update([
                'nomor_peserta' => $request->nomor_peserta,
                'nama_peserta' => $request->nama_peserta,
                'nama_tim' => $request->nama_tim,
                'nomor_handphone' => $request->nomor_handphone,
                'nama_sekolah' => $request->nama_sekolah,
                'nama_lomba' => $request->nama_lomba,
                'bukti_pembayaran' => $finalName,
            ]);
        } else {
            $item = Competitions::findOrFail($id);
            $item->update([
                'nomor_peserta' => $request->nomor_peserta,
                'nama_peserta' => $request->nama_peserta,
                'nama_tim' => $request->nama_tim,
                'nomor_handphone' => $request->nomor_handphone,
                'nama_sekolah' => $request->nama_sekolah,
                'nama_lomba' => $request->nama_lomba,
            ]);
        }

        return redirect()->route('competitions.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $item = Competitions::findOrFail($id);
        $item->delete();

        return redirect()->route('competitions.index');
    }
}
