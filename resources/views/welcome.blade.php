<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Document</title>
</head>
<body>
    <!-- navbar -->
    <header class="text-gray-600 body-font fixed top-0 left-0 w-full bg-white shadow z-70">
    <div class="container mx-auto flex flex-wrap p-5 flex-col md:flex-row items-center">
        <a class="flex title-font font-medium items-center text-gray-900 mb-4 md:mb-0">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" class="w-10 h-10 text-white p-2 bg-indigo-500 rounded-full" viewBox="0 0 24 24">
            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path>
        </svg>
        <span class="ml-3 text-xl">Membuku</span>
        </a>
        <nav class="md:ml-auto md:mr-auto flex flex-wrap items-center text-base justify-center">
        <a href="#Home" class="mr-5 hover:text-gray-900">Home</a>
        <a href="#About" class="mr-5 hover:text-gray-900">About Us</a>
        <a href="#Library" class="mr-5 hover:text-gray-900">Library</a>
        </nav>
        <button
        onclick="window.location.href='/admin/login'"
        class="inline-flex items-center text-white bg-indigo-400 border-0 py-2 px-4 focus:outline-none hover:bg-indigo-600 rounded text-base mt-4 md:mt-0">Login
        </button>
    </div>
    </header>

    <!-- hero -->
    <section class="text-gray-600 body-font">
        <br><br>
    <div id="Home" class="container mx-auto flex px-5 py-24 md:flex-row flex-col items-center">
        <div class="lg:flex-grow md:w-1/2 lg:pr-24 md:pr-16 flex flex-col md:items-start md:text-left mb-16 md:mb-0 items-center text-center">
        <h1 class="title-font sm:text-4xl text-3xl mb-4 font-medium text-gray-900">Memebuku Hadir Membuka
            <br class="hidden lg:inline-block">Jendela Dunia
        </h1>
        <p class="mb-8 leading-relaxed">Selamat datang di Membuku, ruang di mana setiap halaman membawa kisah baru dan setiap buku menjadi teman perjalanan. Kami percaya bahwa membaca bukan sekadar hobi, tapi cara untuk memahami dunia, menemukan inspirasi, dan mengenal diri sendiri lebih dalam.</p>
        <div class="flex justify-center">
            <button
            onclick="location.href='#About'"
            class="inline-flex text-white bg-indigo-500 border-0 py-2 px-6 focus:outline-none hover:bg-indigo-600 rounded text-lg">About Us</button>
        </div>
        </div>
        <div class="lg:max-w-150% lg:w-150% md:w-1/2 w-5/6">
        <img class="object-cover object-center rounded" alt="hero" src="{{ asset('storage/Hero.jpeg') }}">
        </div>
    </div>
    <br>
    </section>

    <!-- about us -->
    <section class="text-gray-600 body-font">
  <div id="About" class="container px-5 py-24 mx-auto flex flex-col">
    <div class="lg:w-4/6 mx-auto">
      <div class="rounded-lg h-64 overflow-hidden">
        <img alt="content" class="object-cover object-center h-full w-full" src="{{ asset('storage/aboutr.png') }}">
      </div>
      <div class="flex flex-col sm:flex-row mt-10">
        <div class="sm:w-1/3 text-center sm:pr-8 sm:py-8">
          <div class="w-20 h-20 rounded-full inline-flex items-center justify-center bg-gray-200 text-gray-400">
            <svg fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" class="w-10 h-10" viewBox="0 0 24 24">
              <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"></path>
              <circle cx="12" cy="7" r="4"></circle>
            </svg>
          </div>
          <div class="flex flex-col items-center text-center justify-center">
            <h2 class="font-medium title-font mt-4 text-gray-900 text-lg">Arizal Muhamad R. <br> CEO Mmebuku</h2>
            <div class="w-12 h-1 bg-indigo-500 rounded mt-2 mb-4"></div>
            <p class="text-base">Membuku mendedikasikan diri untuk menjadi jendela cendikiawan dari seluruh kalangan yang tinggal di Kota Depok dan sekitarnya.</p>
          </div>
        </div>
        <div class="sm:w-2/3 sm:pl-8 sm:py-8 sm:border-l border-gray-200 sm:border-t-0 border-t mt-4 pt-4 sm:mt-0 text-center sm:text-left">
          <p class="leading-relaxed text-lg mb-4">Membuku lahir dari kecintaan kami terhadap dunia literasi dan keyakinan bahwa setiap buku memiliki kekuatan untuk mengubah cara kita memandang dunia. Kami ingin menciptakan ruang bagi siapa pun yang mencintai membaca dari mereka yang baru mulai menjelajahi dunia kata, hingga pembaca setia yang tak pernah lepas dari halaman. Di Membuku, kami tidak sekadar menjual buku, tetapi menghadirkan pengalaman. Setiap judul yang kami hadirkan dipilih dengan cermat, agar bisa memberi makna, inspirasi, dan rasa hangat bagi pembacanya. Kami percaya bahwa membaca adalah perjalanan tanpa akhir dan kami ingin menjadi temanmu dalam setiap langkahnya.</p>
        </div>
      </div>
    </div>
  </div>
</section>

    <!-- library -->
    <section class="text-gray-600 body-font">
  <div id="Library" class="container px-5 py-24 mx-auto">
    <div class="flex flex-wrap w-full mb-20">
      <div class="lg:w-1/2 w-full mb-6 lg:mb-0">
        <h1 class="sm:text-3xl text-2xl font-medium title-font mb-2 text-gray-900">Kenali Buku Populer Kami</h1>
        <div class="h-1 w-20 bg-indigo-500 rounded"></div>
      </div>
      <p class="lg:w-1/2 w-full leading-relaxed text-gray-500">Buku yang masuk kedalam Library merupakan buku terlaris dan sedang populer dari berbagai kalangan, mulai dari isinya yang menarik, alur cerita yang menghanyutkan perasaan, hingga bahasa yang indah dalam penggunaanya.</p>
    </div>
    <div class="flex flex-wrap -m-4">
      <div class="xl:w-1/4 md:w-1/2 p-4">
        <div class="bg-gray-100 p-6 rounded-lg">
          <img class="h-40 rounded w-full object-cover object-center mb-6" src="{{ asset('storage/buku1.jpeg') }}" alt="content">
          <h3 class="tracking-widest text-indigo-500 text-xs font-medium title-font">Judul</h3>
          <h2 class="text-lg text-gray-900 font-medium title-font mb-4">Books</h2>
          <p class="leading-relaxed text-base">Menceritakan sebuah buku dengan rumonsa jatuh cinta dengan sebuah hutan yang jauh dari hiruk piruknya kota.</p>
        </div>
      </div>
      <div class="xl:w-1/4 md:w-1/2 p-4">
        <div class="bg-gray-100 p-6 rounded-lg">
          <img class="h-40 rounded w-full object-cover object-center mb-6" src="{{ asset('storage/buku2.jpeg') }}" alt="content">
          <h3 class="tracking-widest text-indigo-500 text-xs font-medium title-font">Judul</h3>
          <h2 class="text-lg text-gray-900 font-medium title-font mb-4">Ayo Membaca</h2>
          <p class="leading-relaxed text-base">buku dengan pembelajaran membaca bagi anak dengan sangat interaktif dan juga menarik baik bagi anak maupun pengajarnya.</p>
        </div>
      </div>
      <div class="xl:w-1/4 md:w-1/2 p-4">
        <div class="bg-gray-100 p-6 rounded-lg">
          <img class="h-40 rounded w-full object-cover object-center mb-6" src="{{ asset('storage/buku3.jpeg') }}" alt="content">
          <h3 class="tracking-widest text-indigo-500 text-xs font-medium title-font">Judul</h3>
          <h2 class="text-lg text-gray-900 font-medium title-font mb-4">Buka Jendela Wawasan</h2>
          <p class="leading-relaxed text-base">Buku dengan mengenalkan jedela dunia menjadikan insan insan muda ke langklah cendikia, walaupun hal hal remeh tapi memiliki impact yang besar.</p>
        </div>
      </div>
      <div class="xl:w-1/4 md:w-1/2 p-4">
        <div class="bg-gray-100 p-6 rounded-lg">
          <img class="h-40 rounded w-full object-cover object-center mb-6" src="{{ asset('storage/buku4.jpeg') }}" alt="content">
          <h3 class="tracking-widest text-indigo-500 text-xs font-medium title-font">Judul</h3>
          <h2 class="text-lg text-gray-900 font-medium title-font mb-4">Membangun Prestasi</h2>
          <p class="leading-relaxed text-base">Buku yang menjadi booster bagi para pekerja yang mengalami stuck, guna melangkah ke tangga ke dewasaan yang absolut.</p>
        </div>
      </div>
    </div>
  </div>
</section>

    <!-- footer -->
    <footer class="text-gray-600 body-font">
  <div class="container px-5 py-8 mx-auto flex items-center sm:flex-row flex-col">
    <a class="flex title-font font-medium items-center md:justify-start justify-center text-gray-900">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" class="w-10 h-10 text-white p-2 bg-indigo-500 rounded-full" viewBox="0 0 24 24">
        <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path>
      </svg>
      <span class="ml-3 text-xl">Membuku</span>
    </a>
    <p class="text-sm text-gray-500 sm:ml-4 sm:pl-4 sm:border-l-2 sm:border-gray-200 sm:py-2 sm:mt-0 mt-4">© 2025 Membuku —
      <a href="#" class="text-gray-600 ml-1" rel="noopener noreferrer" target="_blank">Jl. Margonda, No. 17, Depok</a>
    </p>
    <span class="inline-flex sm:ml-auto sm:mt-0 mt-4 justify-center sm:justify-start">
      <a class="text-gray-500">
        <svg fill="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" class="w-5 h-5" viewBox="0 0 24 24">
          <path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"></path>
        </svg>
      </a>
      <a class="ml-3 text-gray-500">
        <svg fill="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" class="w-5 h-5" viewBox="0 0 24 24">
          <path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z"></path>
        </svg>
      </a>
      <a class="ml-3 text-gray-500">
        <svg fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" class="w-5 h-5" viewBox="0 0 24 24">
          <rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect>
          <path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37zm1.5-4.87h.01"></path>
        </svg>
      </a>
      <a class="ml-3 text-gray-500">
        <svg fill="currentColor" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="0" class="w-5 h-5" viewBox="0 0 24 24">
          <path stroke="none" d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z"></path>
          <circle cx="4" cy="4" r="2" stroke="none"></circle>
        </svg>
      </a>
    </span>
  </div>
</footer>


</body>
</html>
