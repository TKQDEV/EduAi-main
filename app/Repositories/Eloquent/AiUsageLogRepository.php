<?php

namespace App\Repositories\Eloquent;

use App\Models\AiUsageLog;
use App\Repositories\Contracts\AiUsageLogRepositoryInterface;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Collection;

class AiUsageLogRepository extends BaseRepository implements AiUsageLogRepositoryInterface
{
    protected function model(): string
    {
        return AiUsageLog::class;
    }

    /* ---------------- Admin ---------------- */

    public function usageByFeatureSince(CarbonInterface $since): Collection
    {
        return AiUsageLog::where('created_at', '>=', $since)
            ->selectRaw('feature, COUNT(*) as calls, SUM(tokens) as tokens, SUM(CASE WHEN success = 0 THEN 1 ELSE 0 END) as failures')
            ->groupBy('feature')
            ->get()
            ->keyBy('feature');
    }
}
