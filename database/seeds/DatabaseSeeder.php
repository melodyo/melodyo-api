<?php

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
            'albums',
        ];

        $this->start();
        foreach ($dumps as $dump) $this->dumpSqlFile($dump);
        $this->end();
    }
}
