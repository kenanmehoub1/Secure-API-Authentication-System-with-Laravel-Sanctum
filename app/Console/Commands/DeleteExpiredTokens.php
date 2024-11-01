<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\token;
use Carbon\Carbon;
class DeleteExpiredTokens extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tokens:delete-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'delete all expired tokens order than three days';

    /**
     * Execute the console command.
     */
    public function handle()
    {
      //We have set a date not exceeding 3 days
        $expiratinDate = Carbon::now()->subDays(3);
        
        //Delete all expired tokens
        $deletedCount=token::where('expired_at','<',$expiratinDate)->delete();
        
        //Show the number of deleted tokens
        $this->info("Delete{$deletedCount} expired tokens .");
    }
}
