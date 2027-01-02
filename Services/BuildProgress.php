<?php

namespace Modules\SaasPanel\Services;

use Modules\SaasPanel\Models\Website;

/**
 * Single source of truth for the "creating your website" progress presentation.
 *
 * Maps the REAL website status (pending / building / templating / active /
 * error) — plus elapsed time within a phase — to a percentage, a human phase
 * label and a four-step checklist. Shared by the SSE stream
 * (BuildStreamController) and the initial server render (BuildingSite) so the
 * first paint and the live stream never disagree.
 *
 * Unlike the old purely time-based ramp, `templating` is treated as the real,
 * late "adding your template and pages" phase — which is exactly the phase a
 * prepared-pool claim is actually in after the instant claim — so the steps
 * reflect what the backend is genuinely doing rather than a fiction on a timer.
 */
class BuildProgress
{
    /** After this many seconds we say so honestly instead of pretending it's nearly done. */
    public const SLOW_AFTER_SECONDS = 150;

    /**
     * Is this a prepared-pool CLAIM (hosting + install already done before the
     * user arrived)? A claimed pool site keeps its original pool-build
     * created_at, so a stale created_at (> 5 min) marks it as a claim whose real
     * work now is only the template import. Used to hide the already-done infra
     * steps on the progress screen.
     */
    public static function isPreparedClaim($site): bool
    {
        if (! $site || ! isset($site->created_at) || ! $site->created_at) {
            return false;
        }

        return (time() - (int) $site->created_at->getTimestamp()) > 300;
    }

    /**
     * @return array{
     *   status:string, percent:int, step:int, phaseLabel:string, slow:bool,
     *   ready:bool, error:bool,
     *   stages:array<int,array{label:string,state:string}>
     * }
     */
    public static function compute(string $status, int $elapsed, bool $prepared = false): array
    {
        $elapsed = max(0, $elapsed);

        $labels = [
            __('Reserving your web address'),
            __('Setting up secure hosting'),
            __('Installing Microweber'),
            __('Adding your template and pages'),
        ];

        // Prepared-pool claim: the web address, secure hosting and Microweber
        // install are ALREADY done before the user lands here — only the chosen
        // template's content is importing. Showing those three infra steps as
        // pre-checked pins the bar near 75% and reads as "stuck". Instead present
        // ONLY the real remaining phase (two honest template sub-steps) and let
        // the bar climb that phase from a low base. task-2027-01-02 (user: "don't
        // show the ready steps for the prepared — it pushes the bar to 75%").
        if ($prepared && $status !== Website::STATUS_ERROR) {
            $pLabels = [__('Applying your template'), __('Adding your pages & content')];

            if ($status === Website::STATUS_ACTIVE) {
                return [
                    'status' => $status, 'percent' => 100, 'step' => 2,
                    'phaseLabel' => __('Ready!'), 'slow' => false,
                    'ready' => true, 'error' => false,
                    'stages' => [
                        ['label' => $pLabels[0], 'state' => 'done'],
                        ['label' => $pLabels[1], 'state' => 'done'],
                    ],
                ];
            }

            // pending / building / templating all map to the single template
            // phase here — climb 10 -> 97 so the bar keeps moving the whole time.
            $percent = (int) min(97, 10 + round(87 * (1 - exp(-$elapsed / 22))));
            $pStep = $elapsed < 12 ? 0 : 1;

            return [
                'status' => $status, 'percent' => $percent, 'step' => $pStep,
                'phaseLabel' => $pLabels[$pStep], 'slow' => $elapsed >= self::SLOW_AFTER_SECONDS,
                'ready' => false, 'error' => false,
                'stages' => [
                    ['label' => $pLabels[0], 'state' => $pStep > 0 ? 'done' : 'current'],
                    ['label' => $pLabels[1], 'state' => $pStep > 0 ? 'current' : 'todo'],
                ],
            ];
        }

        $slow = false;

        switch ($status) {
            case Website::STATUS_ACTIVE:
                $percent = 100;
                $step = 4;
                $phaseLabel = __('Ready!');
                break;

            case Website::STATUS_ERROR:
                $percent = 0;
                $step = 0;
                $phaseLabel = __('Something went wrong');
                break;

            case Website::STATUS_TEMPLATING:
                // Real late phase: the chosen template's content is importing onto
                // an already-live (instantly-claimed) site. The import realistically
                // runs ~30-90s, so DON'T race to 97% in ~10s and then pin there (it
                // reads as "stuck at 97"). Ease 75 -> 97 on an exponential curve that
                // spans the whole import, so the bar keeps visibly creeping the
                // entire time and only approaches 97 as the phase actually ends.
                // task-2027-01-02 (user: "it jumps at 97 and waits too much").
                $percent = (int) min(97, 75 + round(22 * (1 - exp(-$elapsed / 25))));
                $step = 3;
                $phaseLabel = $labels[3];
                $slow = $elapsed >= self::SLOW_AFTER_SECONDS;
                break;

            case Website::STATUS_PENDING:
                $percent = 8;
                $step = 0;
                $phaseLabel = $labels[0];
                break;

            case Website::STATUS_BUILDING:
            default:
                // Ease towards (never reaching) 94% on elapsed time — a typical
                // live build is ~60-90s — so the bar keeps moving, survives a
                // reconnect, and never claims "done" before the site is active.
                $percent = (int) min(94, 12 + round(82 * (1 - exp(-$elapsed / 45))));
                $step = $elapsed < 15 ? 1 : ($elapsed < 50 ? 2 : 3);
                $phaseLabel = $labels[$step];
                $slow = $elapsed >= self::SLOW_AFTER_SECONDS;
                break;
        }

        $stages = [];
        foreach ($labels as $i => $label) {
            $stages[] = [
                'label' => $label,
                'state' => $i < $step ? 'done' : ($i === $step ? 'current' : 'todo'),
            ];
        }

        return [
            'status' => $status,
            'percent' => $percent,
            'step' => $step,
            'phaseLabel' => $phaseLabel,
            'slow' => $slow,
            'ready' => $status === Website::STATUS_ACTIVE,
            'error' => $status === Website::STATUS_ERROR,
            'stages' => $stages,
        ];
    }
}
