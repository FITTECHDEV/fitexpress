<?php

namespace App\Console;

use Illuminate\Console\Application;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\App;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        // Commands\SCMPushXML::class,
        // Commands\UpdateUPSDeliveryStatus::class,
        Commands\UpdateAramexDeliveryStatus::class,
        Commands\TrackShipments::class,
        Commands\SkyNetShipment::class,
        Commands\AramexTracking::class,
        // Commands\SCMIntegration::class,
    ];

    /**
     * Define the application's command schedule.
     *
     * @param \Illuminate\Console\Scheduling\Schedule $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->command('tcra:push-pending')
            ->everyFiveMinutes()
            ->withoutOverlapping();

        $schedule->command('tcra:submit-snapshot')
        ->dailyAt('17:00')
        ->timezone('Africa/Nairobi')
        ->withoutOverlapping();

            // $schedule->command('scheduler:test')->everyMinute();
        // $schedule->command('inspire')->hourly();
        //  $schedule->command('File:Upload')->everyMinute();
       if (App::environment() == "PRODUCTION") {
    // $schedule->command('Shipment:UpdateAramexDeliveryStatus')->dailyAt('18:00')->withoutOverlapping();
    // $schedule->command('track:skynet-shipments')->everyMinute()->appendOutputTo(storage_path('logs/scheduler.log'))->withoutOverlapping();
    // $schedule->command('track:fedex-shipments')->everyMinute()->appendOutputTo(storage_path('logs/scheduler.log'))->withoutOverlapping();
    // $schedule->command('track:aramex-shipments')->everyMinute()->appendOutputTo(storage_path('logs/scheduler.log'))->withoutOverlapping();
    // $schedule->command('track:emirates-shipments')->everyMinute()->appendOutputTo(storage_path('logs/scheduler.log'))->withoutOverlapping();
    // $schedule->command('test:scheduler')->everyMinute()->appendOutputTo(storage_path('logs/scheduler.log'))->withoutOverlapping();
    }
    else{
            // $schedule->command('SCM:PushXML')->everyFiveMinutes()->withoutOverlapping();
            // $schedule->command('Shipment:StatusUpdate')->dailyAt('18:00')->withoutOverlapping();
        //    $schedule->command('SCM:Integration')->cron('*/49 * * * *')->withoutOverlapping();
            // $schedule->command('track:skynet-shipments')->everyMinute()->appendOutputTo(storage_path('logs/scheduler.log'))->withoutOverlapping();
            // $schedule->command('track:fedex-shipments')->everyMinute()->appendOutputTo(storage_path('logs/scheduler.log'))->withoutOverlapping();
            // $schedule->command('track:aramex-shipments')->everyMinute()->appendOutputTo(storage_path('logs/scheduler.log'))->withoutOverlapping();
            // $schedule->command('track:emirates-shipments')->everyMinute()->appendOutputTo(storage_path('logs/scheduler.log'))->withoutOverlapping();
        }

    }





    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
