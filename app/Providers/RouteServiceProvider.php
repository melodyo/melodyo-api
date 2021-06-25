<?php

namespace App\Providers;

use App\Models\Comment;
use App\Models\Tag;
use App\Models\Album;
use App\Models\Music;
use App\Models\Artist;
use App\Models\Category;
use App\Models\User;
use App\Scopes\ActiveScope;
use App\Scopes\Album\StatusScope;
use App\Scopes\Comment\StatusScope as CommentStatusScope;
use App\Scopes\VerifyScope;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * This namespace is applied to your controller routes.
     *
     * In addition, it is set as the URL generator's root namespace.
     *
     * @var string
     */
    protected $namespace = 'App\Http\Controllers';

    /**
     * The path to the "home" route for your application.
     *
     * @var string
     */
    public const HOME = '/';

    /**
     * Define your route model bindings, pattern filters, etc.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();

        Route::bind('any_tag', function($id) {
            return Tag::withoutGlobalScope(ActiveScope::class)->findOrFail($id);
        });
        Route::bind('any_album', function($id) {
            return Album::withoutGlobalScope(StatusScope::class)->findOrFail($id);
        });
        Route::bind('any_music', function($id) {
            return Music::withoutGlobalScope(ActiveScope::class)->findOrFail($id);
        });
        Route::bind('any_user', function($id) {
            return User::withoutGlobalScope(VerifyScope::class)->findOrFail($id);
        });
        Route::bind('any_artist', function($id) {
            return Artist::withoutGlobalScope(ActiveScope::class)->findOrFail($id);
        });
        Route::bind('any_category', function($id) {
            return Category::withoutGlobalScope(ActiveScope::class)->findOrFail($id);
        });
        Route::bind('any_comment', function($id) {
            return Comment::withoutGlobalScope(CommentStatusScope::class)->findOrFail($id);
        });
    }

    /**
     * Define the routes for the application.
     *
     * @return void
     */
    public function map()
    {
        $this->mapApiRoutes();
        $this->mapAdminRoutes();
    }

    /**
     * Define the "api" routes for the application.
     *
     * These routes are typically stateless.
     *
     * @return void
     */
    protected function mapApiRoutes()
    {
        Route::prefix('v1')
            ->middleware('api')
            ->namespace($this->namespace)
            ->group(base_path('routes/api/index.php'));
    }

    /**
     * Define the "admin" routes for the application.
     *
     * These routes are typically stateless.
     *
     * @return void
     */
    protected function mapAdminRoutes()
    {
        Route::prefix('admin')
            ->middleware('api')
            ->namespace($this->namespace . '\\' . 'Admin')
            ->group(base_path('routes/admin/index.php'));
    }
}
