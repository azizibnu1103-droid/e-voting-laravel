<?php

namespace App\Http\Controllers;

use App\Models\Candidate;

class VotingController extends Controller
{
    /**
     * HALAMAN VOTING
     */
    public function index()
    {
        $candidates = Candidate::all();

        return view('voting.index', compact('candidates'));
    }

    /**
     * PROSES VOTING
     */
    public function vote($id)
    {
        // CARI KANDIDAT
        $candidate = Candidate::find($id);

        // VALIDASI
        if (!$candidate) {

            return redirect('/')
                ->withErrors('Kandidat tidak ditemukan');

        }

        // TAMBAH SUARA
        $candidate->votes += 1;

        // SIMPAN
        $candidate->save();

        // REDIRECT
        return redirect('/result');
    }

    /**
     * HALAMAN HASIL
     */
    public function result()
    {
        $candidates = Candidate::all();

        return view('voting.result', compact('candidates'));
    }
}