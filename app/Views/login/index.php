<?= $this->extend('layouts/main') ?>

<?=  $this->section('content') ?>
<div class="flex items-center justify-center flex-col min-h-screen gap-6"> 
    <div class="text-center">
        <h1 class="font-bold text-[2rem] tracking-wide effectAnimate mb-1">Seja Bem-Vindo(a)</h1>  
        <p class="text-white text-md">Faça login para continuar</p>
    </div>

    <div class="flex flex-col w-70 border border-2 border-gray-800 border-gradient-to-b from-blue-500 to-green-600 rounded-b-2xl">
        <div class="flex text-white w-full text-center font-bold justify-center items-center">
            <h1 class="px-10 w-full py-3 cursor-pointer">Entrar</h1>
            <h1 class="bg-gray-800 px-10 w-full py-3 cursor-pointer">Cadastrar-se</h1>
        </div>
        <div class="flex flex-col p-10">
            <!-- muda se for login ou cadastro -->
            <div class="flex gap-3 w-full text-white flex-col ">
                <button class="border-1 border border-white p-3 hover:border-blue-400 w-full rounded-full">Entrar com Google</button>
                <button class="border-1 border border-white p-3 hover:border-blue-400 w-full rounded-full">Entrar com Facebook</button>
            </div>

            <div class="flex items-center justify-center gap-3 mt-6 mb-3 text-white">
                <span class="border-t border-1 border-gray-100 w-32"></span>
                <p>ou</p>
                <span class="border-t border-1 border-gray-100 w-32"></span>
            </div>

            <div class="flex flex-col gap-5 items-left">
                <div class="items-left text-white flex flex-col w-full px-3">
                    <label for="email" class="font-semibold text-white">Email</label>
                    <input type="email" name="email" id="email" required placeholder="@exemplo.com" class="border-white bg-transparent border appareance-none px-2 rounded-md mt-1 py-1">
                </div>
                <div class="items-left text-white flex flex-col w-full px-3">
                    <label for="password" class="font-semibold text-white">Senha</label>
                    <input type="password" name="password" id="password" required placeholder="**********" class="border-white bg-transparent border appareance-none px-2 rounded-md mt-1 py-1">
                </div>

                <div class="flex flex-row text-white gap-1 px-4">
                    <input type="checkbox" name="remember" id="remember"> Remember me
                </div>
            </div>

            <button type="submit" class="bg-blue-600 rounded-full mt-10 w-full py-3 text-white font-medium">Entrar</button>
        </div>
    </div>
</div>
<?= $this->endSection() ?>