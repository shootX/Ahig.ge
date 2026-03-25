<?php

namespace App\Console\Commands;

use App\Models\Company;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

#[Signature('invoices:generate-monthly')]
#[Description('Generate monthly PDF invoice stubs and reset company balances')]
class GenerateMonthlyInvoices extends Command
{
    public function handle(): int
    {
        $ym = now()->format('Y-m');

        Company::query()->orderBy('id')->each(function (Company $company) use ($ym) {
            $balance = (float) $company->balance;
            if ($balance <= 0) {
                return;
            }

            DB::transaction(function () use ($company, $ym, $balance) {
                $path = "invoices/{$ym}/company-{$company->id}.pdf";
                $stub = "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF\n"
                    ."Invoice stub — company_id={$company->id}, name={$company->name}, amount={$balance}\n";
                Storage::disk('local')->put($path, $stub);
                $company->update(['balance' => '0.00']);
            });
        });

        $this->info('Monthly invoices generated.');

        return self::SUCCESS;
    }
}
