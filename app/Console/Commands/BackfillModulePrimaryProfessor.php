<?php

namespace App\Console\Commands;

use App\Models\Module;
use Illuminate\Console\Command;

class BackfillModulePrimaryProfessor extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'modules:backfill-primary-professor';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Set primary_professor_id for modules without one using the first course professor and ensure pivot attached';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $count = 0;
        Module::with(['course.professors', 'professors'])
            ->chunkById(200, function ($modules) use (&$count) {
                foreach ($modules as $module) {
                    $updated = false;
                    if (! $module->primary_professor_id) {
                        $firstProfessor = $module->course?->professors()->first();
                        if ($firstProfessor) {
                            $module->primary_professor_id = $firstProfessor->id;
                            $module->saveQuietly();
                            $updated = true;
                        }
                    }
                    if ($module->primary_professor_id && ! $module->professors()->where('users.id', $module->primary_professor_id)->exists()) {
                        $module->professors()->attach($module->primary_professor_id, ['role' => 'professor']);
                        $updated = true;
                    }
                    if ($updated) {
                        $count++;
                    }
                }
            });

        $this->info("Backfilled {$count} modules.");

        return Command::SUCCESS;
    }
}
