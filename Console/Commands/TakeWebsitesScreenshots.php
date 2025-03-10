<?php

namespace MicroweberPackages\Modules\Panel\Console\Commands;

use Illuminate\Console\Command;
use MicroweberPackages\Modules\Panel\Models\Website;

class   TakeWebsitesScreenshots extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'panel:take-websites-screenshots';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Takes screenshots of all websites in the panel';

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
     * @return int
     */
    public function handle()
    {
        $findWebsites = Website::get();
        if ($findWebsites) {
            $this->output->progressStart(count($findWebsites));

            foreach ($findWebsites as $findWebsiteItem) {
                if (!$findWebsiteItem) {
                    continue;
                }

                $selectedId = $findWebsiteItem->id;
                $this->takeScreenshotOfWebsiteId($selectedId);



            }
            $this->output->progressFinish();


        }
        return 0;
    }

    public function takeScreenshotOfWebsiteId($selectedId)
    {
        $userfolder = userfiles_path() . 'website-screenshots' . DS;
        if (!is_dir($userfolder)) {
            mkdir_recursive($userfolder);
        }


        $findWebsite = Website::where('id', $selectedId)->with('server')->first();
        if ($findWebsite) {
            $url = $findWebsite->domain;
            $fileOutput = $userfolder . $selectedId . '.png';

            // check if file is older than 24 hours
            if(is_file($fileOutput)) {
                $filemtime = filemtime($fileOutput);
                if($filemtime > (time() - (24 * 60 * 60))) {
                    $this->info(' Skipping screenshot of ' . $findWebsite->domain );
               return;
                }
            }

            $this->info(' Taking screenshot of ' . $findWebsite->domain);


            $cmd = "google-chrome --no-sandbox --headless --hide-scrollbars --disable-gpu \
                --screenshot='{$fileOutput}' --force-device-scale-factor=1 \
                --window-size=1280,800 https://" . $url;

            exec($cmd);

            sleep(4);


            if (is_file($fileOutput)) {

                $this->info(' Optimizing screenshot ' . file_size_nice(filesize($fileOutput)));

                $cmdOptimize = "pngquant --verbose --quality=30-50 {$fileOutput} --force --output {$fileOutput}";
                exec($cmdOptimize);

                $cmdOptimize = "convert -resize 50% {$fileOutput} {$fileOutput}";
                exec($cmdOptimize);

            }



            sleep(1);


        }





    }
}
