<?php

namespace MicroweberPackages\Modules\Panel\Http\Livewire\Admin;

use Livewire\Component;

class Install extends Component
{
    public $listeners = [
      'startInstalling'=>'startInstalling'
    ];

    public $log = '';
    public $showInstaller = false;

    private $logger;

    public function render()
    {
        return view('panel::admin.livewire.install');
    }

    public function install()
    {
        $this->showInstaller = true;
    }

    public function startInstalling()
    {
        $outputLog = [];
        try {
if(!defined('STDIN')) {
    define('STDIN', fopen("php://stdin", "r"));
}


            \Artisan::call('migrate');
        } catch (\Exception $e) {
            return $this->response($e->getMessage(), 'error');
        }

//
//
//
//        // set logger
//        $this->logger = new PanelInstallLogger();
//
//        $moduleMigrationPath = dirname(dirname(dirname(__DIR__))) . '/migrations';
//
//        app()->panel_migrator->run($moduleMigrationPath);
//        $logs = app()->panel_migrator->getLogs();
//
//        if (empty($logs)) {
//            $this->log = 'Noting to migrate!';
//            return $this->redirect(route('admin.panel.index'));
//        }
//
//        $fi = new \FilesystemIterator($moduleMigrationPath, \FilesystemIterator::SKIP_DOTS);
//
//        $successCount = 0;
//        $migrationsCount = iterator_count($fi);
//        if (!empty($logs)) {
//            foreach ($logs as $log) {
//                if ($log['success']) {
//                    $successCount++;
//                }
//            }
//        }

       // if ($successCount == $migrationsCount) {
            $this->log = 'Done!';
            return $this->redirect(route('admin.panel.index'));
      //  }

      //  $this->log = 'Error when installing the module!';
     //   $this->log = $outputLog
    }
}

class PanelInstallLogger {

    public $log = '';

    public function log($text) {
        $this->log = $text;
    }

}
