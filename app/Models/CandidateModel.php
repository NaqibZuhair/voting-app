<?php

namespace App\Models;

use CodeIgniter\Model;

class CandidateModel extends Model
{
    protected $table            = 'candidates';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['position_id', 'name', 'vision', 'mission', 'photo'];

    public function getCandidatesWithPosition()
    {
        return $this->select('candidates.*, positions.title as position_title')
                    ->join('positions', 'positions.id = candidates.position_id')
                    ->findAll();
    }
}
