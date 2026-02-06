<?php

namespace App\Http\Controllers;

use App\Models\MasterItem;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Validation\ValidationException;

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
        if (!empty($hargamin)) $data_search = $data_search->where('harga_beli', '>=', $hargamin, 'AND', 'harga_beli', '<=', $hargamax);

        $data_search = $data_search->select('kode', 'nama', 'foto', 'jenis', 'harga_beli', 'laba', 'supplier')->orderBy('id')->get();


        return json_encode([
            'status' => 200,
            'data' => $data_search
        ]);
    }

    public function formView($method, $id = 0)
    {
        if ($method == 'new') {
            $item = [];
            $selectedKategori = [];
        } else {
            $item = MasterItem::with('kategoriItems')->find($id);
            $selectedKategori = $item->kategoriItems->pluck('id')->toArray();
        }
        $data['item'] = $item;
        $data['method'] = $method;
        $data['allKategori'] = \App\Models\KategoriItem::all();
        $data['selectedKategori'] = $selectedKategori;
        return view('master_items.form.index', $data);
    }

    public function singleView($kode)
    {
        $data['data'] = MasterItem::where('kode', $kode)->first();
        return view('master_items.single.index', $data);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        try {
            $request->validate([
                'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'nama' => 'required|string|max:255',
                'harga_beli' => 'required|numeric',
                'laba' => 'required|numeric',
                'supplier' => 'nullable|string',
                'jenis' => 'nullable|string',
            ]);

            if ($method == 'new') {
                $data_item = new MasterItem;
                $kode = MasterItem::count('id') + 1;
                $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);

                // Set default empty string for foto on new item
                $data_item->foto = '';
            } else {
                $data_item = MasterItem::findOrFail($id);
                $kode = $data_item->kode;
            }

            // Handle optional image upload
            if ($request->hasFile('foto')) {
                // Delete old photo if exists
                if ($data_item->foto && \Storage::disk('public')->exists($data_item->foto)) {
                    \Storage::disk('public')->delete($data_item->foto);
                }
                $data_item->foto = $request->file('foto')->store('product_images', 'public');
            }

            $data_item->nama = $request->nama;
            $data_item->harga_beli = $request->harga_beli;
            $data_item->laba = $request->laba;
            $data_item->kode = $kode;
            $data_item->supplier = $request->supplier;
            $data_item->jenis = $request->jenis;
            $data_item->save();

            // Sync kategori items
            if ($request->has('kategori_items')) {
                $data_item->kategoriItems()->sync($request->kategori_items);
            } else {
                $data_item->kategoriItems()->detach();
            }

            Alert::success('Success', 'Item saved successfully!');
            return redirect()->back();

        } catch (ValidationException $e) {
            $firstError = collect($e->errors())->flatten()->first();
            Alert::alert('Validation Error', $firstError);
            return redirect()->back()->withInput();
        }
    }


    public function delete($id)
    {
        MasterItem::find($id)->delete();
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

    private function getRandomSupplier()
    {
        $array = ['Tokopaedi','Bukulapuk','TokoBagas','E Commurz','Blublu'];
        $random = rand(0,4);
        return $array[$random];
    }

    private function getRandomJenis()
    {
        $array = ['Obat','Alkes','Matkes','Umum','ATK'];
        $random = rand(0,4);
        return $array[$random];
    }
}
