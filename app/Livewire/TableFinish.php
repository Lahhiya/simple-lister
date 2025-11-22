<?php

namespace App\Livewire;

use App\Models\Order;
use Livewire\Component;

class TableFinish extends Component
{
    protected $listeners = ['buatPesanan' => 'render', 'deletedOrder' => 'render'];

    public function render()
    {
        $Query = Order::orderBy('is_dummy', 'asc')->orderBy('created_at','desc');
        $orders = (clone $Query)->where('status', false)->get();
        $orderpages = (clone $Query)->where('status', false)->paginate(5, ['*'], 'finish_page');
        
        return view('livewire.table-finish',[
            'orders' => $orders,
            'orderpages' => $orderpages,
        ]);
    }
}