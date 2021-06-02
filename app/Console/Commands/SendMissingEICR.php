<?php

namespace App\Console\Commands;

use App\Jobs\SendMailJob;
use App\Mails\MissingEICRMail;
use Illuminate\Console\Command;

class SendMissingEICR extends Command
{
    protected $signature = 'transactions:send-missing-eicr';

    protected $description = 'Send missing EICR';

    public function handle()
    {
        $mail = new MissingEICRMail(['coastline.admin@blueflameheat.co.uk'], []);
        dispatch(new SendMailJob($mail));

        $this->line("Sent");
    }
}
