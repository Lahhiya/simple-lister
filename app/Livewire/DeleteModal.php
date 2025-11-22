<?php

namespace App\Livewire;

use App\Models\Order;
use Livewire\Component;

class DeleteModal extends Component
{
    public $tranid;
    public $name;

    public function mount($tranid, $name)
    {
        $this->tranid = $tranid;
        $this->name = $name;
    }

    public function deleteOrder()
    {
        $getid = Order::where('tranid', $this->tranid)->firstorfail();
        $getid->delete();
        $this->dispatch('deletedOrder');
        session()->flash('pesan', 'berhasil menghapus pesanan milik ' . $this->name);
    }

    public function render()
    {
        return view('livewire.delete-modal');
    }
}
