<?php

namespace App\Livewire;

use App\Models\Order;
use Livewire\Component;
use Illuminate\Support\Str;
use Livewire\Attributes\Validate;

class Form extends Component
{
    #[Validate('required|string|max:20')]
    public $nama = '';

    #[Validate('required|integer|min:1')]
    public $jumlah = '';

    #[Validate('nullable|max:300')]
    public $note = '';

public function storeform()
{
    $this->validate();
        $buat = Order::create([
                'nama'   => $this->nama,
                'jumlah' => $this->jumlah,
                'pesan'  => $this->note,
                'tranid' => Str::upper(Str::random(12))
                ]);

        $this->reset();
        $this->dispatch('buatPesanan');
        session()->flash('pesan', 'berhasil menambahkan pesanan baru');
    }

    public function render()
    {
        return view('livewire.form');
    }
}