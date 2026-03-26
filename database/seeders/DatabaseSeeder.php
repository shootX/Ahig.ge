<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\DeletionRequest;
use App\Models\Driver;
use App\Models\Incident;
use App\Models\ServiceLog;
use App\Models\User;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    private const TARGET_INCIDENTS = 500;

    private const GEORGIAN_FIRST = [
        'გიორგი', 'ნინო', 'ლუკა', 'მარიამ', 'დავით', 'ანა', 'საბა', 'ქეთი', 'ლევან', 'თამარ',
        'ნიკოლოზ', 'სოფიო', 'გაბრიელ', 'ელენე', 'ირაკლი', 'ნათია', 'შოთა', 'მაკა', 'ზურაბ', 'ინგა',
    ];

    private const GEORGIAN_LAST = [
        'ბერიძე', 'კვარაცხელია', 'ჯაფარიძე', 'მაისურაძე', 'გელაშვილი', 'ცერცვაძე', 'ქავთარაძე', 'დვალი', 'გოგოლაძე', 'შუბითიძე',
        'მელაძე', 'ჩხაიძე', 'კობახიძე', 'სურმანიძე', 'ფუტკარაძე', 'გოგიჩაიშვილი', 'ლომიძე', 'ჭელიძე', 'სამხარაძე', 'კაპანაძე',
    ];

    private const COMPANY_NAMES = [
        'TBC Insurance',
        'Aldagi',
        'GPI Holding',
        'Ardi Insurance',
        'IRAO',
        'IMEX Insurance',
        'Gizo',
        'Euroins Georgia',
        'Alpha Insurance',
        'Silk Road Insurance',
    ];

    private const SERVICE_NAMES = [
        'Oil change',
        'Brake pads',
        'Tire rotation',
        'Timing belt',
        'AC service',
        'Battery replacement',
        'Transmission fluid',
        'Coolant flush',
    ];

    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        $this->truncateHubTables();
        Schema::enableForeignKeyConstraints();

        $faker = fake();

        $companies = collect();
        foreach (self::COMPANY_NAMES as $idx => $name) {
            $companies->push(Company::query()->create([
                'name' => $name,
                'legal_name' => $name.' LLC',
                'identification_code' => (string) (400_000_000 + $idx),
                'brand_name' => $name,
                'legal_address' => 'Tbilisi, Georgia',
                'phone' => '+9955'.$faker->numerify('#######'),
                'api_token' => Str::lower(Str::random(48)).'-'.$idx,
                'api_endpoint' => 'https://peer-hub.example.test/'.Str::slug($name).'/ingest',
                'status' => true,
                'balance' => '0.00',
            ]));
        }

        $platformCompanyId = $companies->first()->id;

        User::query()->create([
            'name' => 'Super Admin',
            'email' => 'admin@autohub.ge',
            'password' => Hash::make('password'),
            'company_id' => $platformCompanyId,
            'role' => 'super_admin',
        ]);

        User::query()->create([
            'name' => 'Moderator',
            'email' => 'mod@autohub.ge',
            'password' => Hash::make('password'),
            'company_id' => $platformCompanyId,
            'role' => 'moderator',
        ]);

        foreach ($companies as $company) {
            User::query()->create([
                'name' => $company->name.' Admin',
                'email' => 'admin@'.Str::slug($company->name).'.hub.test',
                'password' => Hash::make('password'),
                'company_id' => $company->id,
                'role' => 'company_admin',
            ]);
        }

        $drivers = collect();
        for ($i = 0; $i < 200; $i++) {
            $first = $faker->randomElement(self::GEORGIAN_FIRST);
            $last = $faker->randomElement(self::GEORGIAN_LAST);
            $drivers->push(Driver::query()->create([
                'personal_id' => 'GE'.$faker->unique()->numerify('###########'),
                'full_name' => $first.' '.$last,
                'risk_score' => $faker->numberBetween(40, 100),
            ]));
        }

        $vehicles = collect();
        for ($i = 0; $i < 500; $i++) {
            $year = $faker->numberBetween(2010, 2024);
            $manufactureDate = Carbon::create($year, $faker->numberBetween(1, 12), $faker->numberBetween(1, 28));
            $firstReg = (clone $manufactureDate)->addYears($faker->numberBetween(1, 3))->addMonths($faker->numberBetween(0, 6));

            $vehicles->push(Vehicle::query()->create([
                'vin' => $this->uniqueVin($i),
                'plate_number' => strtoupper($faker->unique()->bothify('??-###-??')),
                'first_registration_date' => $firstReg->toDateString(),
                'manufacture_year' => $year,
            ]));
        }

        $incidentRows = [];

        // Scenario A: Odometer fraud (10 vehicles × 2 incidents)
        foreach ($vehicles->take(10) as $idx => $vehicle) {
            $company = $companies->random();
            $driver = $drivers->random();
            $incidentRows[] = [
                'vehicle_id' => $vehicle->id,
                'company_id' => $company->id,
                'driver_id' => $driver->id,
                'incident_date' => '2022-08-15',
                'odometer' => 150_000,
                'severity' => 'mid',
                'payout_type' => 'repair',
                'description' => 'Scenario A — baseline mileage (fraud setup)',
                'photos' => null,
            ];
            $incidentRows[] = [
                'vehicle_id' => $vehicle->id,
                'company_id' => $companies->where('id', '!=', $company->id)->random()->id,
                'driver_id' => $driver->id,
                'incident_date' => '2023-09-10',
                'odometer' => 120_000,
                'severity' => 'mid',
                'payout_type' => 'cash',
                'description' => 'Scenario A — lower odometer (fraud alert)',
                'photos' => null,
            ];
        }

        // Scenario B: Total loss (5 vehicles)
        foreach ($vehicles->slice(10, 5) as $vehicle) {
            $incidentRows[] = [
                'vehicle_id' => $vehicle->id,
                'company_id' => $companies->random()->id,
                'driver_id' => $drivers->random()->id,
                'incident_date' => $faker->dateTimeBetween('-2 years', '-6 months')->format('Y-m-d'),
                'odometer' => $faker->numberBetween(80_000, 200_000),
                'severity' => 'total',
                'payout_type' => $faker->randomElement(['cash', 'repair']),
                'description' => 'Scenario B — total loss',
                'photos' => json_encode(['https://picsum.photos/seed/tl'.$vehicle->id.'/800/600']),
            ];
        }

        // Scenario C: Multi-company history (20 vehicles, 2 companies each)
        foreach ($vehicles->slice(15, 20) as $vehicle) {
            [$cA, $cB] = $companies->random(2)->values()->all();
            $incidentRows[] = [
                'vehicle_id' => $vehicle->id,
                'company_id' => $cA->id,
                'driver_id' => $drivers->random()->id,
                'incident_date' => '2021-04-12',
                'odometer' => 90_000,
                'severity' => 'low',
                'payout_type' => 'repair',
                'description' => 'Scenario C — first insurer (Company A)',
                'photos' => null,
            ];
            $incidentRows[] = [
                'vehicle_id' => $vehicle->id,
                'company_id' => $cB->id,
                'driver_id' => $drivers->random()->id,
                'incident_date' => '2023-11-20',
                'odometer' => 105_000,
                'severity' => 'high',
                'payout_type' => 'cash',
                'description' => 'Scenario C — second insurer (Company B)',
                'photos' => null,
            ];
        }

        // Scenario D: High-risk drivers (5 drivers, 6+ incidents each on different vehicles)
        $riskDrivers = $drivers->random(5)->values();
        $vehicleCursor = 35;
        foreach ($riskDrivers as $rd) {
            for ($k = 0; $k < 6; $k++) {
                $vehicle = $vehicles[$vehicleCursor % 500];
                $vehicleCursor++;
                $incidentRows[] = [
                    'vehicle_id' => $vehicle->id,
                    'company_id' => $companies->random()->id,
                    'driver_id' => $rd->id,
                    'incident_date' => $faker->dateTimeBetween('-4 years', '-1 month')->format('Y-m-d'),
                    'odometer' => $faker->numberBetween(20_000, 180_000),
                    'severity' => $faker->randomElement(['low', 'mid', 'high']),
                    'payout_type' => $faker->randomElement(['cash', 'repair']),
                    'description' => 'Scenario D — high-risk driver repeat',
                    'photos' => null,
                ];
            }
        }

        $scenarioCount = count($incidentRows);
        $remaining = max(0, self::TARGET_INCIDENTS - $scenarioCount);

        for ($r = 0; $r < $remaining; $r++) {
            $vehicle = $vehicles->random();
            $incidentRows[] = [
                'vehicle_id' => $vehicle->id,
                'company_id' => $companies->random()->id,
                'driver_id' => $faker->boolean(85) ? $drivers->random()->id : null,
                'incident_date' => $faker->dateTimeBetween('-6 years', 'now')->format('Y-m-d'),
                'odometer' => $faker->boolean(90) ? $faker->numberBetween(5_000, 250_000) : null,
                'severity' => $faker->randomElement(['low', 'mid', 'high', 'total']),
                'payout_type' => $faker->randomElement(['cash', 'repair']),
                'description' => $faker->optional(0.6)->sentence(),
                'photos' => $faker->boolean(15) ? json_encode(['https://picsum.photos/seed/'.$r.'/640/480']) : null,
            ];
        }

        foreach ($incidentRows as $row) {
            Incident::query()->create([
                'vehicle_id' => $row['vehicle_id'],
                'company_id' => $row['company_id'],
                'driver_id' => $row['driver_id'],
                'incident_date' => $row['incident_date'],
                'odometer' => $row['odometer'],
                'severity' => $row['severity'],
                'payout_type' => $row['payout_type'],
                'description' => $row['description'],
                'photos' => is_string($row['photos']) ? json_decode($row['photos'], true) : $row['photos'],
            ]);
        }

        // Service logs: 3–5 per vehicle, increasing odometer
        foreach ($vehicles as $vehicle) {
            $n = $faker->numberBetween(3, 5);
            $baseYear = max((int) $vehicle->manufacture_year, 2010);
            $odometer = $faker->numberBetween(8_000, 25_000);

            for ($s = 0; $s < $n; $s++) {
                $serviceDate = Carbon::create(
                    $baseYear + $s,
                    $faker->numberBetween(1, 12),
                    $faker->numberBetween(1, 28)
                );
                $odometer += $faker->numberBetween(8_000, 22_000);

                ServiceLog::query()->create([
                    'vehicle_id' => $vehicle->id,
                    'service_name' => $faker->randomElement(self::SERVICE_NAMES),
                    'service_date' => $serviceDate->toDateString(),
                    'description' => $faker->optional(0.5)->sentence(),
                    'odometer' => $odometer,
                ]);
            }
        }

        // Deletion requests: 5 pending, different companies
        $incidentsForDeletion = Incident::query()
            ->inRandomOrder()
            ->limit(30)
            ->get()
            ->unique('company_id')
            ->take(5);

        $reasons = [
            'Wrong VIN entered',
            'Customer dispute',
            'Duplicate filing',
            'Incorrect severity recorded',
            'Data subject GDPR request',
        ];

        $i = 0;
        foreach ($incidentsForDeletion as $incident) {
            DeletionRequest::query()->create([
                'company_id' => $incident->company_id,
                'incident_id' => $incident->id,
                'reason' => $reasons[$i % count($reasons)],
                'comment' => 'Seeded pending request for QA.',
                'status' => 'pending',
            ]);
            $i++;
        }

        $this->command->info('Seeded: users (incl. admin@autohub.ge, mod@autohub.ge), 10 companies, 10 company admins, 200 drivers, 500 vehicles, '.count($incidentRows).' incidents, service logs, 5 deletion requests.');
    }

    private function truncateHubTables(): void
    {
        DB::table('sessions')->delete();
        DB::table('deletion_requests')->delete();
        DB::table('incidents')->delete();
        DB::table('service_logs')->delete();
        DB::table('personal_access_tokens')->delete();
        DB::table('vehicles')->delete();
        DB::table('drivers')->delete();
        DB::table('users')->delete();
        DB::table('companies')->delete();
    }

    private function uniqueVin(int $index): string
    {
        $suffix = str_pad((string) ($index % 100_000), 5, '0', STR_PAD_LEFT);

        return '1HGBH41JXMN'.$suffix;
    }
}
