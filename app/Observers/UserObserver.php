<?php

namespace App\Observers;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\ActivityLog;
use App\Mail\UserCreatedMail;
use App\Mail\UserDeletedMail;
use App\Mail\UserupdatedMail;
use Illuminate\Support\Facades\Log;
use App\Jobs\SendWelcomeEmailjob;


class UserObserver
{

    public function creating(User $user): void
    {

        if(Auth::check()){
            $user->created_by = Auth::id();
            $user->updated_by = Auth::id();
        }

    }

    public function created(User $user): void
    {
        try{
            Log::info('User created email sent', ['email' => $user->email]);
            SendWelcomeEmailjob::dispatch($user);

            ActivityLog::create([
            'log_type' => 'created',
            'model' => 'User',
            'model_id' => $user->id,
            'new_values' =>json_encode($user->getAttributes()),
            'performed_by' => Auth::id(),
        ]);

        }catch(\Exception $e){
            log::error('Mail failed', ['error' => $e->getMessage()]);
        }


        Mail::to($user->email)->send(new UserCreatedMail($user));
    }


    public function updating(User $user): void
    {

        if(Auth::check()){
            $user->updated_by = Auth::id();
        }

    }

    public function updated(User $user): void
    {
    try{

        Log::info('User Created email sent', ['email' => $user->email]);

         ActivityLog::create([
            'log_type' => 'updated',
            'model' => 'User',
            'model_id' => $user->id,
            'old_values' => $user->getOriginal(),
            'new_values' => $user->getDirty(),
            'performed_by' => Auth::id(),
        ]);

    }catch(\Exception $e)
    {
        Log::error('Mail failed', ['error' => $e->getMessage()]);
    }
    
        Mail::to($user->email)->send(new UserupdatedMail($user));
    }

      public function deleted(User $user): void
    {

        try{
            Log::info('User Created email sent', ["email" => $user->email]);

             ActivityLog::create([
            'log_type' => 'deleted',
            'model' => 'User',
            'model_id' => $user->id,
            'old_values' => $user->getattributes(),
            'performed_by' => Auth::id(),

        ]);
        }catch(\Exception $e)
        {
            Log::error('Mail failed', ['error' => $e->getMessage()]);
        }

        Mail::to($user->email)->send(new UserDeletedMail($user));

    }



    public function restored(User $user): void
    {
        //
    }


    public function forceDeleted(User $user): void
    {
        //
    }
}
