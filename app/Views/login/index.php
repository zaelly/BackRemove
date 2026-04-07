<?= $this->extend('layouts/main') ?>

<?=  $this->section('content') ?>
<div class="flex items-center justify-center flex-col min-h-screen gap-6 text-white text-center pt-16 px-4"> 
    <div class="text-center">
        <h1 class="font-bold text-[2rem] tracking-wide effectAnimate mb-1 break-words">Seja Bem-Vindo(a)</h1>  
        <p class="text-white text-md">Faça login para continuar</p>
    </div>

    <div class="bg-gradient-to-br from-purple-900 via-blue-900 to-indigo-900 flex flex-col w-70 bg-white/10 backdrop-blur-md border border-white/20 shadow-xl rounded-2xl">
        <div class="flex text-white w-full text-center font-bold justify-center items-center">
            <h1 id="toggleLogin" class="px-10 w-full py-3 cursor-pointer hover:bg-white/10 transition">Entrar</h1>
            <h1 id="toggleRegister" class="bg-white/20 px-10 w-full py-3 cursor-pointer rounded-tr-2xl">Cadastrar-se</h1>
        </div>
        <div class="flex flex-col p-10">
            <div class="flex gap-3 w-full text-white flex-col">
                <button class="border border-white/20 p-3 hover:bg-white/10 w-full rounded-full transition">
                    Entrar com Google
                </button>
                <button class="border border-white/20 p-3 hover:bg-white/10 w-full rounded-full transition">
                    Entrar com Facebook
                </button>
            </div>

            <div class="flex items-center justify-center gap-3 mt-6 mb-3 text-white/70">
                <span class="border-t border-white/20 w-32"></span>
                <p>ou</p>
                <span class="border-t border-white/20 w-32"></span>
            </div>

            <div class="flex flex-col gap-5">

                <!-- login  -->
                <div id="login" class="flex flex-col">
                    <div class="flex flex-col w-full px-3 pb-2">
                        <label class="font-semibold text-white">Email</label>
                        <input type="email" placeholder="@exemplo.com"
                            class="bg-white/10 border border-white/20 px-2 rounded-md mt-1 py-2 text-white placeholder-white/50 outline-none focus:ring-2 focus:ring-blue-400">
                    </div>

                    <div class="flex flex-col w-full px-3 pb-2">
                        <label class="font-semibold text-white">Senha</label>
                        <input type="password" placeholder="**********"
                            class="bg-white/10 border border-white/20 px-2 rounded-md mt-1 py-2 text-white placeholder-white/50 outline-none focus:ring-2 focus:ring-blue-400">
                    </div>
                </div>

                <!-- cadastro -->
                <div id="register" class="hidden flex-col">
                    <div class="flex flex-col w-full px-3 pb-2">
                        <label class="font-semibold text-white">Email</label>
                        <input type="email" placeholder="@exemplo.com"
                            class="bg-white/10 border border-white/20 px-2 rounded-md mt-1 py-2 text-white placeholder-white/50 outline-none focus:ring-2 focus:ring-blue-400">
                    </div>

                    <div class="flex flex-col w-full px-3 pb-2">
                        <label class="font-semibold text-white">Senha</label>
                        <input type="password" placeholder="**********"
                            class="bg-white/10 border border-white/20 px-2 rounded-md mt-1 py-2 text-white placeholder-white/50 outline-none focus:ring-2 focus:ring-blue-400">
                    </div>

                    <div class="flex flex-col w-full px-3 pb-2">
                        <label class="font-semibold text-white">Confirme sua Senha</label>
                        <input type="password" placeholder="**********"
                            class="bg-white/10 border border-white/20 px-2 rounded-md mt-1 py-2 text-white placeholder-white/50 outline-none focus:ring-2 focus:ring-blue-400">
                    </div>
                </div>
                
                <div class="flex text-white gap-2 px-4 items-center">
                    <input type="checkbox">
                    <span>Remember me</span>
                </div>

            </div>

            <button class="bg-blue-500 hover:bg-blue-600 transition rounded-full mt-10 w-full py-3 text-white font-medium">
                Entrar
            </button>
        </div>
    </div>
</div>
<?= $this->endSection() ?>