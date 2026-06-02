<?php

namespace App\Http\Controllers;

use App\Models\Presence;
use App\Models\PresenceDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PresenceController extends Controller
{
    public function index()
    {
        $presences = Presence::all();
        return view('pages.presence.index', compact('presences'));
    }

    public function create()
    {
        return view('pages.presence.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kegiatan'  => 'required',
            'tanggal_kegiatan' => 'required',
            'waktu_mulai'    => 'required',
        ]);

        $presence = new Presence();
        $presence->nama_kegiatan  = $request->nama_kegiatan;
        $presence->slug           = Str::slug($request->nama_kegiatan);
        $presence->tanggal_kegiatan = $request->tanggal_kegiatan . ' ' . $request->waktu_mulai;
        $presence->save();

        return redirect()->route('presence.index');
    }

public function show($id)
{
    $presence = Presence::findOrFail($id);
    $presenceDetails = PresenceDetail::where('presence_id', $id)->get(); 

    return view('pages.presence.detail.index', compact('presence', 'presenceDetails'));
}

    public function edit($id)
    {
        $presence = Presence::findOrFail($id);
        return view('pages.presence.edit', compact('presence'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_kegiatan'  => 'required',
            'tanggal_kegiatan' => 'required',
            'waktu_mulai'    => 'required',
        ]);

        $presence = Presence::findOrFail($id);
        $presence->nama_kegiatan  = $request->nama_kegiatan;
        $presence->slug           = Str::slug($request->nama_kegiatan);
        $presence->tanggal_kegiatan = $request->tanggal_kegiatan . ' ' . $request->waktu_mulai;
        $presence->save();

        return redirect()->route('presence.index');
    }

    public function destroy($id)
    {
        $presence = Presence::findOrFail($id);
        $presence->delete();

        return redirect()->route('presence.index');
    }
}
