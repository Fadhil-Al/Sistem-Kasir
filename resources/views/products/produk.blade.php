<x-sidebar>
  <div class="mx-auto max-w-screen-xl px-4 2xl:px-0">
    <!-- Heading & Filters -->
    <div class="mb-4 items-end justify-between space-y-4 sm:flex sm:space-y-0 md:mb-8">
      <div>
        <nav class="flex" aria-label="Breadcrumb">
          <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">
            <li class="inline-flex items-center">
              <a href="#"
                class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-primary-600 :text-gray-400 :hover:text-white">
                <svg class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true"
                  xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                  <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 10V6a3 3 0 0 1 3-3v0a3 3 0 0 1 3 3v4m3-2 .917 11.923A1 1 0 0 1 17.92 21H6.08a1 1 0 0 1-.997-1.077L6 8h12Z" />
                </svg>
                Produk
              </a>
            </li>
          </ol>
        </nav>
        <h2 class="mt-3 text-xl font-semibold text-gray-900 :text-white sm:text-2xl">Produk</h2>
      </div>
    </div>
    <!-- Start block -->
    <section class="bg-gray-50  p-3 sm:p-5 antialiased">
      <div class="mx-auto max-w-screen-xl px-4 lg:px-12">
        <!-- Start coding here -->
        <div class="bg-white :bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">
          <div class="flex flex-col md:flex-row items-center justify-start space-y-3 md:space-y-0 md:space-x-4 p-4">
            <div
              class="w-full md:w-auto flex flex-col md:flex-row space-y-2 md:space-y-0 items-stretch md:items-center justify-end md:space-x-3 flex-shrink-0">
              <a href="{{ route('products.create') }}" id="defaultModalButton" data-modal-target="defaultModal"
                data-modal-toggle="defaultModal"
                class="flex items-center justify-center text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 :bg-primary-600 :hover:bg-primary-700 focus:outline-none :focus:ring-primary-800">
                <svg class="h-3.5 w-3.5 mr-2" fill="currentColor" viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"
                  aria-hidden="true">
                  <path clip-rule="evenodd" fill-rule="evenodd"
                    d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" />
                </svg>
                Tambahkan Makanan
              </a>
            </div>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500 :text-gray-400">
              <thead class="text-xs text-gray-700 uppercase bg-gray-50 :bg-gray-700 :text-gray-400">
                <tr>
                  <th scope="col" class="px-4 py-4">Nama Makanan</th>
                  <th scope="col" class="px-4 py-3">Kategori</th>
                  <th scope="col" class="px-4 py-3">Deskripsi</th>
                  <th scope="col" class="px-4 py-3">Harga</th>
                  <th scope="col" class="px-4 py-3">
                    <span class="sr-only">Actions</span>
                  </th>
                </tr>
              </thead>
              @foreach ($produk as $p)
              <tbody>
                  <tr class="border-b :border-gray-700">
                    <th scope="row" class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap :text-white">
                      {{ $p->nama_produk }}
                    </th>

                    <td class="px-4 py-3">{{ $p->kategori }}</td>
                    <td class="px-4 py-3 max-w-[12rem] truncate">{{ $p->deskripsi }}</td>
                    <td class="px-4 py-3">{{ $p->harga }}</td>

                    <td class="px-4 py-3 flex items-center justify-end">
                      <button id="dropdown-button-{{ $p->id }}" data-dropdown-toggle="dropdown-{{ $p->id }}"
                        class="inline-flex items-center text-sm font-medium hover:bg-gray-100 p-1.5 text-gray-500 hover:text-gray-800 rounded-lg"
                        type="button">

                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                          <path
                            d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z" />
                        </svg>
                      </button>

                      <div id="dropdown-{{ $p->id }}" class="hidden z-10 w-44 bg-white rounded shadow">
                        <ul class="py-1 text-sm">

                          <li>
                          <li>
                            <a href="{{ route('products.edit', $p->id) }}"
                              class="flex w-full px-4 py-2 hover:bg-gray-100">
                              Edit
                            </a>
                          </li>
                          </li>

                          <li>
                            <form action="{{ route('products.destroy', $p->id) }}" method="POST">
                              @csrf
                              @method('DELETE')
                              <button class="flex w-full px-4 py-2 text-red-500 hover:bg-gray-100"
                                onclick="return confirm('Yakin hapus data?')">
                                Delete
                              </button>
                            </form>
                          </li>

                        </ul>
                      </div>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </section>

</x-sidebar>