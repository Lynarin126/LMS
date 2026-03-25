<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LessonContent;
use App\Models\Course;

class LessonContentSeeder extends Seeder
{
    public function run()
    {
        $course = Course::first();

        if (!$course) {
            echo "❌ គ្មាន Course ទេ! សូម Seed Course សិន.\n";
            return;
        }

        LessonContent::insert([
            [
                'course_id'    => $course->id,
                'unit_title'   => 'Unit 1 - Basic',
                'unit_order'   => 1,
                'lesson_title' => 'Introduction to Programming',
                'content_type' => 'text',
                'lesson_order' => 1,
                'description'  => 'Learn basic programming concepts',
                'text_content' => 'This is lesson 1 content.',
                'video_url'    => null,
                'content_file_path' => null,
                'content_file_name' => null,
                'content_file_mime' => null,
                'content_file_size' => null,
                'thumbnail_path'    => null,
                'status'       => 'active',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'course_id'    => $course->id,
                'unit_title'   => 'Unit 1 - Basic',
                'unit_order'   => 1,
                'lesson_title' => 'Variables & Data Types',
                'content_type' => 'video',
                'lesson_order' => 2,
                'description'  => 'Learn about variables',
                'text_content' => null,
                'video_url'    => 'https://www.youtube.com/watch?v=example',
                'content_file_path' => null,
                'content_file_name' => null,
                'content_file_mime' => null,
                'content_file_size' => null,
                'thumbnail_path'    => null,
                'status'       => 'active',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'course_id'    => $course->id,
                'unit_title'   => 'Unit 2 - Intermediate',
                'unit_order'   => 2,
                'lesson_title' => 'Download Study Materials',
                'content_type' => 'file',
                'lesson_order' => 1,
                'description'  => 'Download PDF resources',
                'text_content' => null,
                'video_url'    => null,
                'content_file_path' => null,
                'content_file_name' => null,
                'content_file_mime' => null,
                'content_file_size' => null,
                'thumbnail_path'    => null,
                'status'       => 'draft',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
        ]);

        echo "✅ Seeded Lessons!\n";
    }
}