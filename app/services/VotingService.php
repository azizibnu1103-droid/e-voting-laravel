<?php

namespace App\Services;

use App\Models\Voter;
use App\Models\Candidate;
use Illuminate\Support\Facades\DB;
use Exception;

class VotingService
{
    /**
     * Proses voting
     */
    public function vote(int $voterId, int $candidateId): bool
    {
        return DB::transaction(function () use ($voterId, $candidateId) {

            $voter = Voter::findOrFail($voterId);
            $candidate = Candidate::findOrFail($candidateId);

            // Proteksi double voting
            if ($voter->has_voted) {
                throw new Exception('Pemilih sudah melakukan voting');
            }

            // Tambah suara kandidat
            $candidate->increment('votes');

            // Tandai pemilih sudah vote
            $voter->update([
                'has_voted' => true
            ]);

            return true;
        });
    }

    /**
     * Ambil hasil voting
     */
    public function results()
    {
        return Candidate::pluck('votes', 'name');
    }
}