<x-sidebar>
  <section class="bg-gray-50">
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
                     <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                        d="M16 19h4a1 1 0 0 0 1-1v-1a3 3 0 0 0-3-3h-2m-2.236-4a3 3 0 1 0 0-4M3 18v-1a3 3 0 0 1 3-3h4a3 3 0 0 1 3 3v1a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1Zm8-10a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                  </svg>
                  Kasir
                </a>
              </li>
            </ol>
          </nav>
          <h2 class="mt-3 text-xl font-semibold text-gray-900 :text-white sm:text-2xl">Kasir</h2>
        </div>
      </div>
      <div class="mb-4 grid gap-4 sm:grid-cols-2 md:mb-8 lg:grid-cols-3 xl:grid-cols-4">
        @foreach ($produk as $p)
        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm :border-gray-700 :bg-gray-800">
          <div class="h-56 w-full">
            <a href="#">
              <img class="mx-auto h-full :hidden"
                src="https://flowbite.s3.amazonaws.com/blocks/e-commerce/imac-front.svg" alt="" />
              <img class="mx-auto hidden h-full :block"
                src="https://flowbite.s3.amazonaws.com/blocks/e-commerce/imac-front-.svg" alt="" />
            </a>
          </div>
          <div class="pt-6">

            <p href="#" class="text-lg font-semibold leading-tight text-gray-900 ">{{ $p->nama_produk }}</p>
            <ul class="mt-2 flex items-center gap-4">
              <li class="flex items-center gap-2">
                <p class="text-sm font-medium text-gray-500 :text-gray-400">{{ $p->kategori }}</p>
              </li>
            </ul>

            <div class="mt-4 flex items-center justify-between gap-4">
              <p class="text-xl font-bold leading-tight text-gray-900 :text-white">{{ number_format($p->harga) }}</p>

              <button type="button"
                class="inline-flex items-center rounded-lg bg-primary-700 px-5 py-2.5 text-sm font-medium text-white hover:bg-primary-800 focus:outline-none focus:ring-4  focus:ring-primary-300 :bg-primary-600 :hover:bg-primary-700 :focus:ring-primary-800">
                <svg class="-ms-2 me-2 h-5 w-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                  height="24" fill="none" viewBox="0 0 24 24">
                  <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 4h1.5L8 16m0 0h8m-8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm.75-3H7.5M11 7H6.312M17 4v6m-3-3h6" />
                </svg>
                Add to cart
              </button>
            </div>
          </div>
        </div>
        @endforeach
</x-sidebar>