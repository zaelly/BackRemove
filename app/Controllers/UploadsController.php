<?php

namespace App\Controllers;

class UploadsController extends BaseController
{
    public function index(): string
    {
        return view('pages/uploads');
    }

    public function upload(){
        // 1. Pega o arquivo enviado pelo JS
        $file = $this->request->getFile('image');

        if($file->isValid() && !$file->hasMoved()){
            $filePath = $file->store(); // Salva o arquivo e retorna o caminho
        } else {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Arquivo inválido']);
        }
        // 2. Configura a chamada para o container da IA (Docker)
        // Retorna a imagem em base64 para o JS exibir facilmente
    }
    
}
