<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'BackRemove' ?></title>
    <link rel="stylesheet" href="<?= base_url('css/index.css') ?>">
    <script src="<?= base_url('js/index.js') ?>"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/js/all.min.js" integrity="sha512-6BTOlkauINO65nLhXhthZMtepgJSghyimIalb+crKRPhvhmsCdnIuGcVbR5/aQY2A+260iC1OPy1oCdB6pSSwQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</head>   
    <body class="bg-gray-900 min-h-screen flex flex-col">

        <?php 
            $url = current_url();

            if(str_contains($url, 'login')){
                echo view('template/navbarLogo');
            }else{
                echo view('template/navbar');
            }
        ?>

        <main class="flex-grow">
            <?= $this->renderSection('content') ?>            
        </main>

        <?= view('template/footer') ?>
        
    </body>
</html>