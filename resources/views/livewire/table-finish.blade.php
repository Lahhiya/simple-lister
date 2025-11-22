<div class="countainer py-3 scroll-mt-20"
id="finish" x-intersect:enter.threshold.0.50="view = 'finish'">
    <h3 class="text-lg pl-2 font-bold mb-4">PESANAN SELESAI:</h3>
    <div class="relative overflow-x-auto shadow-md rounded-lg">
        <table class="w-full text-sm text-left rtl:text-right text-gray-500 ">
            <thead class="text-xs text-gray-700 uppercase bg-gray-100 border-t-2 border-blue-500">
                <tr>
                    <th scope="col" class="px-5 py-3 text-center">Nama buyer</th>
                    <th scope="col" class="px-8 py-3 text-center">Id Transaksi</th>
                    <th scope="col" class="px-8 py-3 text-center">Jumlah</th>
                    <th scope="col" class="px-10 py-3 text-center">Pesan</th>
                    <th scope="col" class="px-5 py-3 text-center">%</th>
                    <th scope="col" class="px-10 py-3 text-center">Tambah</th>
                    <th scope="col" class="px-5 py-3 text-center">Hapus</th>
                    <th scope="col" class="px-8 py-3 text-center">Pesanan di Buat</th>
                    <th scope="col" class="px-8 py-3 text-center">Terakhir di Update</th>
                </tr>
            </thead>
            <tbody class="justify-center">
                @forelse ( $orderpages as $order)
                    @php
                        $getTranid = $order->tranid;
                        $getProgres = $order->progres;
                        $getJumlah = $order->jumlah;
                        $getName = $order->nama;
                        $getPesan = $order->pesan;
                        $getCreateAt = $order->created_at;
                        $getUpdateAt = $order->updated_at;

                        $inputType = $getProgres == $getJumlah ? 'hidden' : 'text';
                        $displayName = Str::title($getName);
                        $displayTransactionId = implode('-', str_split($getTranid, 4));
                        $displayJumlah = $getProgres . '/' . $getJumlah;
                        $displayPesan = $getPesan ? e(Str::limit($getPesan, 20)) : '<b><i>tidak ada pesan</i></b>';
                        $displayProgres = round(($getProgres / $getJumlah) * 100) . '%';
                        $displayCreateAt = optional($getCreateAt)->diffForHumans();
                        $displayUpdateAt = $getCreateAt == $getUpdateAt ? 'Data belum di Update' : optional($getUpdateAt)->diffForHumans();
                        $isCompleted = $getProgres == $getJumlah; 
                    @endphp
                    <tr class="bg-white rounded-sm ">
                        <th scope="row" id="row{{$getTranid}}"
                        class="px-5 py-4 font-medium text-gray-900 whitespace-nowrap text-center border-y-2 border-gray-100">
                            {{ $displayName }}
                        </th>
                        <td scope="col" class="px-8 py-4 text-center border-y-2 border-gray-100">
                            {{ $displayTransactionId }}
                        </td>
                        <td scope="col" class="px-8 py-4 text-center border-y-2 border-gray-100">
                            {{ $displayJumlah  }}
                        </td>
                        <td title="{{ $getPesan }}" scope="col" class="px-10 py-4 text-center border-y-2 border-gray-100">
                            {!! $displayPesan !!}
                        </td>
                        <td scope="col" class="px-5 py-4 text-center border-y-2 border-gray-100" >
                            {{ $displayProgres }}%
                        </td>
                        <td scope="col" class="px-10 py-4 border-y-2 border-gray-100 text-center">
                            <p class="text-green-500">Pesanan Selesai</p>
                        </td>
                        <td scope="col" class="px-5 py-4 border-y-2 border-gray-100">
                            @livewire('delete-modal',[
                                'tranid' => $getTranid,
                                'name' => $getName,
                            ],key($getTranid))
                        </td>
                        <td scope="col" class="px-8 py-4 border-y-2 border-gray-100">
                            {{ $displayCreateAt }}
                        </td>
                        <td scope="col" class="px-8 py-4 border-y-2 border-gray-100">
                            {{ $displayUpdateAt }}
                        </td>
                    </tr>        
                @empty
                    <tr class="text-center">
                        <td class="text-center py-2 font-semibold p-4 mb-2 text-sm text-blue-800 rounded-lg bg-blue-50" colspan="10" role="alert">
                            <i><span class="font-medium">Maaf! </span>Belum ada pesanan yang selesai untuk saat ini.</i>
                        </td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="9" class="px-5 py-3 border-t bg-gray-50">
                        <div class="flex flex-row justify-evenly">
                            @php
                                use Carbon\Carbon;

                                $totalDiff = 0;
                                foreach ( $orders as $order) {
                                    $created = Carbon::parse($order->created_at);
                                    $updated = Carbon::parse($order->updated_at);
                                    $diff = $created->diffInSeconds($updated);
                                    $totalDiff += $diff;
                                }
                                $averageSeconds = count($orders) > 0 ? $totalDiff / count($orders) : 0;
                                $averageTime = gmdate('H:i:s', $averageSeconds);
                            @endphp

                            <!-- Summary -->
                            <div class="flex items-center space-x-2">
                                <span>{{ count($orders) }} pesanan selesai.</span>
                                <span>
                                    rata-rata selesai dalam :
                                    <b class="text-gray-900">{{ $averageTime }}</b>
                                </span>
                            </div>
                            <div class="flex items-center text-sm text-gray-700">
                            <!-- Pagination -->
                                <div class="flex-row-reverse">
                                    {{ $orderpages->appends(request()->except('finish_page'))->links() }}
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
