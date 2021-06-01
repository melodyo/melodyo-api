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
            'album_tag',
            'artist_tag',
            'album_artist',
            'musics',
            'music_sources',
            'media',
            'pages',
            'slides',
            'widgets',
            'versions',
            'users',
        ];

        $this->start();
        foreach ($dumps as $dump) $this->dumpSqlFile($dump);
        $this->end();
    }
}
