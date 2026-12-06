<?php

namespace App\Controllers;

class Personen extends BaseController
{
    public function getIndex()
    {
        var_dump('Gruppennummer: 14');
    }

    public function spalten()
    {
        echo view('templates/header');
        echo view('templates/menu');
        echo view('spalten');
        echo view('templates/footer');
    }
    public function spaltenErstellen()
    {
        echo view('templates/header');
        echo view('templates/menu');
        echo view('spalten_erstellen');
        echo view('templates/footer');
    }
}