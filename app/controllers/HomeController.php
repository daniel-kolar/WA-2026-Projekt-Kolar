<?php
declare(strict_types=1);

class HomeController extends Controller
{
    public function index(): void
    {
        $this->view('home/index', [
            'title'         => 'TabStock — Guitars, Tabs, Community',
            'latestPosts'   => (new PostModel())->latest(3),
            'latestGuitars' => (new GuitarModel())->latest(3),
            'latestTabs'    => (new TabModel())->latest(3),
        ]);
    }
}
