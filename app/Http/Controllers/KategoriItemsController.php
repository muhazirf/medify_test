<?php

namespace App\Http\Controllers;

use App\Models\KategoriItem;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class KategoriItemsController extends Controller
{
    public function index()
    {
        return view('kategori_items.index.index');
    }

    public function search(Request $request)
    {
        $kode = $request->kode;
        $nama = $request->nama;

        $data_search = KategoriItem::query();

        if (!empty($kode)) {
            $data_search = $data_search->where('kode', $kode);
        }
        if (!empty($nama)) {
            $data_search = $data_search->where('nama', 'LIKE', '%' . $nama . '%');
        }

        $data_search = $data_search->select('id', 'kode', 'nama')->orderBy('id')->get();

        return json_encode([
            'status' => 200,
            'data' => $data_search
        ]);
    }

    public function formView($method, $id = 0)
    {
        if ($method == 'new') {
            $kategori = [];
        } else {
            $kategori = KategoriItem::find($id);
        }
        $data['kategori'] = $kategori;
        $data['method'] = $method;
        return view('kategori_items.form.index', $data);
    }

    public function singleView($id)
    {
        $data['kategori'] = KategoriItem::with('masterItems')->find($id);
        return view('kategori_items.single.index', $data);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        try {
            $request->validate([
                'nama' => 'required|string|max:255',
            ]);

            if ($method == 'new') {
                $data_kategori = new KategoriItem;
                $kode = KategoriItem::count('id') + 1;
                $kode = 'CAT' . str_pad($kode, 4, '0', STR_PAD_LEFT);
            } else {
                $data_kategori = KategoriItem::findOrFail($id);
                $kode = $data_kategori->kode;
            }

            $data_kategori->nama = $request->nama;
            $data_kategori->kode = $kode;
            $data_kategori->save();

            Alert::success('Success', 'Kategori saved successfully!');
            return redirect()->back();

        } catch (\Exception $e) {
            Alert::error('Error', $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function delete($id)
    {
        KategoriItem::find($id)->delete();
        return redirect('kategori-items');
    }
}
