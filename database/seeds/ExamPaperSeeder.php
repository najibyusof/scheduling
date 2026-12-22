<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;


class ExamPaperSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('subject_exam_papers')->insertOrIgnore([
        	[
        		'id' => 1,
				'subject_id' => 1,
				'paper_code' => 'P01S01',
				'paper_name' => 'PAPER 1 SUBJECT 1',
				'duration' => '60',
				'isActive' => 'Y',
				'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
				'updated_at' => Carbon::now()->format('Y-m-d H:i:s')
        	],
        	[
        		'id' => 2,
				'subject_id' => 1,
				'paper_code' => 'P02S01',
				'paper_name' => 'PAPER 2 SUBJECT 1',
				'duration' => '60',
				'isActive' => 'Y',
				'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
				'updated_at' => Carbon::now()->format('Y-m-d H:i:s')
        	],
        	[
        		'id' => 3,
				'subject_id' => 3,
				'paper_code' => 'P01S02',
				'paper_name' => 'PAPER 1 SUBJECT 2',
				'duration' => '60',
				'isActive' => 'Y',
				'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
				'updated_at' => Carbon::now()->format('Y-m-d H:i:s')
        	],
        	[
        		'id' => 4,
				'subject_id' => 2,
				'paper_code' => 'P02S02',
				'paper_name' => 'PAPER 2 SUBJECT 2',
				'duration' => '60',
				'isActive' => 'Y',
				'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
				'updated_at' => Carbon::now()->format('Y-m-d H:i:s')
        	],
        	[
        		'id' => 5,
				'subject_id' => 3,
				'paper_code' => 'P01S03',
				'paper_name' => 'PAPER 1 SUBJECT 3',
				'duration' => '60',
				'isActive' => 'Y',
				'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
				'updated_at' => Carbon::now()->format('Y-m-d H:i:s')
        	],
        	[
        		'id' => 6,
				'subject_id' => 3,
				'paper_code' => 'P02S03',
				'paper_name' => 'PAPER 2 SUBJECT 3',
				'duration' => '60',
				'isActive' => 'Y',
				'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
				'updated_at' => Carbon::now()->format('Y-m-d H:i:s')
        	],
        	[
        		'id' => 7,
				'subject_id' => 4,
				'paper_code' => 'P01S04',
				'paper_name' => 'PAPER 1 SUBJECT 4',
				'duration' => '60',
				'isActive' => 'Y',
				'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
				'updated_at' => Carbon::now()->format('Y-m-d H:i:s')
        	],
        	[
        		'id' => 8,
				'subject_id' => 4,
				'paper_code' => 'P02S04',
				'paper_name' => 'PAPER 2 SUBJECT 4',
				'duration' => '60',
				'isActive' => 'Y',
				'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
				'updated_at' => Carbon::now()->format('Y-m-d H:i:s')
        	],
        	[
        		'id' => 9,
				'subject_id' => 5,
				'paper_code' => 'P01S05',
				'paper_name' => 'PAPER 1 SUBJECT 5',
				'duration' => '60',
				'isActive' => 'Y',
				'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
				'updated_at' => Carbon::now()->format('Y-m-d H:i:s')
        	],
        	[
        		'id' => 10,
				'subject_id' => 5,
				'paper_code' => 'P02S05',
				'paper_name' => 'PAPER 2 SUBJECT 5',
				'duration' => '60',
				'isActive' => 'Y',
				'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
				'updated_at' => Carbon::now()->format('Y-m-d H:i:s')
        	],
        	[
        		'id' => 11,
				'subject_id' => 5,
				'paper_code' => 'P01S04',
				'paper_name' => 'PAPER 1 SUBJECT 5',
				'duration' => '60',
				'isActive' => 'Y',
				'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
				'updated_at' => Carbon::now()->format('Y-m-d H:i:s')
        	],
        	[
        		'id' => 12,
				'subject_id' => 5,
				'paper_code' => 'P02S05',
				'paper_name' => 'PAPER 2 SUBJECT 5',
				'duration' => '60',
				'isActive' => 'Y',
				'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
				'updated_at' => Carbon::now()->format('Y-m-d H:i:s')
        	]
        ]);
    }
}
