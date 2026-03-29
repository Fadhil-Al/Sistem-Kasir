<x-sidebar>
  <h1 class="m-4 text-2xl font-bold ">Transaksi</h1>
  <div class="relative overflow-x-auto">
    <table class="w-full text-sm text-left rtl:text-right text-body">
      <thead class="font-bold text-sm text-body bg-neutral-secondary-medium">
        <tr>
          <th scope="col" class="px-6 py-3 rounded-s-base font-medium">
            Kode
          </th>
          <th scope="col" class="px-6 py-3 font-medium">
            Tanggal
          </th>
          <th scope="col" class="px-6 py-3 rounded-e-base font-medium">
            Total
          </th>
        </tr>
      </thead>
      <tbody>
        @foreach ($transaksi as $t)

        
        <tr class="bg-neutral-primary">
          <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
            {{ $t->kode_transaksi}}
          </th>
          <td class="px-6 py-4">
            {{ $t->created_at}}
          </td>
          <td class="px-6 py-4">
            Rp. {{ number_format($t->total) }}
          </td>
        </tr>
      </tbody>
      @endforeach
    </table>
  </div>
</x-sidebar>