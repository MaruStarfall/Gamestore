<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Maruven GameStore</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex flex-col">

  <!-- Sidebar (OPEN BY DEFAULT) -->
<div id="sidebar"
     class="fixed top-0 right-0 h-full w-64 bg-white shadow-lg border-l border-gray-200 
            flex flex-col justify-between transform transition-transform duration-300 z-50">

  <div>
    <div class="flex justify-between items-center p-4 border-b">
      <h2 class="text-lg font-bold text-gray-700">Maruven GameStore</h2>
      <button id="toggleBtn" class="text-gray-500 text-xl">✖</button>
    </div>

    <div class="p-6 space-y-4">
      @guest
        <a href="{{ route('login') }}" class="block text-gray-700 hover:text-blue-600 font-semibold">🔐 Login</a>
        <a href="{{ route('register') }}" class="block text-gray-700 hover:text-blue-600 font-semibold">🧾 Register</a>
      @else
        <p class="font-semibold text-gray-700">Halo, {{ Auth::user()->name }}</p>
        <a href="{{ route('logout') }}" 
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();" 
           class="text-red-500 hover:text-red-600">🚪 Logout</a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
      @endguest
    </div>
  </div>

  <div class="p-4 border-t text-center text-gray-500 text-sm">
    © 2025 Maruven GameStore
  </div>
</div>

<!-- Tombol buka => disembunyikan awalnya -->
<button id="showBtn"
        class="fixed top-4 right-4 bg-blue-600 text-white rounded-full p-3 shadow-md 
               hover:bg-blue-700 transition z-40 hidden">
  ☰
</button>



  <!-- MAIN HEADER -->
  <main class="flex flex-col justify-center items-center text-center px-4 mt-10 mb-6">
    <h1 class="text-4xl font-bold text-gray-800 mb-4">Selamat Datang di Maruven GameStore</h1>
    <p class="text-gray-600 text-lg max-w-xl">Jelajahi berbagai koleksi game seru! Tidak perlu login untuk melihat katalog.</p>
  </main>

<!-- KATALOG GAME -->
<section class="px-6 mt-2 pb-12">
    <h2 class="text-3xl font-bold text-center text-gray-800 mb-8">🎮 Katalog Game</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

        @forelse($games as $game)
        <div class="bg-white shadow-md rounded-xl overflow-hidden hover:shadow-lg transition flex flex-col">

            <img src="{{ $img = ($game->images->first()->image_path ? asset('storage/'.$game->images->first()->image_path) : 'https://via.placeholder.com/300x200') }}"
              onclick="openImageModal(
                    [
                        @foreach($game->images as $gimg)
                            '{{ asset('storage/'.$gimg->image_path) }}',
                        @endforeach
                    ], 0
              )"
              class="w-full h-48 object-cover cursor-pointer hover:opacity-80 transition">



            <!-- DETAIL -->
            <div class="p-4 flex flex-col flex-1">

                <!-- TITLE + RATING -->
                <div class="flex justify-between items-start mb-3">

                    <!-- Judul -->
                    <h3 class="text-lg font-semibold text-gray-800 leading-tight">
                        {{ $game->title }}
                    </h3>

                    <!-- Rating -->
                    @php
                        $avg  = round($game->ratings->avg('rating'), 1);
                        $count = $game->ratings->count();
                    @endphp

                    @if($count > 0)
                        <div class="text-right text-sm">
                            <span class="text-yellow-500 font-bold">⭐ {{ $avg }}</span><br>
                            <span class="text-gray-500">({{ $count }})</span>
                        </div>
                    @else
                        <div class="text-gray-400 text-sm">⭐ 0</div>
                    @endif

                </div>

                <!-- HARGA -->
                <div class="mt-1 mb-4">
                    @if($game->promo_price)
                        <p class="text-red-600 font-bold text-lg">
                            Rp {{ number_format($game->promo_price, 0, ',', '.') }}
                        </p>
                        <p class="text-gray-500 line-through text-sm">
                            Rp {{ number_format($game->price, 0, ',', '.') }}
                        </p>
                    @else
                        <p class="text-gray-800 font-bold text-lg">
                            Rp {{ number_format($game->price, 0, ',', '.') }}
                        </p>
                    @endif
                </div>
                
                
                <!-- BUTTON BELI = selalu di bawah -->
                <div class="mt-auto">
                  <button 
                  class="w-full mb-2 bg-gray-200 text-gray-700 py-2 rounded-lg hover:bg-gray-300 transition"
                  onclick='openDescription("{{ $game->title }}", `{{ addslashes($game->description) }}` )'>
                  📄 Deskripsi
                </button>
                    <a href="{{ route('login') }}"
                        class="block bg-blue-600 text-white text-center py-2 rounded-lg hover:bg-blue-700 transition font-medium">
                        🛒 Beli Sekarang
                    </a>
                </div>

            </div>

        </div>
        @empty
            <p class="text-center col-span-4 text-gray-500">Belum ada game tersedia.</p>
        @endforelse

    </div>
</section>

<!-- ======================= -->
<!-- POPUP GAMBAR (GALLERY) -->
<!-- ======================= -->
<div id="imageModal" 
     class="fixed inset-0 bg-black bg-opacity-70 hidden items-center justify-center z-[9999]">

    <!-- Kontainer gambar (SELALU CENTER) -->
    <div class="relative max-w-3xl w-full px-4">
        
        <!-- Tombol Close -->
        <button onclick="closeImageModal()" 
                class="absolute -top-10 right-0 text-white text-3xl font-bold">
            ✖
        </button>

        <!-- Gambar -->
        <img id="popupImage" 
             src="" 
             class="mx-auto max-h-[80vh] rounded-lg shadow-lg select-none">

        <!-- Tombol Next / Prev -->
        <button onclick="prevImage()" 
                class="absolute top-1/2 left-0 -translate-y-1/2 
                       bg-white bg-opacity-40 hover:bg-opacity-70 
                       p-3 rounded-full text-black text-3xl font-bold">
            ‹
        </button>

        <button onclick="nextImage()" 
                class="absolute top-1/2 right-0 -translate-y-1/2 
                       bg-white bg-opacity-40 hover:bg-opacity-70 
                       p-3 rounded-full text-black text-3xl font-bold">
            ›
        </button>

    </div>
</div>


<!-- ======================= -->
<!-- POPUP DESKRIPSI -->
<!-- ======================= -->
<div id="descPopup"
     class="fixed inset-0 bg-black bg-opacity-60 hidden flex justify-center items-center z-50">

  <div class="bg-white rounded-xl max-w-lg w-[90%] p-6 shadow-xl relative">
      <h3 id="descTitle" class="text-xl font-bold mb-3"></h3>
      <p id="descContent" class="text-gray-700 mb-4"></p>

      <button id="descClose"
              class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">
        Tutup
      </button>
  </div>
</div>


  <script>
  const sidebar = document.getElementById('sidebar');
  const toggleBtn = document.getElementById('toggleBtn');
  const showBtn = document.getElementById('showBtn');

  toggleBtn.onclick = () => {
    sidebar.classList.add('translate-x-64');
    showBtn.classList.remove('hidden');
  };

  showBtn.onclick = () => {
    sidebar.classList.remove('translate-x-64');
    showBtn.classList.add('hidden');
  };

/* ====================== */
/* POPUP DESKRIPSI */
/* ====================== */
function openDescription(title, content) {
    document.getElementById('descTitle').innerText = title;
    document.getElementById('descContent').innerHTML = content.replace(/\n/g, '<br>');
    document.getElementById('descPopup').classList.remove('hidden');
}

document.getElementById('descClose').onclick = function() {
    document.getElementById('descPopup').classList.add('hidden');
};


let images = [];       // array list URL gambar
let currentIndex = 0;  // index aktif

function openImageModal(imgList, index = 0) {
    images = imgList;
    currentIndex = index;

    document.getElementById('popupImage').src = images[currentIndex];
    document.getElementById('imageModal').classList.remove('hidden');
    document.getElementById('imageModal').classList.add('flex');
}

function closeImageModal() {
    document.getElementById('imageModal').classList.add('hidden');
    document.getElementById('imageModal').classList.remove('flex');
}

function nextImage() {
    currentIndex = (currentIndex + 1) % images.length;
    document.getElementById('popupImage').src = images[currentIndex];
}

function prevImage() {
    currentIndex = (currentIndex - 1 + images.length) % images.length;
    document.getElementById('popupImage').src = images[currentIndex];
}
</script>




</body>
</html>
