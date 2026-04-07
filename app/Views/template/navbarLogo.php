<?php $logo = env('Imglogo') ?: 'img/backremove.png'; ?>

<nav class="flex justify-between fixed top-0 left-0 z-50 px-5 py-3 items-center bg-gray-900 w-full">    
    <div class="logo flex items-center">
        <img src="<?= base_url($logo) ?>" alt="BackRemove Logo" class="w-10 h-10 mr-2">
        <a href="/" class="bg-gradient-to-r from-blue-500 to-green-600 bg-clip-text text-transparent font-bold text-3xl">BackRemove</a>
    </div>
</nav>

