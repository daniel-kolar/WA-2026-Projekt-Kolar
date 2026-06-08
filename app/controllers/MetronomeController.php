<?php
declare(strict_types=1);

class MetronomeController extends Controller
{
    public function index(): void
    {
        $this->view('metronome/index', [
            'title' => 'Metronom — TabStock',
        ]);
    }
}
