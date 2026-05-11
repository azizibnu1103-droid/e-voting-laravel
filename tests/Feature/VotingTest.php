<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Voter;
use App\Models\Candidate;
use Illuminate\Foundation\Testing\RefreshDatabase;

class VotingTest extends TestCase
{
    use RefreshDatabase;

    public function test_voting_success()
    {
        $voter = Voter::create([
            'name' => 'Aziz'
        ]);

        $candidate = Candidate::create([
            'name' => 'Calon A'
        ]);

        $response = $this->post('/vote', [
            'voter_id' => $voter->id,
            'candidate_id' => $candidate->id
        ]);

        $response->assertRedirect('/result');
    }

    public function test_duplicate_vote()
    {
        $voter = Voter::create([
            'name' => 'Aziz',
            'has_voted' => true
        ]);

        $candidate = Candidate::create([
            'name' => 'Calon A'
        ]);

        $response = $this->post('/vote', [
            'voter_id' => $voter->id,
            'candidate_id' => $candidate->id
        ]);

        $response->assertSessionHasErrors();
    }
}