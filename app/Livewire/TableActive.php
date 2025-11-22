<?php

namespace App\Livewire;

use App\Models\Order;
use Livewire\Component;

class TableActive extends Component
{
    protected $listeners = ['buatPesanan' => 'render', 'deletedOrder' => 'render'];

    public function render()
    {
        $Query = Order::orderBy('is_dummy', 'asc')->orderBy('created_at','asc');
        $orders = (clone $Query)->where('status', false)->get();
        $orderpages = (clone $Query)->where('status', true)->paginate(5, ['*'], 'active_page');

        return view('livewire.table-active',[
            'orders' => $orders,
            'orderpages' => $orderpages,
        ]);
    }
}