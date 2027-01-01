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
     * @return array{
     *   status:string, percent:int, step:int, phaseLabel:string, slow:bool,
     *   ready:bool, error:bool,
     *   stages:array<int,array{label:string,state:string}>
     * }
     */
    public static function compute(string $status, int $elapsed): array
    {
        $elapsed = max(0, $elapsed);

        $labels = [
            __('Reserving your web address'),
            __('Setting up secure hosting'),
            __('Installing Microweber'),
            __('Adding your template and pages'),
        ];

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
                // an already-live (instantly-claimed) site. Creep 86 -> 97 so the
                // bar keeps moving but never claims "done" before it is active.
                $percent = (int) min(97, 86 + $elapsed);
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
