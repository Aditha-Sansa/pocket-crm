<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class BlowAKiss extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'blow-a-kiss-to {name?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Blow a kiss to someone special while you are working. Remind them you care.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name = $this->argument('name') ?? 'Someone special';
        $message = "Dear {$name},"." This is for you.  ε(´｡•᎑•`)っ 💕";
        $this->info($message);

        Mail::to('madhukasewwandi6@gmail.com')
            ->send(new \App\Mail\GeneralMessage("Dear {$name}, This is for you.  ε(´｡•᎑•`)っ 💕"));
        $this->info('sent.');
    }
}
