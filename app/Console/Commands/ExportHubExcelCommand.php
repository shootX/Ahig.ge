<?php

namespace App\Console\Commands;

use App\Exports\HubMasterExport;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class ExportHubExcelCommand extends Command
{
    protected $signature = 'hub:export-excel {--disk=public : Filesystem disk (public = storage/app/public)} {--path= : Relative path on that disk}';

    protected $description = 'Export hub tables (companies, users, drivers, vehicles, incidents, …) to an Excel workbook';

    public function handle(): int
    {
        $disk = $this->option('disk') ?: 'public';
        $filename = $this->option('path') ?: 'exports/autohub-master-'.now()->format('Y-m-d_His').'.xlsx';

        Excel::store(new HubMasterExport, $filename, $disk);

        $full = Storage::disk($disk)->path($filename);
        $this->info('Excel file written: '.$full);

        return self::SUCCESS;
    }
}
