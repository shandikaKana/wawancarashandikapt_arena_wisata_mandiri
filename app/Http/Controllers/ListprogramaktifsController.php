<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\File;
use App\Models\Listprogramaktif;

class ListprogramaktifsController extends Controller
{
    public function index()
    {
        $programs = Listprogramaktif::orderBy('id', 'desc')->get();

        $iconOptions = [
            'fa-solid fa-shield-halved' => 'Perisai Keselamatan',
            'fa-solid fa-helmet-safety' => 'Helm K3 / Keselamatan Kerja',
            'fa-solid fa-fire-extinguisher' => 'APAR / Kebakaran',
            'fa-solid fa-heart-pulse' => 'Kesehatan Kerja / P3K',
            'fa-solid fa-industry' => 'Industri & Pabrik',
            'fa-solid fa-clipboard-check' => 'Audit & Checklist',
            'fa-solid fa-hard-hat' => 'Konstruksi',
            'fa-solid fa-triangle-exclamation' => 'Peringatan Bahaya',
        ];

        return view('dashboard.dashboardadmins.tambahlistprogramaktif', compact('programs', 'iconOptions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'icon' => 'required|string|max:120',
            'judul' => 'required|string|max:255',
        ]);

        Listprogramaktif::create($validated);

        return redirect()
            ->route('admin.listprogramaktif.create')
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function destroy($id)
    {
        $program = Listprogramaktif::findOrFail($id);
        $program->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus');
    }
}
