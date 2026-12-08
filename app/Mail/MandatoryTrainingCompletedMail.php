<?php

namespace App\Mail;

use App\Models\Registration;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MandatoryTrainingCompletedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $registration;
    public $user;
    public $earned_points;
    public $total_points;
    public $certificates;

    public function __construct(
        Registration $registration,
        User $user,
        $earnedPoints,
        $totalPoints,
        array $certificates
    ) {
        $this->registration = $registration;
        $this->user = $user;
        $this->earned_points = $earnedPoints;
        $this->total_points = $totalPoints;
        $this->certificates = $certificates;
    }

    public function build()
    {
        $applicantName = trim(
            $this->registration->first_name . ' ' .
            ($this->registration->middle_name ?? '') . ' ' .
            $this->registration->family_name . ' ' .
            ($this->registration->suffix ?? '')
        );

        $mail = $this->subject(
            '[CAAC Membership] Training Completed – Proceed to Share Capital Subscription'
        )
        ->view('emails.mandatory-training-completed')
        ->with([
            'applicant_name' => $applicantName,
            'earned_points' => $this->earned_points,
            'total_points' => $this->total_points,
        ]);

        foreach ($this->certificates as $certificate) {
            $mail->attachData(
                $certificate['content'],
                $certificate['filename'],
                [
                    'mime' => 'application/pdf',
                ]
            );
        }

        return $mail;
    }
}