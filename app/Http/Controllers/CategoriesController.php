<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoriesController extends Controller
{
    public function index()
    {
        return view('master_categories.index.index');
    }

    public function search(Request $request)
    {
        $kode = $request->kode;
        $nama = $request->nama;
        $hargamin = $request->hargamin;
        $hargamax = $request->hargamax;

        $data_search = Category::query();

        if (!empty($kode)) {
            $data_search->where('code', $kode);
        }

        if (!empty($nama)) {
            $data_search->where('name', 'LIKE', '%' . $nama . '%');
        }

        $data_search = $data_search->select('code', 'name')->orderBy('id')->get();


        return json_encode([
            'status' => 200,
            'data' => $data_search
        ]);
    }

    public function formView($method, $id = 0)
    {
        if ($method == 'new') {
            $item = [];
        } else {
            $item = Category::find($id);
        }
        $data['item'] = $item;
        $data['method'] = $method;
        return view('master_categories.form.index', $data);
    }

    public function singleView($kode)
    {
        // ambil category sekaligus relasi masterItems
        $category = Category::with('masterItems')->where('code', $kode)->first();

        if ($category) {
            $items = $category->masterItems; // collection MasterItem
        } else {
            $items = collect(); // kosong kalau kategori tidak ada
        }

        return view('master_categories.single.index', [
            'data' => $category,
            'items' => $items
        ]);
    }


    public function formSubmit(Request $request, $method, $id = 0)
    {
        if ($method == 'new') {
            $data_item = new Category;
            $kode = Category::count('id'); // hitung jumlah data
            $kode = $kode + 1;             // urutan berikutnya
            $kode = 'K' . str_pad($kode, 5, '0', STR_PAD_LEFT); // tambahkan prefix K
        } else {
            $data_item = Category::find($id);
            $kode = $data_item->code;
        }

        $data_item->code = $kode;   // <---- ini yg kurang
        $data_item->name = $request->nama;
        $data_item->save();

        return redirect('master-categories');
    }


    public function delete($id)
    {
        $category = Category::with('masterItems')->find($id);

        if (!$category) {
            return redirect('master-categories')->with('error', 'Kategori tidak ditemukan.');
        }

        if ($category->masterItems->count() > 0) {
            return redirect('master-categories')->with('error', 'Kategori masih memiliki item, tidak bisa dihapus.');
        }

        // kalau tidak ada item, baru bisa hapus
        $category->delete();

        return redirect('master-categories')->with('success', 'Kategori berhasil dihapus.');
    }


    public function updateRandomData()
    {
        $data = Category::get();
        foreach ($data as $item) {
            $kode = $item->id;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);

            $item->harga_beli = rand(100, 1000000);
            $item->laba = rand(10, 99);
            $item->kode = $kode;
            $item->supplier = $this->getRandomSupplier();
            $item->jenis = $this->getRandomJenis();
            $item->save();
        }
    }

    private function getRandomSupplier()
    {
        $array = ['Tokopaedi', 'Bukulapuk', 'TokoBagas', 'E Commurz', 'Blublu'];
        $random = rand(0, 4);
        return $array[$random];
    }

    private function getRandomJenis()
    {
        $array = ['Obat', 'Alkes', 'Matkes', 'Umum', 'ATK'];
        $random = rand(0, 4);
        return $array[$random];
    }
}
