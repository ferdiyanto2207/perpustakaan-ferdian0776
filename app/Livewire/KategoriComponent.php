<?php

namespace App\Livewire;

use App\Models\Kategori;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;


class KategoriComponent extends Component
{
    use WithPagination, withoutUrlPagination;
    protected $paginationTheme = 'bootstrap';
    public $nama, $id, $diskripsi, $cari, $alamat;
    public function render()
    {
        if ($this->cari != "") {
            $data['kategori'] = Kategori::where('nama', 'like', "%" . $this->cari . "%")->paginate(10);
        } else {
            $data['kategori'] = Kategori::paginate(10);
        }
        $layout['title'] = "kelola kategori Buku";
        return view('livewire.kategori-component', $data)->layoutData($layout);
    }
    public function store()
    {
        $this->validate([
            'nama' => 'required',
            'diskripsi' => 'required'
        ], [
            'nama.required' => 'Nama Kategori tidak boleh kosong',
            'diskripsi.required' => 'Diskripsi Kategori tidak boleh kosong',
        ]);
        Kategori::create([
            'nama' => $this->nama,
            'diskripsi' => $this->diskripsi,
        ]);
        $this->reset();
        session()->flash('success', 'Berhasil Simpan!');
        return redirect()->route('kategori');
    }
    public function edit($id)
    {
        $kategori = Kategori::find($id);
        $this->id = $kategori->id;
        $this->nama = $kategori->nama;
        $this->diskripsi = $kategori->diskripsi;
    }
    public function update()
    {
        $kategori = Kategori::find($this->id);
        $kategori->update([
            'nama' => $this->nama,
            'diskripsi' => $this->diskripsi,
        ]);
        $this->reset();
        session()->flash('success', 'Berhasil Ubah!');
        return redirect()->route('kategori');
    }
    public function confirm($id)
    {
        $this->id = $id;
    }
    public function destroy()
    {
        $kategori = Kategori::find($this->id);
        $kategori->delete();
        $this->reset();
        session()->flash('success', 'Hapus!');
        return redirect()->route('kategori');
    }
}
