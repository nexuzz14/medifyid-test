<?php

namespace App\Http\Controllers;

use App\Models\KategoriItem;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class KategoriItemsController extends Controller
{
    public function index()
    {
        return view('kategori_items.index.index');
    }

    public function search(Request $request)
    {
        $nama = $request->nama;
        $kode = $request->kode;

        $q = KategoriItem::query()->withCount('items');

        if (!empty($nama)) {
            $q->where('nama', 'LIKE', '%' . $nama . '%');
        }

        if (!empty($kode)) {
            $q->where('kode', 'LIKE', '%' . $kode . '%');
        }

        $data = $q->orderBy('id')->get();

        return response()->json([
            'status' => 200,
            'data' => $data
        ]);
    }


    public function formView($method, $id = 0)
    {
        if ($method == 'new') {
            $kategori = new KategoriItem;
        } else {
            $kategori = KategoriItem::findOrFail($id);
        }

        return view('kategori_items.form.index', [
            'method' => $method,
            'kategori' => $kategori
        ]);
    }


    public function formSubmit(Request $request, $method, $id = 0)
    {
        $request->validate([
            'nama' => 'required',
            'kode' => 'required'
        ]);

        if ($method == 'new') {
            $kategori = new KategoriItem;
        } else {
            $kategori = KategoriItem::findOrFail($id);
        }

        $kategori->nama = $request->nama;
        $kategori->kode = strtoupper($request->kode);
        $kategori->save();

        return redirect('kategori-items');
    }


    public function singleView($id)
    {
        $kategori = KategoriItem::with('items')->findOrFail($id);

        return view('kategori_items.single.index', [
            'kategori' => $kategori
        ]);
    }

    public function delete($id)
    {
        $kategori = KategoriItem::findOrFail($id);
        $kategori->delete();

        return redirect('kategori-items');
    }


    public function generatePdf($id)
    {
        $kategori = KategoriItem::with('items')->findOrFail($id);

        $pdf = Pdf::loadView('kategori_items.Pdf', compact('kategori'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('kategori_' . $kategori->kode . '.pdf');
    }
}
