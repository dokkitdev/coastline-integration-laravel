<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class DeleteAllFiles extends Command
{
    protected $signature = 'files:delete-all';

    protected $description = 'Delete all files';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $files = Storage::allFiles();

        foreach ($files as $file) {
            Storage::delete($file);
        }

        $this->info('Deleted');
    }
}
