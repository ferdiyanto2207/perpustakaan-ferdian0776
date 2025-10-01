<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Illuminate\Validation\Rule;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class UserComponent extends Component
{
    use WithPagination, WithoutUrlPagination;
    protected $paginationTheme = 'bootstrap';
    public $nama, $email, $password, $id, $cari;

    public function render()
    {
        $layout['title'] = "kelola user";
        if ($this->cari != "") {
            $data['user'] = User::where('nama', 'like', "%" . $this->cari . "%")
                ->orWhere('email', 'like', "%" . $this->cari . "%")
                ->paginate(10);
        } else {
            $data['user'] = User::paginate(10);
        }
        return view('user-component', $data)->layoutData($layout);
    }

    public function store()
    {
        $this->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required'
        ], [
            'nama.required' => 'Nama Tidak Boleh Kosong',
            'email.required' => 'Email Tidak Boleh Kosong',
            'email.email' => ' Format Email Salah',
            'email.unique' => 'Email sudah terdaftar',
            'password.required' => 'Password Tidak Boleh Kosong'
        ]);
        User::create([
            'nama' => $this->nama,
            'email' => $this->email,
            'password' => bcrypt($this->password),
            'jenis' => 'admin'
        ]);
        session()->flash('success', 'User Berhasil Disimpan!');
        $this->reset();
    }

    public function edit($id)
    {
        $user = User::find($id);
        if ($user) {
            $this->nama = $user->nama;
            $this->email = $user->email;
            $this->id = $user->id;
        }
    }

    public function update()
    {
        $user = User::find($this->id);
        if ($this->password == "") {
            $user->update([
                'nama' => $this->nama,
                'email' => $this->email,
            ]);
        } else {
            $user->update([
                'nama' => $this->nama,
                'email' => $this->email,
                'password' => bcrypt($this->password),
            ]);
        }
        session()->flash('success', 'User Berhasil Diubah!');
        $this->reset();
    }
    public function confirm($id)
    {
        $this->id = $id;
    }
    public function destroy()
    {
        $user = User::find($this->id);
        if ($user) {
            $user->delete();
            session()->flash('success', 'Berhasil Dihapus!');
        }
        $this->reset();
    }
}
