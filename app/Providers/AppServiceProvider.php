<?php

namespace App\Providers;

use App\Models\Post;
use App\Policies\PostPolicy;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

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
        Gate::policy(Post::class, PostPolicy::class);

        VerifyEmail::toMailUsing(function ($notifiable, $url) {
        return (new MailMessage)
            ->subject('Please Verify Your Email for using our cool blog!!!')
            ->line('Welcome! Click below to verify your email address. and use our cool blog!!')
            ->action('Verify Email', $url)
            ->line('If you did not register, ignore this email.')
            ->line('Regards,')
            ->line('Regards,')
            ->line('The Cool Blog Team.');
        });

        Model::automaticallyEagerLoadRelationships();
    }
}
