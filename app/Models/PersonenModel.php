<?php

namespace App\Models;

use CodeIgniter\Model;

class PersonenModel extends Model
{
    protected $table      = 'personen';
    protected $returnType = 'array';

    public function getData()
    {
        return $this->findAll();
    }
}