<x-sidebar>
   <div class="mx-auto max-w-screen-xl px-4 2xl:px-0">
      <div class="mb-4 items-end justify-between space-y-4 sm:flex sm:space-y-0 md:mb-8">
         <div>
            <nav class="flex" aria-label="Breadcrumb">
               <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">
                  <li class="inline-flex items-center">
                     <a href="#"
                        class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-primary-600 :text-gray-400 :hover:text-white">
                        <svg class="w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true"
                     xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                     <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 6.025A7.5 7.5 0 1 0 17.975 14H10V6.025Z" />
                     <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13.5 3c-.169 0-.334.014-.5.025V11h7.975c.011-.166.025-.331.025-.5A7.5 7.5 0 0 0 13.5 3Z" />
                  </svg>
                        Dashboard
                     </a>
                  </li>
               </ol>
            </nav>
            <h2 class="mt-3 text-xl font-semibold text-gray-900 :text-white sm:text-2xl">Dashboard</h2>
         </div>
      </div>
   </div>
   {{-- Card Head --}}
   <!-- Card Section -->
   <div class="max-w-[85rem] px-4 py-10 sm:px-6 lg:px-8 lg:py-1 mx-auto">
      <!-- Grid -->
      <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">

         <!-- Card Pendapatan-->
         <div class="bg-white flex flex-col bg-card border border-card-line shadow-2xs rounded-xl">
            <div class="p-4 md:p-5">
               <div class="flex items-center gap-4">
                  <div class="p-3 bg-neutral-100 rounded-lg">
                     <svg class="w-8 h-8 text-foreground" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                           d="M8 7V6a1 1 0 0 1 1-1h11a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1h-1M3 18v-7a1 1 0 0 1 1-1h11a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1Zm8-3.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Z" />
                     </svg>
                  </div>
                  <!-- Text kanan -->
                  <div>
                     <p class="text-xs uppercase text-muted-foreground-1">
                        Total Pendapatan
                     </p>
                     <h3 class="text-xl sm:text-2xl font-medium text-foreground">
                        Rp. 100.000
                     </h3>
                  </div>
               </div>
            </div>
         </div>
         <!-- End Card Pendapatan-->

         <!-- Card Transaksi Hari Ini-->
         <div class="bg-white flex flex-col bg-card border border-card-line shadow-2xs rounded-xl">
            <div class="p-4 md:p-5">
               <div class="flex items-center gap-4">
                  <div class="p-3 bg-neutral-100 rounded-lg">
                     <svg class="w-6 h-6 text-foreground" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                        width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                           d="M15 4h3a1 1 0 0 1 1 1v15a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1h3m0 3h6m-5-4v4h4V3h-4Z" />
                     </svg>

                  </div>
                  <!-- Text kanan -->
                  <div>
                     <p class="text-xs uppercase text-muted-foreground-1">
                        Transaksi Hari Ini
                     </p>
                     <h3 class="text-xl sm:text-2xl font-medium text-foreground">
                        5
                     </h3>
                  </div>
               </div>
            </div>
         </div>
         <!-- End Card Transaksi Hari Ini -->

         <!-- Card Total Produk-->
         <div class="bg-white flex flex-col bg-card border border-card-line shadow-2xs rounded-xl">
            <div class="p-4 md:p-5">
               <div class="flex items-center gap-4">
                  <div class="p-3 bg-neutral-100 rounded-lg">
                     <svg class="w-6 h-6 text-foreground" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                        width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                           d="M4 13h3.439a.991.991 0 0 1 .908.6 3.978 3.978 0 0 0 7.306 0 .99.99 0 0 1 .908-.6H20M4 13v6a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-6M4 13l2-9h12l2 9" />
                     </svg>

                  </div>
                  <!-- Text kanan -->
                  <div>
                     <p class="text-xs uppercase text-muted-foreground-1">
                        Total Produk
                     </p>
                     <h3 class="text-xl sm:text-2xl font-medium text-foreground">
                        15
                     </h3>
                  </div>
               </div>
            </div>
         </div>
         <!-- End Card Total Produk -->

         <!-- Card Kategori -->
         <div class="bg-white flex flex-col bg-card border border-card-line shadow-2xs rounded-xl">
            <div class="p-4 md:p-5">
               <div class="flex items-center gap-4">
                  <div class="p-3 bg-neutral-100 rounded-lg">
                     <svg class="w-6 h-6 text-foreground" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                        width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                           d="M15.583 8.445h.01M10.86 19.71l-6.573-6.63a.993.993 0 0 1 0-1.4l7.329-7.394A.98.98 0 0 1 12.31 4l5.734.007A1.968 1.968 0 0 1 20 5.983v5.5a.992.992 0 0 1-.316.727l-7.44 7.5a.974.974 0 0 1-1.384.001Z" />
                     </svg>

                  </div>
                  <!-- Text kanan -->
                  <div>
                     <p class="text-xs uppercase text-muted-foreground-1">
                        Total Kategori
                     </p>
                     <h3 class="text-xl sm:text-2xl font-medium text-foreground">
                        5
                     </h3>
                  </div>
               </div>
            </div>
         </div>
         <!-- End Card Kategori -->

      </div>
      <!-- End Grid -->
   </div>
   <!-- End Card Section -->
   {{-- Card Head End --}}
</x-sidebar>