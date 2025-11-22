<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Termwind\Components\Dd;

class OrderController extends Controller
{

    public function index()
    {
        $baseQuery = Order::orderBy('is_dummy', 'asc');
        
        $orders = (clone $baseQuery)->where('status', false)->get();
        // $orderactives = (clone $baseQuery)->where('status', true)->get();

        $orderpages = (clone $baseQuery)->where('status', false)->paginate(5, ['*'], 'finish_page');
        // $orderactivepages = (clone $baseQuery)->where('status', true)->paginate(5, ['*'], 'active_page');
        return view('index', compact(
            'orders', 'orderpages',
        ));
    }

    public function update(Request $request)
    {
        $valid = $request->validate([
            'update'   => 'required|integer',
        ]);
        $order = Order::where('tranid', $request->tranid)->firstorfail();
        $order->progres = min($order->progres + $valid['update'], $order->jumlah);
        $order->status = $order->progres == $order->jumlah ? false : true;
        $order->save();
        return redirect(url()->previous() . '#row' . $order->tranid);
    }

    public function destroy(Request $request)
    {
        $getid = Order::where('tranid', $request->hapus)->firstorfail();
        $getid->delete();

        return redirect(url()->previous())->with('success', 'Berhasil di Hapus!');
    }


    public function dumbmanage(Request $request)
    {
        $getaction = $request->status;
        $getamount = (int) $request->amount;
        Order::where('is_dummy', true)->delete();
        if ($getaction == 'Remove') {
            Order::where('is_dummy', true)->delete();
        } 
        elseif ($getaction == 'Add') {
            for ($i = 0; $i < $getamount; $i++) {
                $status = fake()->boolean();
                $jumlah = fake()->numberBetween(1, 1000);

                Order::create([
                    'nama' => fake()->name(),
                    'status' => $status,
                    'jumlah' => $jumlah,
                    'progres' => $status == 0 ? $jumlah : fake()->numberBetween(1, $jumlah),
                    'pesan' => fake()->sentence(5),
                    'tranid' => fake()->regexify('[A-Z]{12}'),
                    'is_dummy' => true,
                ]);
            }
        }
        return redirect(url()->previous() . '#active');
    }
}
