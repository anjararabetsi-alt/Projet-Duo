<?php
class HomeController extends BaseController
{
    public function index(): void
    {
        $this->page('home', 'Accueil');
    }
}
