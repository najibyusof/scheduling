<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ApprovalRoleTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = Carbon::now()->format('Y-m-d H:i:s');

        DB::table('approval_role')->insertOrIgnore([
            [
                'id' => 1,
                'approval_role_name' => 'PROGRAM COORDINATOR',
                'approval_role_description' => 'Reviews and approves at programme level',
                'isActive' => 'Y',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 2,
                'approval_role_name' => 'DEPARTMENT HEAD',
                'approval_role_description' => 'Approves at department level',
                'isActive' => 'Y',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 3,
                'approval_role_name' => 'DEAN',
                'approval_role_description' => 'Approves at faculty level',
                'isActive' => 'Y',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 4,
                'approval_role_name' => 'ACADEMIC REGISTRAR',
                'approval_role_description' => 'Approves academic records and scheduling',
                'isActive' => 'Y',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
