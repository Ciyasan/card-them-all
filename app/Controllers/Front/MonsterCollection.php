<?php

namespace App\Controllers\Front;

use App\Controllers\BaseController;
use App\Controllers\SiteController;
use CodeIgniter\HTTP\ResponseInterface;

class MonsterCollection extends SiteController
{


    public function index()
    {
        return $this->render('front/collections-monstres/index');
    }
}
