<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Table;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TableController extends Controller
{
    public function index()
    {
        $tables = Table::orderBy('nomor_meja')->get();
        return view('admin.tables.index', compact('tables'));
    }

    public function create()
    {
        return view('admin.tables.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_meja' => 'required|string|max:255',
            'kapasitas' => 'required|integer|min:1'
        ]);

        Table::create([
            'nomor_meja' => $request->nomor_meja,
            'kapasitas' => $request->kapasitas,
            'qr_token' => (string) Str::uuid(),
            'status' => 'available'
        ]);

        return redirect()->route('admin.tables.index')->with('success', 'Meja berhasil ditambahkan');
    }

    public function edit(Table $table)
    {
        return view('admin.tables.edit', compact('table'));
    }

    public function update(Request $request, Table $table)
    {
        $request->validate([
            'nomor_meja' => 'required|string|max:255',
            'kapasitas' => 'required|integer|min:1',
            'status' => 'required|in:available,occupied'
        ]);

        $table->update($request->only(['nomor_meja', 'kapasitas', 'status']));
        return redirect()->route('admin.tables.index')->with('success', 'Meja berhasil diupdate');
    }

    public function destroy(Table $table)
    {
        $table->delete();
        return redirect()->route('admin.tables.index')->with('success', 'Meja berhasil dihapus');
    }

    public function regenerateQr(Table $table)
    {
        $table->update(['qr_token' => (string) Str::uuid()]);
        return back()->with('success', 'QR Code berhasil digenerate ulang');
    }
}