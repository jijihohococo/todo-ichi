<?php

namespace App\Controllers;

use JiJiHoHoCoCo\IchiRoute\Controller\BaseController;

class PageController extends BaseController
{
    /**
     * GET /
     */
    public function index()
    {
        $viteConfig = getViteConfig();
        return view('index', $viteConfig);
    }
}
