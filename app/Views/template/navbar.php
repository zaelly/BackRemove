<?php $logo = env('Imglogo') ?: 'img/backremove.png'; ?>

<nav class="flex justify-between fixed top-0 left-0 z-50 px-5 py-3 items-center bg-gray-900 w-full">    
    <!-- desktop -->
    <div class="md:flex hidden justify-between items-center w-full">
        <div class="left flex items-center gap-10">
            <div class="logo flex items-center">
                <img src="<?= base_url($logo) ?>" alt="BackRemove Logo" class="w-10 h-10 mr-2">
                <a href="/" class="bg-gradient-to-r from-blue-500 to-green-600 bg-clip-text text-transparent font-bold text-3xl">BackRemove</a>
            </div>
            <ul class="flex text-md space-x-4 px-4 text-white font-semibold [text-shadow:_0_4px_8px_rgba(14,_165,_233,_0.5)]">
                <li><a href="/" class="hover:text-blue-400 transition-all duration-300 ease-in-out">Home</a></li>
                <li><a href="/about" class="hover:text-blue-400 transition-all duration-300 ease-in-out">Sobre</a></li>
                <li><a href="/contact" class="hover:text-blue-400 transition-all duration-300 ease-in-out">Contato</a></li>
                <li><a href="/uploads" class="hover:text-blue-400 transition-all duration-300 ease-in-out">Uploads</a></li>
            </ul>
        </div>

        <!-- <div class="items-center flex">
            <a href="/login" class="font-semibold px-4 py-2 bg-blue-900 hover:bg-blue-800 cursor-pointer text-white rounded-full shadow-md hover:shadow-lg transition-all duration-300 ease-in-out">Iniciar sessão</a>
        </div> -->
    </div>

    <div class="logo md:hidden flex">
        <img src="<?= base_url($logo) ?>" alt="BackRemove Logo" class="w-10 h-10 mr-2">
        <a href="/" class="bg-gradient-to-r from-blue-500 to-green-600 bg-clip-text text-transparent font-bold text-3xl">BackRemove</a>
    </div>
    
    <!-- mobile -->
    <button class="md:hidden flex flex-col gap-1 cursor-pointer" id="toggleH">
        <div class="border-gray-200 border-2 w-6 shadow-lg"></div>
        <div class="border-gray-200 border-2 w-6 shadow-lg"></div>
        <div class="border-gray-200 border-2 w-6 shadow-lg"></div>
    </button>

    <div id="toggleX" class="md:hidden hidden cursor-pointer">
        <i  class="fa-brands fa-xing text-gray-200 text-4xl cursor-pointer hover:scale-110 transition-transform"></i>
    </div>

    <div id="mobile-menu" class="sidebar hidden md:hidden fixed top-16 left-0 w-full z-50 flex flex-col bg-gray-900/80 backdrop-blur-md border border-white/20 shadow-2xl">
        <div class="text-white text-xl ml-5 font-semibold flex flex-col gap-4 p-5">
            <a href="/" class="hover:text-blue-500 transition-all duration-300">Home</a>
            <a href="/about" class="hover:text-blue-500 transition-all duration-300">Sobre</a>
            <a href="/contact" class="hover:text-blue-500 transition-all duration-300">Contato</a>
            <a href="/uploads" class="hover:text-blue-500 transition-all duration-300">Uploads</a>

            <!-- <hr class="border-green-500">
            <a href="/login" class="text-white font-bold bg-blue-900 rounded-full py-3 text-center">Iniciar sessão</a> -->
        </div>
    </div>
</nav>
