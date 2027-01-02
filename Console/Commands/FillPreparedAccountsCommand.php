<?php

namespace Modules\SaasPanel\Console\Commands;

use Illuminate\Console\Command;
use Modules\SaasPanel\Services\PreparedPool;

/**
 * Top up the prepared-accounts pool so customer website creation can hand out
 * a ready site instantly. Safe to run on a schedule — each run builds at most
 * `saaspanel.prepared.fill_batch` sites and stops once every tracked template
 * is at its target.
 *
 * Examples:
 *   php artisan saas:prepared-accounts:fill
 *   php artisan saas:prepared-accounts:fill --template=Office --batch=3
 */
class FillPreparedAccountsCommand extends Command
{
    protected $signature = 'saas:prepared-accounts:fill
        {--template= : Only fill this template\'s pool}
        {--batch= : Max sites to build this run (overrides config)}
        {--force : Build even inside the post-claim cooldown (skips the SSE-safety hold)}';

    protected $description = 'Pre-provision ready "prepared" SaaS sites for instant customer creation';

    public function handle(PreparedPool $pool): int
    {
        if (! $pool->enabled()) {
            $this->warn('Prepared accounts are disabled (SAAS_PREPARED_ENABLED=false).');

            return self::SUCCESS;
        }

        $template = $this->option('template') ?: null;
        $batch = $this->option('batch') !== null ? (int) $this->option('batch') : null;
        $force = (bool) $this->option('force');

        // Respect the post-claim cooldown: a customer who just claimed a site is
        // editing it live, and a replacement build's Apache reload would drop
        // their AI SSE / save. Skip building this run (promoteReady still runs).
        $cooldown = $pool->claimCooldownRemaining();
        if ($cooldown > 0 && ! $force) {
            $this->warn(sprintf(
                'Post-claim cooldown active (%ds left) — holding off creating replacements so a live editing session is not interrupted. Use --force to override.',
                $cooldown
            ));
        }

        $this->info('Filling prepared-accounts pool…');
        $summary = $pool->fill($template, $batch, $force);

        $rows = [];
        foreach ($summary as $tpl => $info) {
            $rows[] = [$tpl, $info['built'], $info['available'], $info['target'], $info['errors']];
        }
        $this->table(['template', 'built', 'available', 'target', 'errors'], $rows);

        return self::SUCCESS;
    }
}
