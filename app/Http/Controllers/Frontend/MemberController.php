<?php

namespace App\Http\Controllers\Frontend;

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
    public function index(Request $request)
    {
        $keyword = $request->keyword;
        $members = Members::where('nama', 'LIKE', '%' . $keyword . '%')
            ->orWhere('ambalan', 'LIKE', '%' . $keyword . '%')
            ->paginate(15);
        $members->withPath('anggota');
        $members->appends($request->query());
        return view('pages.frontend.members.index', compact('members', 'keyword'));
    }

    public function ciungwanara(Request $request)
    {
        $keyword = $request->keyword;
        $members = Members::where('ambalan', 'LIKE', '%' . 'Ciung Wanara' . '%')
            ->paginate(15);
        $members->withPath('anggota');
        $members->appends($request->query());
        return view('pages.frontend.members.ciung-wanara', compact('members', 'keyword'));
    }

    public function dyahpitaloka(Request $request)
    {
        $keyword = $request->keyword;
        $members = Members::where('ambalan', 'LIKE', '%' . 'Dyah Pitaloka' . '%')
            ->paginate(15);
        $members->withPath('anggota');
        $members->appends($request->query());
        return view('pages.frontend.members.dyah-pitaloka', compact('members', 'keyword'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Respon  
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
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

        return view('pages.frontend.members.detail', [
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
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
