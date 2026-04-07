<?php

namespace App\Controllers;

class UploadsController extends BaseController
{
    public function index(): string
    {
        return view('pages/uploads');
    }
}
