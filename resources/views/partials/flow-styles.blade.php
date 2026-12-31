{{--
    Shared design tokens + primitives for the customer "create a website" funnel
    (/create gallery, /start-website, /building, /projects). Included by the
    gallery page and by layouts/app so every step shares one button, stepper
    and focus treatment.

    Colour roles: brand blue (--mwc-primary) is the ONE primary action colour —
    create / submit / continue. Green (--mwc-success) is reserved for states
    that are already successful (site ready, address available). Purple / pink
    stay as the decorative brand accent (eyebrows, avatar, medallions).
--}}
<style>
    :root {
        --mwc-primary: #0d6efd;
        --mwc-primary-hover: #0b5ed7;
        --mwc-primary-soft: #e7f1ff;
        --mwc-success: #12805a;
        --mwc-success-hover: #0e6a4a;
        --mwc-success-soft: #e7f8ef;
        --mwc-danger: #c01a3b;
        --mwc-danger-soft: #ffecef;
        --mwc-warn: #b5661a;
        --mwc-warn-soft: #fff3e0;
    }

    /* ---- Buttons ---- */
    .mwc-cta {
        display: inline-flex; align-items: center; justify-content: center; gap: 8px;
        min-height: 48px; padding: 0 22px; border: 1px solid transparent; border-radius: 12px;
        font-family: inherit; font-weight: 700; font-size: 15px; line-height: 1.2; cursor: pointer;
        text-decoration: none; white-space: nowrap;
        transition: background .15s ease, border-color .15s ease, color .15s ease, box-shadow .15s ease, transform .08s ease;
    }
    .mwc-cta:active { transform: scale(.985); }
    .mwc-cta svg { flex: none; }
    .mwc-cta:focus-visible, .mwc-chip:focus-visible, .mwc-act:focus-visible {
        outline: 3px solid rgba(13,110,253,.35); outline-offset: 2px;
    }
    .mwc-cta-primary { background: var(--mwc-primary); color: #fff; box-shadow: 0 6px 16px -8px rgba(13,110,253,.7); }
    .mwc-cta-primary:hover { background: var(--mwc-primary-hover); color: #fff; }
    .mwc-cta-success { background: var(--mwc-success); color: #fff; box-shadow: 0 6px 16px -8px rgba(18,128,90,.7); }
    .mwc-cta-success:hover { background: var(--mwc-success-hover); color: #fff; }
    .mwc-cta-ghost { background: #fff; color: var(--mwc-ink); border-color: var(--mwc-field-line, #ddd4e6); }
    .mwc-cta-ghost:hover { border-color: var(--mwc-primary); color: var(--mwc-primary); }
    .mwc-cta-lg { min-height: 54px; padding: 0 28px; font-size: 16px; border-radius: 14px; }
    .mwc-cta-block { width: 100%; }
    .mwc-cta[disabled], .mwc-cta[aria-disabled="true"] { opacity: .7; cursor: progress; }

    /* ---- 3-step progress (Choose template → Name your site → Start editing) ---- */
    .mwc-steps {
        display: flex; align-items: center; justify-content: center; gap: 10px;
        list-style: none; margin: 0 auto; padding: 0; max-width: 620px;
    }
    .mwc-step { display: flex; align-items: center; gap: 9px; font-size: 13.5px; font-weight: 600; color: var(--mwc-muted); white-space: nowrap; }
    .mwc-step-num {
        width: 28px; height: 28px; flex: none; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center;
        font-size: 13px; font-weight: 800; background: #fff; border: 1.5px solid var(--mwc-field-line, #ddd4e6); color: var(--mwc-muted);
    }
    .mwc-step.is-current { color: var(--mwc-ink); }
    .mwc-step.is-current .mwc-step-num { background: var(--mwc-primary); border-color: var(--mwc-primary); color: #fff; }
    .mwc-step.is-done { color: var(--mwc-ink); }
    .mwc-step.is-done .mwc-step-num { background: var(--mwc-success-soft); border-color: transparent; color: var(--mwc-success); }
    .mwc-step-line { flex: 1 1 24px; min-width: 14px; max-width: 64px; height: 2px; border-radius: 2px; background: var(--mwc-line); }
    .mwc-step-line.is-done { background: var(--mwc-success); opacity: .55; }
    @media (max-width: 560px) {
        .mwc-steps { gap: 6px; }
        .mwc-step { font-size: 12.5px; gap: 6px; }
        /* Only the current step keeps its label; the others collapse to a dot. */
        .mwc-step:not(.is-current):not(.is-labelled) .mwc-step-label {
            position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0,0,0,0); white-space: nowrap;
        }
    }

    /* ---- Reassurance row ("Free to start · No credit card · …") ---- */
    .mwc-trust { display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 8px 18px; list-style: none; margin: 0; padding: 0; }
    .mwc-trust li { display: inline-flex; align-items: center; gap: 6px; font-size: 13.5px; font-weight: 600; color: var(--mwc-muted); }
    .mwc-trust svg { flex: none; color: var(--mwc-success); }

    /* ---- Notices ---- */
    .mwc-notice { display: flex; gap: 10px; align-items: flex-start; padding: 13px 16px; border-radius: 12px; font-size: 14px; font-weight: 600; line-height: 1.45; margin-bottom: 20px; border: 1px solid transparent; }
    .mwc-notice.is-err { background: var(--mwc-danger-soft); color: var(--mwc-danger); border-color: #ffc9d3; }
    .mwc-notice.is-info { background: var(--mwc-primary-soft); color: #0a4fb8; border-color: #cfe2ff; }
    .mwc-notice.is-ok { background: var(--mwc-success-soft); color: var(--mwc-success); border-color: #c5ecd8; }

    /* Hide Alpine-gated nodes until Alpine evaluates x-show (prevents the
       submitted/busy button labels flashing on first paint). */
    [x-cloak] { display: none !important; }

    /* Submit-button busy spinner (used by the create CTA while the site is
       provisioning and then redirecting). */
    .mwc-spin { animation: mwc-spin 0.7s linear infinite; }
    @keyframes mwc-spin { to { transform: rotate(360deg); } }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after { animation-duration: .001ms !important; animation-iteration-count: 1 !important; transition-duration: .001ms !important; }
    }
</style>
