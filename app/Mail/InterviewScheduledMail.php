<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\InterviewRequest;
use App\Models\JobPost;


class InterviewScheduledMail extends Mailable
{
    use Queueable, SerializesModels;

    public InterviewRequest $request;
    public JobPost $job;
    public string $candidateName;

    public function __construct(InterviewRequest $request, JobPost $job, string $candidateName)
    {
        $this->request       = $request;
        $this->job           = $job;
        $this->candidateName = $candidateName;
    }

    public function build()
    {
        $r   = $this->request;
        $job = $this->job;

        $subject = "Interview Scheduled — {$job->job_title}".($job->company_name ? " ({$job->company_name})" : "");

        return $this->subject($subject)
            ->view('emails.interviews.scheduled')
            ->with([
                'r'   => $r,
                'job' => $job,
                'candidateName' => $this->candidateName,
            ]);
    }
}