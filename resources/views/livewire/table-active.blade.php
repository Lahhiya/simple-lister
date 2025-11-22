<div class="countainer py-3 scroll-mt-20"
id="active" x-intersect:enter.threshold.0.50="view = 'active'">
    <h3 class="text-lg pl-2 font-bold mb-4">PESANAN AKTIF:</h3>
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
                        <th scope="row" id="row{{ $getTranid }}"
                        class="px-5 py-4 font-medium text-gray-900 whitespace-nowrap text-center border-y-2 border-gray-100 scroll-mt-20">
                            {{ $displayName}}
                        </th>
                        <td scope="col" class="px-8 py-4 text-center border-y-2 border-gray-100">
                            {{ $displayTransactionId }}
                        </td>
                        <td scope="col" class="px-8 py-4 text-center border-y-2 border-gray-100">
                            {{ $displayJumlah }}
                        </td>
                        <td title="{{$getPesan}}" scope="col" class="px-10 py-4 text-center border-y-2 border-gray-100">
                            {!! $displayPesan !!}
                        </td>
                        <td scope="col" class="px-5 py-4 text-center border-y-2 border-gray-100" >
                            {{ $displayProgres }}
                        </td>
                        <td scope="col" class="px-10 py-4 border-y-2 border-gray-100 text-center">
                            <form method="post" action="/update" class="flex">
                                @csrf
                                <input type="hidden" name="tranid" value="{{ $getTranid}}">
                                <input type="{{ $inputType }}" name="update"
                                class="bg-gray-50 borderborder-gray-300 text-center text-gray-900 text-sm rounded-lg 
                                focus:ring-blue-500 focus:border-blue-500 block w-10% py-2.5 " placeholder="nominal"/>
                            </form>
                            @if($isCompleted)
                                <p class="text-green-500">Pesanan Selesai</p>
                            @endif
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
                            <i><span class="font-medium">Maaf! </span>Belum ada pesanan yang aktif untuk saat ini.</i>
                        </td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="9" class="px-5 py-3 border-t bg-gray-50">
                        <div class="flex flex-row justify-evenly">
                            <div class="flex items-center text-sm text-gray-700">
                            <!-- Pagination -->
                                <div class="flex-row-reverse">
                                    {{ $orderpages->appends(request()->except('active_page'))->links() }}
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>