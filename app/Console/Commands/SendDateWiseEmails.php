<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Mail\UserCreatedMail;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Jobs\SendWelcomeEmailjob;

class SendDateWiseEmails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */


    protected $signature = 'email:date-wise';
    protected $description = 'Send date-wise automatic emails';

    /**
     * Execute the console command.
     */


   public function handle(): int
{

    // throw new \Exception('Intentional failure for testing');

    $today = Carbon::today();

    // $users = User::where('status', 'pending')->get();
    $users = User::all();

    // $users = User::where('email', '<',  now()->subMinutes(2));

    if ($users->isEmpty()) {
        $this->info('No pending emails');
        return Command::SUCCESS;
    }

    foreach ($users as $user) {
        SendWelcomeEmailjob::dispatch($user);
    }

    $this->info('Date-wise emails dispatched successfully.');

    return Command::SUCCESS;

}

}
