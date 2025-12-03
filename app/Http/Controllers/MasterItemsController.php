<?php

namespace App\Http\Controllers;

use App\Models\MasterItem;
use Illuminate\Http\Request;
use App\Models\KategoriItem;
use Illuminate\Support\Facades\Storage;

class MasterItemsController extends Controller
{
    public function index()
    {
        return view('master_items.index.index');
    }

    public function search(Request $request)
    {
        $kode = $request->kode;
        $nama = $request->nama;
        $hargamin = $request->hargamin;
        $hargamax = $request->hargamax;

        $data_search = MasterItem::query();

        if (!empty($kode)) $data_search = $data_search->where('kode', $kode);
        if (!empty($nama)) $data_search = $data_search->where('nama', 'LIKE', '%' . $nama . '%');
        if (!empty($hargamin)) $data_search = $data_search->where('harga_beli', '>=', $hargamin);
        if (!empty($hargamax)) $data_search = $data_search->where('harga_beli', '<=', $hargamax);

        $data_search = $data_search->select('kode', 'nama', 'jenis', 'harga_beli', 'laba', 'supplier')->orderBy('id')->get();


        return response()->json([
            'status' => 200,
            'data' => $data_search
        ]);
    }

    public function formView($method, $id = 0)
    {
        if ($method == 'new') {
            $item = new MasterItem;
        } else {
            $item = MasterItem::with('kategori')->findOrFail($id);
        }

        return view('master_items.form.index', [
            'method' => $method,
            'item' => $item,
            'listKategori' => KategoriItem::all()
        ]);
    }

    public function singleView($kode)
    {
        $item = MasterItem::with('kategori')->where('kode', $kode)->firstOrFail();
        return view('master_items.single.index', ['data' => $item]);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        $request->validate([
            'nama' => 'required',
            'harga_beli' => 'required|integer',
            'laba' => 'required|integer',
            'supplier' => 'required',
            'jenis' => 'required'
        ]);

        if ($method == 'new') {
            $item = new MasterItem;

            $kode = MasterItem::count() + 1;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);

        } else {
            $item = MasterItem::findOrFail($id);
            $kode = $item->kode;
        }

        $item->nama = $request->nama;
        $item->harga_beli = $request->harga_beli;
        $item->laba = $request->laba;
        $item->supplier = $request->supplier;
        $item->jenis = $request->jenis;
        $item->kode = $kode;

        if ($request->hasFile('foto')) {
            if ($item->foto && Storage::disk('public')->exists($item->foto)) {
                Storage::disk('public')->delete($item->foto);
            }

            $path = $request->file('foto')->store('master_items', 'public');
            $item->foto = $path;
        }

        $item->save();

        if ($request->kategori) {
            $item->kategori()->sync($request->kategori);
        } else {
            $item->kategori()->sync([]);
        }

        return redirect('master-items');
    }

    public function delete($id)
    {
        $item = MasterItem::findOrFail($id);

        if ($item->foto && Storage::disk('public')->exists($item->foto)) {
            Storage::disk('public')->delete($item->foto);
        }

        $item->delete();
        return redirect('master-items');
    }

    public function updateRandomData()
    {
        $data = MasterItem::get();
        foreach($data as $item)
        {
            $kode = $item->id;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);

            $item->harga_beli = rand(100,1000000);
            $item->laba = rand(10,99);
            $item->kode = $kode;
            $item->supplier = $this->getRandomSupplier();
            $item->jenis = $this->getRandomJenis();
            $item->save();
        }
    }

    public function exportCsv()
    {
        $fileName = 'master_items.csv';

        $items = MasterItem::with('kategori')->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$fileName\"",
        ];

        $callback = function() use ($items) {
            $handle = fopen('php://output', 'w');

            // header kolom
            fputcsv($handle, [
                'No',
                'Nama kategori (terpisah koma)',
                'Nama item',
                'Nama supplier',
                'Harga',
                'Laba',
                'Harga jual',
            ]);

            foreach ($items as $item) {
                $kategoriNames = $item->kategori->pluck('nama')->join(', ');
                $hargaJual = $item->harga_beli + ($item->harga_beli * $item->laba / 100);

                fputcsv($handle, [
                    $item->id,
                    $kategoriNames,
                    $item->nama,
                    $item->supplier,
                    $item->harga_beli,
                    $item->laba,
                    $hargaJual,
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }


    private function getRandomSupplier()
    {
        $array = ['Tokopaedi','Bukulapuk','TokoBagas','E Commurz','Blublu', 'shoope'];
        $random = rand(0,6);
        return $array[$random];
    }

    private function getRandomJenis()
    {
        $array = ['Obat','Alkes','Matkes','Umum','ATK'];
        $random = rand(0,5);
        return $array[$random];
    }
}
