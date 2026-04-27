<?= $this->extend('layouts/main') ?>
<?=
    $zayAnime = base_url('img/cameraDeno.png'),
    $camera = base_url('img/forPro.jpg'),
    $contact = base_url('img/contact.png')
    
?>


<?=  $this->section('content') ?>
    <div class="flex items-center justify-center flex-col min-h-screen gap-6 text-white text-center py-4"> 

        <div class="items-center text-center flex justify-center text-white font-medium w-full py-28 bg-[url('<?= base_url('img/iDeno.jpg') ?>')]">
            <h1 class="font-bold text-[3rem] tracking-wide mb-1 text-gray-800 break-words max-w-[1200px] mx-auto">
                Remova o fundo das suas fotos ou imagens de forma fácil e rápida com o BackRemove!
            </h1>
        </div>

        <div class="items-center flex justify-center flex-col gap-6">
            <div class="flex-col lg:flex-row gap-6 flex items-center justify-center">
                <div class="bg-[url('<?= base_url('img/iDeno.jpg') ?>')] lg:w-[25rem] w-[15rem] mt-6 mx-auto border-4 border-gray-700 rounded-3xl shadow-lg">
                    <img src="<?= $zayAnime ?>" alt="Zay Anime" class="w-full mx-auto rounded-3xl h-full object-cover rounded-3xl">
                </div>

                <div class="text-white text-md md:text-lg max-w-2xl text-left px-3 sm:px-5">
                    <h1 class="font-medium text-[2rem] tracking-wide mb-5 text-white break-words">Sobre o Projeto</h1>  

                    <p class="break-words">BackRemove é um projeto de código aberto desenvolvido por 
                        <a href="https://github.com/zaelly" target="_blank" class="hover:text-blue-200 text-blue-300 font-bold tracking-wide">
                            Zaelly Barbosa
                        </a>
                    </p>
                    <p class="mt-4 break-words">
                        O objetivo do <strong>BackRemove</strong> é fornecer uma solução simples e eficiente para remover fundos de imagens, utilizando técnicas 
                        avançadas de processamento de imagem. O projeto é construído com PHP e CodeIgniter, e utiliza a biblioteca RemBG para realizar 
                        a remoção de fundo.
                    </p>
                    
                    <div class="text-center items-center justify-between font-bold mt-6 flex flex-col md:flex-row gap-4">
                        <p class="border rounded-lg border-white px-5 py-2 hover:scale-105 duration-200 ease-in-outtransition hover:text-gray-800 hover:bg-blue-100"><span>PHP</span></p>
                        <p class="border rounded-lg border-white px-5 py-2 hover:scale-105 duration-200 ease-in-outtransition hover:text-gray-800 hover:bg-blue-100"><span>CodeIgniter</span></p>
                        <p class="border rounded-lg border-white px-5 py-2 hover:scale-105 duration-200 ease-in-outtransition hover:text-gray-800 hover:bg-blue-100"><span>RemBG</span></p>
                        <p class="border rounded-lg border-white px-5 py-2 hover:scale-105 duration-200 ease-in-outtransition hover:text-gray-800 hover:bg-blue-100"><span>Javascript</span></p>
                        <p class="border rounded-lg border-white px-5 py-2 hover:scale-105 duration-200 ease-in-outtransition hover:text-gray-800 hover:bg-blue-100"><span>Tailwind</span></p>
                    </div>
                </div>
            </div>
            
            <!-- <div class="flex-col lg:flex-row gap-6 flex items-center justify-center">
                <div class="bg-[url('<?= base_url('img/iDeno.jpg') ?>')] lg:hidden block lg:w-[25rem] w-[15rem] mt-6 mx-auto border-4 border-gray-700 rounded-3xl shadow-lg">
                    <img src="<?= $camera ?>" alt="Zay Anime" class="w-full h-full object-cover rounded-3xl">
                </div>

                <div class="text-white text-md md:text-lg max-w-2xl text-left px-3 sm:px-5">
                    <h1 class="font-medium text-[2rem] tracking-wide mb-5 text-white break-words">Pra quem é feito?</h1>  

                    <p class="mt-4 break-words">
                        O BackRemove é ideal para fotógrafos, designers gráficos, e qualquer pessoa que precise remover 
                        fundos de imagens de forma rápida e fácil. O projeto é gratuito e de código aberto, permitindo que qualquer pessoa possa contribuir 
                        e melhorar a ferramenta.
                    </p>
                </div>
                
                <div class="bg-[url('<?= base_url('img/iDeno.jpg') ?>')] hidden lg:block lg:w-[25rem] w-[15rem] mt-6 mx-auto border-4 border-gray-700 rounded-3xl shadow-lg">
                    <img src="<?= $camera ?>" alt="Zay Anime" class="w-full h-full object-cover rounded-3xl">
                </div>
            </div>
            
            <div class="flex-col lg:flex-row gap-6 flex items-center justify-center">
                <div class="bg-[url('<?= base_url('img/iDeno.jpg') ?>')] hidden lg:block lg:w-[25rem] w-[15rem] mt-6 mx-auto border-4 border-gray-700 rounded-3xl shadow-lg">
                    <img src="<?= $contact ?>" alt="Zay Anime" class="w-full h-full object-cover rounded-3xl">
                </div>

                <div class="text-white text-md md:text-lg max-w-2xl text-left px-3 sm:px-5">
                    <h1 class="font-medium text-[2rem] tracking-wide mb-5 text-white break-words">Como entro em contato?</h1>  

                    <p class="mt-4 break-words">
                        Se você tiver alguma <a href="<?= base_url('contact') ?>" class="hover:text-blue-200 text-blue-300 font-bold tracking-wide">dúvida, sugestão ou quiser contribuir para o projeto</a>, sinta-se à vontade para 
                        entrar em contato através da página de contato ou visitar o repositório no GitHub.
                    </p>
                </div> 
            </div> -->
        </div>
    </div>
<?=  $this->endSection() ?>