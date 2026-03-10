<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Submission;
use App\Models\Card;
use App\Models\User;
use Carbon\Carbon;

class SubmissionSeeder extends Seeder
{
    public function run(): void
    {
        // Get cards that are in review or done status
        $cards = Card::whereHas('board', function ($query) {
            $query->whereIn('board_name', ['Review', 'Done', 'Testing']);
        })->get();

        if ($cards->isEmpty()) {
            return;
        }

        // Get some members to create submissions
        $members = User::where('role', 'member')->pluck('user_id')->toArray();

        foreach ($cards->take(10) as $index => $card) {
            $submitterId = $members[array_rand($members)];
            
            // Create submissions with different statuses
            $statuses = ['pending', 'approved', 'rejected', 'revision'];
            $status = $statuses[$index % count($statuses)];
            
            $submission = Submission::create([
                'card_id' => $card->card_id,
                'submitted_by' => $submitterId,
                'submission_link' => 'https://github.com/example/project-' . $card->card_id . '/pull/' . rand(1, 100),
                'description' => 'Completed task: ' . $card->card_title . '. All requirements have been implemented and tested.',
                'status' => $status,
                'submitted_at' => Carbon::now()->subDays(rand(1, 7)),
            ]);

            // Add review comments for some submissions
            if (in_array($status, ['approved', 'rejected', 'revision'])) {
                $reviewers = User::whereIn('role', ['admin', 'member'])
                    ->whereHas('projectMemberships', function ($query) use ($card) {
                        $query->where('role', 'lead')
                              ->where('project_id', $card->board->project_id);
                    })
                    ->pluck('user_id')
                    ->toArray();

                if (!empty($reviewers)) {
                    $submission->update([
                        'reviewed_by' => $reviewers[0],
                        'review_comment' => $this->getReviewComment($status),
                        'reviewed_at' => Carbon::now()->subDays(rand(0, 5)),
                    ]);
                }
            }
        }
    }

    private function getReviewComment($status): string
    {
        $comments = [
            'approved' => [
                'Great work! Code looks clean and well-documented.',
                'Excellent implementation. All tests are passing.',
                'Perfect! Meets all requirements and follows best practices.',
                'Outstanding work. Ready for deployment.',
            ],
            'rejected' => [
                'This needs significant rework. Please review the requirements again.',
                'Code quality is not up to standards. Please refactor.',
                'Missing critical functionality. Needs complete revision.',
            ],
            'revision' => [
                'Good start, but needs some improvements. Please add error handling.',
                'Almost there! Please fix the validation issues and update tests.',
                'Minor changes needed. Please update the documentation and resubmit.',
                'Please optimize the database queries and add caching.',
            ],
        ];

        $statusComments = $comments[$status] ?? ['Reviewed.'];
        return $statusComments[array_rand($statusComments)];
    }
}
