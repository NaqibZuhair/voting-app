<?php

namespace App\Controllers;

use App\Models\VoteModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $voteModel = new VoteModel();
        $data['results'] = $voteModel->getResults();

        return view('result_dashboard', $data);
    }
}
