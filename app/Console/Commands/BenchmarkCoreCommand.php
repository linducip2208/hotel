<?php

namespace App\Console\Commands;

use App\Models\FolioCharge;
use App\Models\Inventory;
use App\Models\Property;
use Illuminate\Console\Command;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BenchmarkCoreCommand extends Command
{
    protected $signature = 'benchmark:core
        {--iterations=20 : Jumlah iterasi terukur per skenario}
        {--warmup=3 : Jumlah iterasi pemanasan (tidak dihitung)}
        {--budget=2000 : Batas p95 dalam milidetik agar skenario dianggap PASS}
        {--json : Output hasil sebagai JSON}';

    protected $description = 'Benchmark p50/p95/p99 untuk halaman publik inti dan agregasi dashboard 7 hari';

    public function handle(): int
    {
        $iterations = max(1, (int) $this->option('iterations'));
        $warmup = max(0, (int) $this->option('warmup'));
        $budget = max(1.0, (float) $this->option('budget'));

        $kernel = app(Kernel::class);
        $scenarios = [
            'GET /' => fn () => $this->dispatchHttp($kernel, '/'),
            'GET /rooms' => fn () => $this->dispatchHttp($kernel, '/rooms'),
        ];

        if (Property::query()->exists()) {
            $propertyId = (int) Property::query()->orderBy('id')->value('id');
            $totalRooms = max(1, (int) (Property::query()->whereKey($propertyId)->value('total_rooms') ?? 1));
            $scenarios['dashboard 7-day aggregate'] = function () use ($propertyId) {
                for ($d = 6; $d >= 0; $d--) {
                    $date = now()->subDays($d)->toDateString();
                    Inventory::where('property_id', $propertyId)->whereDate('date', $date)->sum('sold');
                    FolioCharge::where('property_id', $propertyId)
                        ->whereDate('charge_date', $date)
                        ->where('is_void', false)
                        ->sum('amount');
                }
                DB::select('select 1');

                return true;
            };
        }

        $results = [];
        $allPass = true;

        foreach ($scenarios as $name => $scenario) {
            for ($i = 0; $i < $warmup; $i++) {
                $scenario();
            }

            $times = [];
            $ok = true;
            for ($i = 0; $i < $iterations; $i++) {
                $start = hrtime(true);
                $result = $scenario();
                $times[] = (hrtime(true) - $start) / 1_000_000;
                $ok = $ok && $result;
            }

            sort($times);
            $p50 = $this->percentile($times, 50);
            $p95 = $this->percentile($times, 95);
            $p99 = $this->percentile($times, 99);
            $pass = $ok && $p95 <= $budget;
            $allPass = $allPass && $pass;

            $results[] = [
                'scenario' => $name,
                'ok' => $ok,
                'iterations' => $iterations,
                'p50_ms' => round($p50, 2),
                'p95_ms' => round($p95, 2),
                'p99_ms' => round($p99, 2),
                'min_ms' => round(min($times), 2),
                'max_ms' => round(max($times), 2),
                'budget_p95_ms' => $budget,
                'pass' => $pass,
            ];
        }

        if ($this->option('json')) {
            $this->line(json_encode([
                'driver' => DB::connection()->getDriverName(),
                'environment' => app()->environment(),
                'results' => $results,
                'all_pass' => $allPass,
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

            return $allPass ? self::SUCCESS : self::FAILURE;
        }

        $this->info('Benchmark core — driver: '.DB::connection()->getDriverName()
            .' | env: '.app()->environment().' | iterasi: '.$iterations.' | budget p95: '.$budget.' ms');
        $this->table(
            ['Skenario', 'OK', 'p50 (ms)', 'p95 (ms)', 'p99 (ms)', 'min (ms)', 'max (ms)', 'Status'],
            array_map(fn ($r) => [
                $r['scenario'],
                $r['ok'] ? 'yes' : 'no',
                $r['p50_ms'],
                $r['p95_ms'],
                $r['p99_ms'],
                $r['min_ms'],
                $r['max_ms'],
                $r['pass'] ? 'PASS' : 'FAIL',
            ], $results)
        );

        return $allPass ? self::SUCCESS : self::FAILURE;
    }

    private function dispatchHttp(Kernel $kernel, string $path): bool
    {
        $request = Request::create('http://localhost'.$path, 'GET');
        $response = $kernel->handle($request);
        $status = $response->getStatusCode();
        $kernel->terminate($request, $response);

        return $status === 200;
    }

    /**
     * @param  array<int, float>  $sorted
     */
    private function percentile(array $sorted, float $percentile): float
    {
        $count = count($sorted);
        if ($count === 0) {
            return 0.0;
        }

        $index = (int) ceil(($percentile / 100) * $count) - 1;

        return (float) $sorted[max(0, min($count - 1, $index))];
    }
}
