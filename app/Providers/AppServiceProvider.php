<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Tag;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;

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
        Event::listen(Login::class, function (Login $event) {
    Log::info('Login effettuato', [
        'user_id' => $event->user->id,
        'email' => $event->user->email,
        'ip' => request()->ip(),
    ]);
});

Event::listen(Logout::class, function (Logout $event) {
    Log::info('Logout effettuato', [
        'user_id' => $event->user?->id,
        'email' => $event->user?->email,
        'ip' => request()->ip(),
    ]);
});

Event::listen(Registered::class, function (Registered $event) {
    Log::info('Nuova registrazione', [
        'user_id' => $event->user->id,
        'email' => $event->user->email,
        'ip' => request()->ip(),
    ]);
});
        if(Schema::hasTable('categories')){
            $categories = Category::all();
            View::share(['categories' => $categories]);
        }
        if(Schema::hasTable('tags')){
            $tags = Tag::all();
            View::share(['tags' => $tags]);
        }
    }
}
