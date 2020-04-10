<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

class MakeCompleteModel extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:complete-model {model}
                                {--a|all : Create all new controllers, resources and requests for the model}
                                {--m|model : Create a new model}
                                {--c|controllers : Create all new controllers for the model}
                                {--s|resources : Create all new resources for the model}
                                {--r|requests : Create all new requests for the model}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new full model with all controller and resource and request';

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
        $model = Str::ucfirst(Str::camel($this->argument('model')));

        Artisan::call("make:model Models/{$model}");
        $this->info('Model created successfully.');

        if ($this->option('controllers') || $this->option('all')) {
            Artisan::call("make:controller {$model}/{$model}IndexController -i");
            Artisan::call("make:controller {$model}/{$model}ShowController -i");
            Artisan::call("make:controller {$model}/{$model}StoreController -i");
            Artisan::call("make:controller {$model}/{$model}UpdateController -i");
            Artisan::call("make:controller {$model}/{$model}DeleteController -i");
            $this->info('Controllers created successfully.');
        }

        if ($this->option('resources') || $this->option('all')) {
            Artisan::call("make:resource {$model}/{$model}IndexResource");
            Artisan::call("make:resource {$model}/{$model}ShowResource");
            $this->info('Resources created successfully.');
        }

        if ($this->option('requests') || $this->option('all')) {
            Artisan::call("make:request {$model}/{$model}IndexRequest");
            Artisan::call("make:request {$model}/{$model}ShowRequest");
            Artisan::call("make:request {$model}/{$model}StoreRequest");
            Artisan::call("make:request {$model}/{$model}UpdateRequest");
            Artisan::call("make:request {$model}/{$model}DeleteRequest");
            $this->info('Requests created successfully.');
        }
    }
}
