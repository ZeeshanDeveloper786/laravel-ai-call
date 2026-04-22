<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Http\Controllers\CallController;

#[Signature('app:make-scheduled-call')]
#[Description('Command description')]
class MakeScheduledCall extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        CallController::makeCall($id);
    }
}
