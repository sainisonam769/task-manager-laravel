<?php

namespace Database\Seeders;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    
        public function run()
        {
            $user = User::first();

            if (!$user) {
                return;
            }

            for ($i = 1; $i <= 20; $i++) {

                $task = new Task();

               $task->title = "My Task " . $i;
               $task->description = "This is task number " . $i;

            
                if ($i % 2 == 0) {
                    $task->status = 1; 
                } else {
                    $task->status = 0; 
                }

                $task->due_date = now()->addDays($i);
                $task->user_id = $user->id;

                $task->save();
            }
        }
  
}
