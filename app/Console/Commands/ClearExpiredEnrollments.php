<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Enrollment;
use Carbon\Carbon;

class ClearExpiredEnrollments extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'enrollment:clear-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clear enrollments older than 31 days';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $cutoffDate = Carbon::now()->subDays(31);

        $deleted = Enrollment::where('created_at', '<', $cutoffDate)->delete();

        $this->info("Deleted $deleted expired enrollments.");
    }
}
