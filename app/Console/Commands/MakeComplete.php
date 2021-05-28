<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

class MakeComplete extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:complete {name}
                                {--a|all : Create new controller, resource and request for the route}
                                {--c|controller : Create new controller for the route}
                                {--s|resource : Create new resource for the route}
                                {--r|request : Create new request for the route}
                                {--p|prefix= : prefix path}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new full route with controller and resource and request';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     */
    public function handle()
    {
        $name = Str::ucfirst(Str::camel($this->argument('name')));
        $prefix = $this->option('prefix') ? $this->option('prefix') . '/' : '';

        if ($this->option('controller') || $this->option('all')) {
            Artisan::call("make:controller {$prefix}{$name}Controller -i");
            $this->info('Controller created successfully.');
        }

        if ($this->option('resource') || $this->option('all')) {
            Artisan::call("make:resource {$prefix}{$name}Resource");
            $this->info('Resource created successfully.');
        }

        if ($this->option('request') || $this->option('all')) {
            Artisan::call("make:request {$prefix}{$name}Request");
            $this->info('Request created successfully.');
        }
    }
}
