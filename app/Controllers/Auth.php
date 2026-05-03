<?php

namespace App\Controllers;

use App\Models\VoterModel;

class Auth extends BaseController
{
    public function login()
    {
        return view('login');
    }

    public function attemptLogin()
    {
        $voterModel = new VoterModel();
        $studentId = $this->request->getPost('student_id');
        $password = $this->request->getPost('password');

        $voter = $voterModel->where('student_id', $studentId)->first();

        if ($voter && password_verify($password, $voter['password'])) {
            session()->set([
                'voter_id' => $voter['id'],
                'name'     => $voter['name'],
                'is_voted' => $voter['is_voted'],
                'logged_in' => true,
            ]);
            return redirect()->to('/vote');
        }

        return redirect()->back()->with('error', 'Invalid Student ID or Password');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
