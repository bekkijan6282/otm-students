<?php

namespace App\Console\Commands;

use App\Jobs\StudentIntegrationJob;
use App\Models\Student;
use App\Models\StudentIntegrationTime;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SetStudentIntegrationCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'set:student-integration';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        StudentIntegrationTime::where('is_active', true)->update(['is_active' => false]);

        StudentIntegrationTime::create([
            'is_active' => true,
            'updated_time' => Carbon::now(),
        ]);

        Student::chunk(500, function($students) {
            foreach ($students as $student) {
                StudentIntegrationJob::dispatch($student->id);
            }
        });
    }
}
