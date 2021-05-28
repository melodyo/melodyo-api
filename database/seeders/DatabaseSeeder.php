<?php

namespace Database\Seeders;

class DatabaseSeeder extends DBSeeder
{

    protected $all_step = 2;

    /**
     * Seed the application"s database.
     *
     * @return void
     */
    public function run()
    {
        $dumps = [
            'admins',
            'albums',
            'artists',
            'categories',
            'tags',
            'media',
            'users',
        ];

        $this->start();
        foreach ($dumps as $dump) $this->dumpSqlFile($dump);
        $this->end();
    }
}
