<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Response;

class BackupController extends Controller
{
    public function backup()
    {
        $database = env('DB_DATABASE');
        $user = env('DB_USERNAME');
        $password = env('DB_PASSWORD');

        $filename = 'backup-' . date('Y-m-d-H-i-s') . '.sql';

        $path = storage_path($filename);

        $command = "mysqldump --user={$user} --password={$password} {$database} > {$path}";

        system($command);

        return response()->download($path)->deleteFileAfterSend(true);
    }
}