<?php

namespace App\Models;

use CodeIgniter\Model;

class VoteModel extends Model
{
    protected $table            = 'votes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['voter_id', 'candidate_id', 'position_id', 'created_at'];

    public function getResults()
    {
        return $this->select('candidates.name as candidate_name, positions.title as position_title, COUNT(votes.id) as total_votes')
                    ->join('candidates', 'candidates.id = votes.candidate_id')
                    ->join('positions', 'positions.id = votes.position_id')
                    ->groupBy('votes.candidate_id, candidates.name, positions.title')
                    ->findAll();
    }
}
