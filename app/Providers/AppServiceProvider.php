<?php

namespace App\Providers;

use App\Models\Comment;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use App\Models\Post;
use App\Models\User;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
        // Model::preventLazyLoading();

        // Define the gates for showing posts to edit based on user authorization
        Gate::define('show-post', function(User $user, Post $post){
            return($post->user->is($user));
        });
        
        Gate::define('update-post', function(User $user, Post $post){
            return($post->user->is($user));
        });

        if (\DB::getDriverName() === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = ON;');
         } // Enable foreign key constraints
    }
}
