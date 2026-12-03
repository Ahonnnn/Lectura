<?php

namespace App\Models;

use Illuminate\Support\Arr;

class Course
{
    public static function all()
    {
        return [
            [
                'id' => '1',
                'slug' => 'pemprograman-web',
                'classcode' => 'CS245501029',
                'title' => 'Pemprograman Web',
                'time' => '12.30-14.30',
                'room' => 'TI-1',
                'dosen' => 'Abdul',
            ],

            [
                'id' => '2',
                'slug' => 'pemprograma-framework',
                'classcode' => 'CS245501027',
                'title' => 'Pemprograman Framework',
                'time' => '10.30-12.30',
                'room' => 'TI-2',
                'dosen' => 'Herkules',
            ],

            [
                'id' => '3',
                'slug' => 'forensik-jaringan',
                'classcode' => 'CS245501028',
                'title' => 'Forensik Jaringan',
                'time' => '12.30-15.30',
                'room' => 'TI-3',
                'dosen' => 'Abdul Hadi',
            ],

        ];
    }

    public static function find($slug)
    {
        // return Arr::first(static::all(), function ($post) use ($slug) {
        //     return $post['slug'] == $slug;
        // });

        $course = Arr::first(static::all(), fn ($course) => $course['slug'] == $slug);

        if (! $course) {
            abort(404);
        }

        return $course;
    }
}
