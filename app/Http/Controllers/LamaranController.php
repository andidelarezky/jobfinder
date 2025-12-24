<?php

namespace App\Http\Controllers;

use App\Models\Lamaran;
use App\Models\Lowongan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LamaranController extends Controller
{
    public function index()
    {
        if (Auth::user()->role == 'admin') {
            $lamarans = Lamaran::with('lowongan','user')->get();
        } else {
            $lamarans = Lamaran::where('user_id', Auth::id())->get();
        }

        return view('lamaran.index', compact('lamarans'));
    }

    public function create()
    {
        $lowongans = Lowongan::all();
        return view('lamaran.create', compact('lowongans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'lowongan_id' => 'required',
            'deskripsi_lamaran' => 'required',
            'cv_file' => 'required|mimes:pdf,doc,docx|max:2048'
        ]);

        $file = $request->file('cv_file');
        $path = $file->store('cv', 'public');

        Lamaran::create([
            'user_id' => Auth::id(),
            'lowongan_id' => $request->lowongan_id,
            'deskripsi_lamaran' => $request->deskripsi_lamaran,
            'cv_file' => $path
        ]);

        return redirect('/lamaran')->with('success','Lamaran berhasil dikirim');
    }

    public function destroy(Lamaran $lamaran)
    {
        if ($lamaran->cv_file) {
            Storage::disk('public')->delete($lamaran->cv_file);
        }

        $lamaran->delete();
        return back();
    }
}