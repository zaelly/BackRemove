<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
    <div class="text-white text-center flex items-center flex-col pt-24 pb-20 px-4">
        
        <h1 class="text-5xl md:text-6xl font-bold mb-2">BackRemove</h1>
        <span class="text-sm effectAnimate font-bold tracking-wide">Com IA, 100% automático e de graça!</span>
        
        <p class="mt-4 text-lg text-gray-300">Remova o Fundo das Suas Fotos ou Imagem Mais Fácil com IA</p>
        
        <div class="mt-10 flex flex-col md:flex-row bg-white text-gray-900 shadow-2xl rounded-3xl overflow-hidden w-full max-w-5xl min-h-[35rem]">
            
            <label for="fileUpload" class="flex-grow hover:bg-blue-50 transition-all duration-300 flex flex-col items-center justify-center p-10 cursor-pointer border-dashed border-4 border-transparent hover:border-blue-200">
                <div class="flex flex-col items-center gap-4">
                    <div class="bg-blue-100 p-6 rounded-full">
                        <i class="fa-solid fa-cloud-arrow-up text-4xl text-blue-600"></i>
                    </div>
                    <div id="upload">
                        <span class="font-bold text-2xl">Selecionar Imagem</span>
                        <p class="text-gray-500 max-w-xs text-sm">
                            Formatos: <span class="font-mono">png, jpg, webp, bmp, heic</span>
                        </p>
                        <span class="text-sm text-blue-400 italic">ou arraste para aqui</span>
                    </div>

                    <button id="btn-processar"></button>
                    
                    <img id="result-img" class="hidden" alt="Imagem processada">
                </div>
                <input type="file" name="fileUpload" id="fileUpload" accept="image/*" class="hidden" onChange="handleFileSelect(this)">
            </label>

            <div class="w-full md:w-80 bg-gray-50 flex flex-col justify-between p-8 border-t-2 md:border-t-0 md:border-l-2 border-gray-200">
                <!-- quando clicar em inteligente/manual vai apagar esse fundo -->
                <div class="space-y-8" id="modifyImg">
                    <div class="flex flex-col gap-3">
                        <p class="font-bold flex items-center gap-2 text-gray-700">
                            <i class="fa-solid fa-paintbrush"></i> Alterar Fundo
                        </p>
                        <div class="flex items-center gap-3 justify-center md:justify-start">
                            <button title="Transparente" class="w-9 h-9 rounded-full border-2 border-gray-300 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] hover:scale-110 transition-transform"></button>
                            <button title="Preto" class="w-9 h-9 rounded-full bg-black hover:scale-110 transition-transform"></button>
                            <button title="Branco" class="w-9 h-9 rounded-full bg-white border-2 border-gray-200 hover:scale-110 transition-transform"></button>
                            <div class="relative w-9 h-9 overflow-hidden rounded-full border-2 border-gray-300 hover:scale-110 transition-transform">
                                <input type="color" class="absolute -top-2 -left-2 w-14 h-14 cursor-pointer" value="#3b82f6">
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex flex-col gap-3">
                        <p class="font-bold text-gray-700">Editar recorte</p>
                        <div class="flex flex-col gap-2">
                            <button id="modify" class="flex items-center gap-2 justify-center rounded-xl p-3 bg-white border border-gray-200 shadow-sm hover:bg-blue-600 hover:text-white transition-all font-semibold">
                                <i class="fa-solid fa-wand-magic-sparkles"></i> Inteligente/Manual
                            </button>
                            <button class="flex items-center gap-2 justify-center rounded-xl p-3 bg-white border border-gray-200 shadow-sm hover:bg-blue-600 hover:text-white transition-all font-semibold">
                                <i class="fa-solid fa-crop-simple"></i> Cortar e Posicionar Imagem
                            </button>
                        </div>
                    </div>
                </div>

                <!-- aparece esse -->
                <div class="hidden flex-col items-center justify-center gap-5" id="optionModify">
                    <div class="flex gap-2 text-blue-600 justify-center">
                        <button class="rounded-lg border-2 border-blue-700 p-3 font-semibold">
                            <i class="fa-solid fa-circle-minus text-2xl"></i>
                            Apagar
                        </button>
                        <button class="rounded-lg border-2 border-blue-700 p-3 font-semibold">
                            <i class="fa-solid fa-circle-plus text-2xl"></i>
                            Restaurar
                        </button>
                    </div>
                    <div class="flex flex-row items-center font-medium">
                        <p class="uppercase text-xs text-gray-500">Tamanho do Pincel</p> 
                        <input type="range" class="w-full h-2 bg-blue-200 rounded-full appearance-none cursor-pointer accent-blue-600" min="1" max="100" value="50" name="" id="">
                    </div>
                    <div class="border-t border-gray-300 flex justify-center items-center gap-3 pt-3">
                        <i class="fa-solid fa-eraser"></i>
                        <p>Apagar Alterações</p>
                    </div>
                </div>

                <div class="mt-8">
                    <button class="w-full rounded-full bg-blue-600 text-white font-bold px-6 py-4 shadow-lg shadow-blue-200 hover:bg-blue-700 hover:scale-105 active:scale-95 transition-all flex items-center justify-center gap-2 text-lg">
                        <i class="fa-solid fa-download"></i>
                        Baixar Imagem
                    </button>
                </div>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>