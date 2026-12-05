<?php

namespace App\Repositories\Contracts;

use App\Models\AiUsageLog;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Collection;

/**
 * Truy vấn dữ liệu AiUsageLog.
 */
interface AiUsageLogRepositoryInterface extends BaseRepositoryInterface
{
    /* ---------------- Admin ---------------- */

    /**
     * Thống kê theo tính năng từ $since: calls, tokens, failures (key theo feature).
     *
     * @return Collection<string, AiUsageLog>
     */
    public function usageByFeatureSince(CarbonInterface $since): Collection;
}
