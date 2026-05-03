<?php

namespace App\Controllers;

use App\Models\CandidateModel;
use App\Models\PositionModel;
use App\Models\VoteModel;
use App\Models\VoterModel;

class Vote extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        if (session()->get('is_voted')) {
            return redirect()->to('/dashboard')->with('info', 'You have already voted.');
        }

        $candidateModel = new CandidateModel();
        $positionModel = new PositionModel();

        $data['positions'] = $positionModel->findAll();
        $data['candidates'] = $candidateModel->findAll();

        return view('voting_page', $data);
    }

    public function submitVote()
    {
        if (!session()->get('logged_in') || session()->get('is_voted')) {
            return redirect()->to('/login');
        }

        $voteModel = new VoteModel();
        $voterModel = new VoterModel();
        $voterId = session()->get('voter_id');
        $votes = $this->request->getPost('votes'); // Array of position_id => candidate_id

        if (empty($votes)) {
            return redirect()->back()->with('error', 'Please select candidates.');
        }

        foreach ($votes as $positionId => $candidateId) {
            $voteModel->insert([
                'voter_id'     => $voterId,
                'candidate_id' => $candidateId,
                'position_id'  => $positionId,
                'created_at'   => date('Y-m-d H:i:s'),
            ]);
        }

        $voterModel->update($voterId, ['is_voted' => true]);
        session()->set('is_voted', true);

        return redirect()->to('/dashboard')->with('success', 'Thank you for voting!');
    }
}
