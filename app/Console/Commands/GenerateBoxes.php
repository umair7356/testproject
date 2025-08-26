<?php

namespace App\Console\Commands;

use App\Mail\TaskDoneMail;
use App\Models\Box;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;

use Illuminate\Support\Facades\Log;

class GenerateBoxes extends Command
{
    protected $signature = 'boxes:generate';
    protected $description = 'Generate boxes every minute, doubling until total reaches 16 then email once';

    public function handle(): int
    {
        $colors = ['red', 'yellow', 'green', 'blue', 'pink', 'grey'];

         $count = Box::count();

        Log::info("boxes:generate started. Current box count: {$count}");

      
        if ($count >= 16) {
           
            if (!Cache::get('boxes_done_emailed')) {
                $fullName = 'HR';
                Log::info("boxes:generate started. Current 2222");
               
                Mail::to('Dawood.ahmed@collaborak.com')->send(new TaskDoneMail($fullName));

                Cache::forever('boxes_done_emailed', true);
                $this->info('Limit reached. Email sent once.');
            } else {
                $this->info('Limit reached. Email already sent earlier.');
            }
            return self::SUCCESS;
        }

  
        $toCreate = ($count === 0) ? 1 : $count;

       
        if ($count + $toCreate > 16) {
            $toCreate = 16 - $count;
        }

        if ($toCreate > 0) {
            for ($i = 0; $i < $toCreate; $i++) {
                Box::create([
                    'height' => 40,
                    'width' => 100,
                    'color' => $colors[array_rand($colors)],
                ]);
            }
            $this->info("Created {$toCreate} boxes. Total now: " . ($count + $toCreate));
        } else {
            $this->info("Already at maximum of 16 boxes. No new boxes created.");
        }

        return self::SUCCESS;

    }
}
