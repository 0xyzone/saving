<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@300;400;500&family=Outfit:wght@100;200;300;400;500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
    :root {
        --font-display: 'Outfit', 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        --font-sans: 'Plus Jakarta Sans', system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        --font-mono: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;

        /* Glassmorphism Surface Tokens (Light) */
        --sp-canvas-bg: #f4f7fb;
        --sp-glass-bg: linear-gradient(145deg, rgba(255, 255, 255, 0.82) 0%, rgba(248, 250, 252, 0.68) 100%);
        --sp-glass-subtle-bg: rgba(255, 255, 255, 0.56);
        --sp-glass-modal-bg: linear-gradient(155deg, rgba(255, 255, 255, 0.94) 0%, rgba(248, 250, 252, 0.88) 100%);
        --sp-glass-border: rgba(15, 23, 42, 0.08);
        --sp-glass-border-strong: rgba(15, 23, 42, 0.13);
        --sp-glass-highlight: rgba(255, 255, 255, 0.92);
        --sp-glass-shadow: 0 20px 48px -22px rgba(15, 23, 42, 0.14), inset 0 1px 0 rgba(255, 255, 255, 0.9);
    }

    html.dark,
    .dark {
        /* Glassmorphism Surface Tokens (Dark) */
        --sp-canvas-bg: #040712;
        --sp-glass-bg: linear-gradient(145deg, rgba(15, 23, 42, 0.72) 0%, rgba(15, 23, 42, 0.46) 100%);
        --sp-glass-subtle-bg: rgba(15, 23, 42, 0.44);
        --sp-glass-modal-bg: linear-gradient(155deg, rgba(12, 18, 34, 0.88) 0%, rgba(7, 11, 23, 0.92) 100%);
        --sp-glass-border: rgba(255, 255, 255, 0.09);
        --sp-glass-border-strong: rgba(255, 255, 255, 0.14);
        --sp-glass-highlight: rgba(255, 255, 255, 0.11);
        --sp-glass-shadow: 0 24px 56px -20px rgba(2, 6, 23, 0.72), inset 0 1px 0 rgba(255, 255, 255, 0.10);
    }

    /* Global Font Stack */
    body, button, input, select, textarea {
        font-family: var(--font-sans);
    }

    /* Atmospheric Frosted Canvas Backdrop (gives glassmorphism genuine depth) */
    .fi-body {
        background-color: var(--sp-canvas-bg) !important;
        background-image:
            radial-gradient(ellipse 70% 45% at 12% 0%, rgba(245, 158, 11, 0.09), transparent 62%),
            radial-gradient(ellipse 55% 40% at 92% 10%, rgba(56, 189, 248, 0.07), transparent 60%),
            radial-gradient(ellipse 50% 45% at 80% 95%, rgba(16, 185, 129, 0.05), transparent 65%) !important;
        background-attachment: fixed !important;
    }

    .dark .fi-body {
        background-image:
            radial-gradient(ellipse 68% 42% at 14% 0%, rgba(245, 158, 11, 0.10), transparent 60%),
            radial-gradient(ellipse 52% 38% at 90% 8%, rgba(99, 102, 241, 0.09), transparent 62%),
            radial-gradient(ellipse 48% 42% at 78% 96%, rgba(16, 185, 129, 0.06), transparent 65%) !important;
    }

    /* ==========================================================================
       Glassmorphism + Gigantic Thin Typography System (App-Wide)
       ========================================================================== */

    /* Gigantic Ultra-Thin Page & Section Headings */
    .fi-header-heading {
        font-family: var(--font-display) !important;
        font-size: clamp(1.85rem, 3.1vw, 2.75rem) !important;
        font-weight: 200 !important;
        letter-spacing: -0.035em !important;
        line-height: 1.08 !important;
    }

    .fi-header-subheading {
        font-size: 0.875rem !important;
        font-weight: 400 !important;
        letter-spacing: -0.005em !important;
        opacity: 0.8;
    }

    .fi-modal-heading {
        font-family: var(--font-display) !important;
        font-size: clamp(1.3rem, 2.2vw, 1.65rem) !important;
        font-weight: 200 !important;
        letter-spacing: -0.03em !important;
        line-height: 1.15 !important;
    }

    .fi-section-header-heading {
        font-family: var(--font-display) !important;
        font-size: 1.15rem !important;
        font-weight: 300 !important;
        letter-spacing: -0.025em !important;
        line-height: 1.2 !important;
    }

    .sp-brand-title {
        font-family: var(--font-display);
        font-weight: 500;
        letter-spacing: -0.025em;
    }

    /* Frosted Glass Sidebar & Topbar */
    .fi-sidebar {
        background: rgba(255, 255, 255, 0.72) !important;
        backdrop-filter: blur(22px) saturate(160%) !important;
        -webkit-backdrop-filter: blur(22px) saturate(160%) !important;
        border-inline-end: 1px solid var(--sp-glass-border) !important;
    }

    .dark .fi-sidebar {
        background: rgba(7, 11, 23, 0.74) !important;
        border-inline-end: 1px solid rgba(255, 255, 255, 0.07) !important;
    }

    .fi-topbar > nav,
    .fi-topbar {
        background: rgba(255, 255, 255, 0.70) !important;
        backdrop-filter: blur(22px) saturate(160%) !important;
        -webkit-backdrop-filter: blur(22px) saturate(160%) !important;
    }

    .dark .fi-topbar > nav,
    .dark .fi-topbar {
        background: rgba(7, 11, 23, 0.68) !important;
    }

    /* Frosted Glass Filament StatsOverview KPI Cards + Gigantic Thin Numerals */
    .fi-wi-stats-overview-stat {
        background: var(--sp-glass-bg) !important;
        backdrop-filter: blur(20px) saturate(160%) !important;
        -webkit-backdrop-filter: blur(20px) saturate(160%) !important;
        border: 1px solid var(--sp-glass-border) !important;
        border-radius: 1.25rem !important;
        box-shadow: var(--sp-glass-shadow) !important;
        transition: border-color 220ms ease, box-shadow 220ms ease, transform 220ms cubic-bezier(0.22, 1, 0.36, 1) !important;
    }

    .fi-wi-stats-overview-stat:hover {
        border-color: rgba(245, 158, 11, 0.32) !important;
        box-shadow: 0 24px 52px -20px rgba(245, 158, 11, 0.16), inset 0 1px 0 var(--sp-glass-highlight) !important;
    }

    .fi-wi-stats-overview-stat-value {
        font-family: var(--font-display) !important;
        font-size: clamp(1.75rem, 2.8vw, 2.65rem) !important;
        font-weight: 200 !important;
        letter-spacing: -0.04em !important;
        line-height: 1.05 !important;
        font-variant-numeric: tabular-nums !important;
    }

    .fi-wi-stats-overview-stat-label {
        font-size: 0.72rem !important;
        font-weight: 600 !important;
        letter-spacing: 0.04em !important;
        text-transform: uppercase !important;
        opacity: 0.78;
    }

    /* Frosted Glass Filament Sections, Tables, Modals & Dropdowns */
    .fi-section,
    .fi-ta-ctn {
        background: var(--sp-glass-bg) !important;
        backdrop-filter: blur(20px) saturate(155%) !important;
        -webkit-backdrop-filter: blur(20px) saturate(155%) !important;
        border: 1px solid var(--sp-glass-border) !important;
        border-radius: 1.25rem !important;
        box-shadow: var(--sp-glass-shadow) !important;
    }

    .fi-modal-window {
        background: var(--sp-glass-modal-bg) !important;
        backdrop-filter: blur(26px) saturate(170%) !important;
        -webkit-backdrop-filter: blur(26px) saturate(170%) !important;
        border: 1px solid var(--sp-glass-border-strong) !important;
        box-shadow: 0 32px 72px -20px rgba(2, 6, 23, 0.65), inset 0 1px 0 var(--sp-glass-highlight) !important;
    }

    .fi-dropdown-panel {
        background: var(--sp-glass-modal-bg) !important;
        backdrop-filter: blur(22px) saturate(165%) !important;
        -webkit-backdrop-filter: blur(22px) saturate(165%) !important;
        border: 1px solid var(--sp-glass-border-strong) !important;
    }

    /* Reusable Saving Portal Glass & Gigantic Thin Type Utility Classes */
    .sp-glass-panel {
        position: relative;
        background: var(--sp-glass-bg);
        backdrop-filter: blur(20px) saturate(160%);
        -webkit-backdrop-filter: blur(20px) saturate(160%);
        border: 1px solid var(--sp-glass-border);
        border-radius: 1.25rem;
        box-shadow: var(--sp-glass-shadow);
        transition: border-color 200ms ease, box-shadow 200ms ease;
    }

    .sp-glass-panel-hover:hover {
        border-color: rgba(245, 158, 11, 0.34);
    }

    .sp-glass-surface {
        background: var(--sp-glass-subtle-bg);
        backdrop-filter: blur(14px) saturate(145%);
        -webkit-backdrop-filter: blur(14px) saturate(145%);
        border: 1px solid var(--sp-glass-border);
        border-radius: 1rem;
        box-shadow: inset 0 1px 0 var(--sp-glass-highlight);
    }

    /* Sticky Ledger Table Wrapper & Frosted Header (preserves position: sticky inside scroll containers) */
    .sp-glass-table-wrap {
        background: var(--sp-glass-subtle-bg);
        border: 1px solid var(--sp-glass-border);
        border-radius: 0.875rem;
        box-shadow: inset 0 1px 0 var(--sp-glass-highlight);
        overflow-x: clip;
    }

    .sp-sticky-table {
        border-collapse: separate;
        border-spacing: 0;
    }

    .sp-sticky-table thead th {
        position: sticky;
        top: 0;
        z-index: 20;
        background: rgba(244, 247, 251, 0.94);
        backdrop-filter: blur(16px) saturate(160%);
        -webkit-backdrop-filter: blur(16px) saturate(160%);
        border-bottom: 1px solid var(--sp-glass-border-strong);
        box-shadow: 0 4px 14px -8px rgba(15, 23, 42, 0.16);
    }

    .dark .sp-sticky-table thead th {
        background: rgba(11, 17, 33, 0.95);
        border-bottom: 1px solid rgba(255, 255, 255, 0.11);
        box-shadow: 0 6px 18px -8px rgba(2, 6, 23, 0.72);
    }

    .sp-sticky-table thead th:first-child {
        border-top-left-radius: calc(0.875rem - 1px);
    }

    .sp-sticky-table thead th:last-child {
        border-top-right-radius: calc(0.875rem - 1px);
    }

    .sp-sticky-table tbody tr td {
        border-bottom: 1px solid rgba(148, 163, 184, 0.14);
    }

    .dark .sp-sticky-table tbody tr td {
        border-bottom: 1px solid rgba(255, 255, 255, 0.06);
    }

    .sp-sticky-table tbody tr:last-child td {
        border-bottom: none;
    }

    .sp-glass-modal {
        background: var(--sp-glass-modal-bg);
        backdrop-filter: blur(28px) saturate(175%);
        -webkit-backdrop-filter: blur(28px) saturate(175%);
        border: 1px solid var(--sp-glass-border-strong);
        box-shadow: 0 32px 80px -18px rgba(2, 6, 23, 0.78), inset 0 1px 0 var(--sp-glass-highlight);
    }

    .sp-glass-modal-header {
        background: rgba(255, 255, 255, 0.84);
        backdrop-filter: blur(20px) saturate(160%);
        -webkit-backdrop-filter: blur(20px) saturate(160%);
        border-bottom: 1px solid var(--sp-glass-border);
    }

    .dark .sp-glass-modal-header {
        background: rgba(9, 14, 28, 0.86);
    }

    .sp-display-title {
        font-family: var(--font-display);
        font-weight: 200;
        letter-spacing: -0.035em;
        line-height: 1.1;
    }

    .sp-kpi-gigantic {
        font-family: var(--font-display);
        font-size: clamp(1.7rem, 2.7vw, 2.55rem);
        font-weight: 200;
        letter-spacing: -0.04em;
        line-height: 1.05;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    .sp-kpi-compact {
        font-family: var(--font-display);
        font-size: clamp(1.18rem, 4.1vw, 1.8rem);
        font-weight: 200;
        letter-spacing: -0.035em;
        line-height: 1.12;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    @media (min-width: 640px) {
        .sp-kpi-compact {
            font-size: clamp(1.45rem, 2.1vw, 1.95rem);
        }
    }

    .sp-currency {
        font-family: var(--font-display);
        font-size: 0.56em;
        font-weight: 300;
        letter-spacing: 0;
        opacity: 0.65;
        margin-inline-end: 0.16em;
    }

    .sp-amount-thin {
        font-family: var(--font-display);
        font-weight: 300;
        letter-spacing: -0.02em;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    .sp-amount-medium {
        font-family: var(--font-display);
        font-weight: 400;
        letter-spacing: -0.02em;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    /* Glass Tinted Semantic Metric Cards */
    .sp-metric-emerald {
        background: linear-gradient(145deg, rgba(16, 185, 129, 0.13) 0%, rgba(16, 185, 129, 0.05) 100%);
        border: 1px solid rgba(16, 185, 129, 0.25);
        box-shadow: inset 0 1px 0 rgba(52, 211, 153, 0.18);
    }

    .sp-metric-amber {
        background: linear-gradient(145deg, rgba(245, 158, 11, 0.13) 0%, rgba(245, 158, 11, 0.05) 100%);
        border: 1px solid rgba(245, 158, 11, 0.26);
        box-shadow: inset 0 1px 0 rgba(251, 191, 36, 0.18);
    }

    .sp-metric-rose {
        background: linear-gradient(145deg, rgba(244, 63, 94, 0.11) 0%, rgba(244, 63, 94, 0.04) 100%);
        border: 1px solid rgba(244, 63, 94, 0.22);
        box-shadow: inset 0 1px 0 rgba(251, 113, 133, 0.15);
    }

    /* Remove number input spin buttons across browsers */
    input[type=number]::-webkit-inner-spin-button, 
    input[type=number]::-webkit-outer-spin-button { 
        -webkit-appearance: none; 
        margin: 0; 
    }
    input[type=number] { 
        -moz-appearance: textfield;
        appearance: textfield;
    }

    /* Consistent, Breathable Input Field Styling Across App */
    .fi-input-wrp:not(:has(textarea)) {
        min-height: 2.75rem !important;
        border-radius: 0.625rem !important;
    }

    .fi-input-wrp:has(textarea) {
        border-radius: 0.625rem !important;
    }

    .fi-input-wrp:not(:has(textarea)) > .fi-input-wrp-content-ctn:has(> input.fi-input) {
        display: flex;
        align-items: center;
    }

    .fi-input-wrp input.fi-input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):not([type="range"]),
    .fi-input-wrp input.fi-fo-date-time-picker-display-text-input {
        min-height: 2.75rem !important;
        padding-top: 0.625rem !important;
        padding-bottom: 0.625rem !important;
        padding-inline: 0.875rem !important;
        line-height: 1.5rem !important;
    }

    .fi-input-wrp:has(.fi-input-wrp-prefix-has-content.fi-inline) input.fi-input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):not([type="range"]),
    .fi-input-wrp:has(.fi-input-wrp-prefix-has-content.fi-inline) input.fi-fo-date-time-picker-display-text-input {
        padding-inline-start: 0.5rem !important;
    }

    .fi-input-wrp:has(.fi-input-wrp-suffix.fi-inline) input.fi-input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):not([type="range"]),
    .fi-input-wrp:has(.fi-input-wrp-suffix.fi-inline) input.fi-fo-date-time-picker-display-text-input {
        padding-inline-end: 0.5rem !important;
    }

    .fi-input-wrp textarea {
        padding: 0.75rem 0.875rem !important;
        line-height: 1.5 !important;
    }

    .fi-input-wrp select,
    select.fi-select-input {
        height: 2.75rem !important;
        padding-top: 0 !important;
        padding-bottom: 0 !important;
        padding-inline-start: 0.875rem !important;
        padding-inline-end: 2.625rem !important;
        line-height: 2.75rem !important;
        align-self: stretch !important;
        background-position: right 0.875rem center !important;
    }

    .fi-select-input .fi-select-input-btn {
        min-height: 2.75rem !important;
        align-items: center !important;
        padding-top: 0.5rem !important;
        padding-bottom: 0.5rem !important;
        padding-inline-start: 0.875rem !important;
        padding-inline-end: 2.625rem !important;
        background-position: right 0.875rem center !important;
    }

    [dir="rtl"] .fi-input-wrp select,
    [dir="rtl"] select.fi-select-input,
    [dir="rtl"] .fi-select-input .fi-select-input-btn {
        background-position: left 0.875rem center !important;
    }

    .fi-input-wrp .fi-input-wrp-prefix {
        padding-inline-start: 0.875rem !important;
        padding-inline-end: 0.5rem !important;
    }

    .fi-input-wrp .fi-input-wrp-suffix {
        padding-inline-start: 0.5rem !important;
        padding-inline-end: 0.875rem !important;
    }

    /* Consistent Styling for Custom Modal Inputs, Selects & Textareas */
    .sp-custom-modal input:not([type="checkbox"]):not([type="radio"]),
    .sp-custom-modal select,
    .sp-custom-modal textarea {
        width: 100%;
        padding: 0.625rem 0.875rem !important;
        font-size: 0.875rem !important;
        line-height: 1.5 !important;
        border-radius: 0.75rem !important;
        border: 1px solid rgba(148, 163, 184, 0.35) !important;
        background-color: rgba(148, 163, 184, 0.08) !important;
        color: inherit !important;
        transition: border-color 0.15s ease, box-shadow 0.15s ease !important;
    }

    .sp-custom-modal input:not([type="checkbox"]):not([type="radio"]),
    .sp-custom-modal select {
        min-height: 2.75rem !important;
    }

    .sp-custom-modal select {
        appearance: none !important;
        -webkit-appearance: none !important;
        padding-inline-end: 2.35rem !important;
        background-image: url("data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%2394a3b8' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3E%3C/svg%3E") !important;
        background-position: right 0.75rem center !important;
        background-repeat: no-repeat !important;
        background-size: 1.25em 1.25em !important;
    }

    .sp-custom-modal select.sp-select-compact {
        padding-inline-start: 0.65rem !important;
        padding-inline-end: 1.85rem !important;
        background-position: right 0.45rem center !important;
        background-size: 1.1em 1.1em !important;
        font-size: 0.8125rem !important;
    }

    .sp-custom-modal input.sp-amount-medium {
        font-family: var(--font-display) !important;
        font-size: 1.0625rem !important;
        font-weight: 400 !important;
        letter-spacing: -0.02em !important;
        font-variant-numeric: tabular-nums !important;
    }

    html.dark .sp-custom-modal input:not([type="checkbox"]):not([type="radio"]),
    html.dark .sp-custom-modal select,
    html.dark .sp-custom-modal textarea,
    .dark .sp-custom-modal input:not([type="checkbox"]):not([type="radio"]),
    .dark .sp-custom-modal select,
    .dark .sp-custom-modal textarea {
        border-color: rgba(255, 255, 255, 0.13) !important;
        background-color: rgba(15, 23, 42, 0.65) !important;
        color: #f8fafc !important;
    }

    .sp-custom-modal select option {
        background-color: #ffffff;
        color: #0f172a;
    }

    .dark .sp-custom-modal select option {
        background-color: #0f172a;
        color: #f8fafc;
    }

    .sp-custom-modal input:focus,
    .sp-custom-modal select:focus,
    .sp-custom-modal textarea:focus {
        outline: none !important;
        border-color: #f59e0b !important;
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.2) !important;
    }

    /* Brand Lockup Alignment in Sidebar & Topbar */
    .fi-sidebar-header .fi-logo,
    .fi-topbar .fi-logo {
        height: auto !important;
        display: inline-flex !important;
        align-items: center !important;
        white-space: nowrap !important;
        max-width: 100%;
    }

    .fi-sidebar-header {
        gap: 0.5rem !important;
    }

    .fi-sidebar-collapsed .sp-brand-title,
    .fi-sidebar-collapsed .sp-brand-version {
        display: none !important;
    }

    /* Clean Card Layout Styling for Grid View */
    .fi-ta-content-grid {
        gap: 1rem !important;
    }

    .fi-ta-record {
        border-radius: 1.125rem !important;
        transition: border-color 200ms ease, box-shadow 200ms ease, background-color 200ms ease !important;
        border: 1px solid var(--sp-glass-border) !important;
        background: var(--sp-glass-bg) !important;
        backdrop-filter: blur(18px) saturate(155%) !important;
        -webkit-backdrop-filter: blur(18px) saturate(155%) !important;
        box-shadow: var(--sp-glass-shadow) !important;
    }

    .fi-ta-record:hover {
        box-shadow: 0 18px 40px -14px rgba(245, 158, 11, 0.18), inset 0 1px 0 var(--sp-glass-highlight) !important;
        border-color: rgba(245, 158, 11, 0.42) !important;
    }

    /* Responsive Table/Card Visibility Helpers */
    .sp-mobile-only {
        display: none !important;
    }

    .sp-desktop-only {
        display: block !important;
    }

    /* Mobile Screen Enhancements */
    @media (max-width: 767px) {
        .sp-mobile-only {
            display: block !important;
        }

        .sp-desktop-only {
            display: none !important;
        }

        .fi-ta-content {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .fi-header-actions {
            flex-wrap: wrap !important;
            gap: 0.5rem !important;
            width: 100% !important;
        }

        .fi-modal-window {
            width: 100% !important;
            max-width: 100vw !important;
            max-height: 96vh !important;
            margin: 0 !important;
            border-radius: 1.25rem 1.25rem 0 0 !important;
        }

        .fi-modal-content,
        .fi-modal-header,
        .fi-modal-footer {
            padding-left: 1rem !important;
            padding-right: 1rem !important;
        }

        .fi-modal-footer-actions {
            flex-wrap: wrap !important;
            gap: 0.5rem !important;
        }

        .sp-round-header {
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 0.75rem !important;
            padding: 1rem !important;
        }

        .sp-round-summary-grid {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 0.625rem !important;
        }

        .fi-topbar {
            border-bottom: 1px solid rgba(226, 232, 240, 0.8) !important;
        }

        .dark .fi-topbar {
            border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
        }

        /* Full width touch-friendly action buttons on mobile */
        .fi-ta-actions {
            flex-wrap: wrap !important;
            gap: 0.5rem !important;
        }
    }

    /* ==========================================================================
       Premium Login & Auth Screen (Waldo Design Language)
       ========================================================================== */
    .fi-simple-layout {
        position: relative;
        min-height: 100vh !important;
        background: radial-gradient(circle at 50% 0%, rgba(245, 158, 11, 0.08) 0%, transparent 50%),
                    radial-gradient(circle at 80% 80%, rgba(30, 41, 59, 0.4) 0%, transparent 50%),
                    #020617 !important;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem 1rem !important;
    }

    /* Ambient glowing background aura */
    .fi-simple-layout::before {
        content: "";
        position: absolute;
        top: -100px;
        left: 50%;
        transform: translateX(-50%);
        width: 600px;
        height: 350px;
        background: radial-gradient(ellipse at center, rgba(245, 158, 11, 0.15), transparent 70%);
        pointer-events: none;
        z-index: 0;
    }

    .fi-simple-main-ctn {
        position: relative;
        z-index: 1;
        width: 100% !important;
        max-width: 28rem !important;
        margin: 0 auto !important;
    }

    /* Glassmorphism Card Container */
    .fi-simple-main {
        background: rgba(15, 23, 42, 0.75) !important;
        backdrop-filter: blur(20px) !important;
        -webkit-backdrop-filter: blur(20px) !important;
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.6),
                    0 0 0 1px rgba(245, 158, 11, 0.08),
                    inset 0 1px 1px 0 rgba(255, 255, 255, 0.1) !important;
        border-radius: 1.5rem !important;
        padding: 2.25rem 2rem !important;
        transition: border-color 0.3s ease, box-shadow 0.3s ease !important;
    }

    .fi-simple-main:hover {
        border-color: rgba(245, 158, 11, 0.25) !important;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7),
                    0 0 30px -5px rgba(245, 158, 11, 0.12),
                    inset 0 1px 1px 0 rgba(255, 255, 255, 0.15) !important;
    }

    /* Brand Header in Login */
    .fi-simple-header {
        margin-bottom: 1.75rem !important;
        text-align: center !important;
    }

    .fi-simple-header .fi-logo {
        display: flex !important;
        justify-content: center !important;
        height: auto !important;
        margin-bottom: 1.25rem !important;
    }

    .fi-simple-header .fi-logo .sp-logo-light {
        display: none !important;
    }

    .fi-simple-header .fi-logo .sp-logo-dark {
        display: block !important;
    }

    .fi-simple-header .fi-logo .sp-brand-title {
        color: #f59e0b !important;
    }

    .fi-simple-header-heading {
        font-family: var(--font-display) !important;
        font-size: clamp(1.75rem, 4vw, 2.25rem) !important;
        font-weight: 200 !important;
        letter-spacing: -0.035em !important;
        color: #ffffff !important;
        margin-top: 0.25rem !important;
        line-height: 1.12 !important;
    }

    .fi-simple-header-subheading {
        font-size: 0.875rem !important;
        color: #94a3b8 !important;
        margin-top: 0.375rem !important;
        line-height: 1.45 !important;
    }

    /* Form Input Fields */
    .fi-simple-main .fi-input-wrp {
        background-color: rgba(2, 6, 23, 0.6) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        border-radius: 0.75rem !important;
        transition: all 0.2s ease !important;
        box-shadow: inset 0 2px 4px 0 rgba(0, 0, 0, 0.2) !important;
    }

    .fi-simple-main .fi-input-wrp:focus-within {
        border-color: #f59e0b !important;
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.2), inset 0 2px 4px 0 rgba(0, 0, 0, 0.2) !important;
    }

    .fi-simple-main .fi-input {
        color: #f8fafc !important;
        font-size: 0.925rem !important;
    }

    .fi-simple-main .fi-input::placeholder {
        color: #475569 !important;
    }

    .fi-simple-main .fi-fo-field-label {
        font-size: 0.8125rem !important;
        font-weight: 600 !important;
        color: #cbd5e1 !important;
        letter-spacing: 0.01em !important;
    }

    /* Primary Continue / Sign In Buttons */
    .fi-simple-main .fi-btn-action {
        border-radius: 0.75rem !important;
        padding-top: 0.65rem !important;
        padding-bottom: 0.65rem !important;
        font-weight: 700 !important;
        font-size: 0.925rem !important;
        letter-spacing: 0.01em !important;
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important;
        color: #020617 !important;
        border: none !important;
        box-shadow: 0 4px 14px 0 rgba(245, 158, 11, 0.35) !important;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1) !important;
    }

    .fi-simple-main .fi-btn-action:hover {
        background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%) !important;
        box-shadow: 0 6px 20px 0 rgba(245, 158, 11, 0.45) !important;
        transform: translateY(-1px) !important;
    }

    .fi-simple-main .fi-btn-action:active {
        transform: translateY(0) !important;
    }

    /* ==========================================================================
       Potential Return & Portfolio Simulator Widgets (Glassmorphism + 3D + Thin Numerals)
       ========================================================================== */
    .sp-calc-widget {
        min-width: 0;
    }

    .sp-calc-card {
        position: relative;
        overflow: hidden;
        border-radius: 1.25rem;
        padding: 1.25rem 1.4rem;
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.72) 0%, rgba(248, 250, 252, 0.56) 100%);
        backdrop-filter: blur(22px) saturate(165%);
        -webkit-backdrop-filter: blur(22px) saturate(165%);
        border: 1px solid rgba(255, 255, 255, 0.65);
        box-shadow:
            0 20px 44px -18px rgba(15, 23, 42, 0.16),
            inset 0 1px 0 rgba(255, 255, 255, 0.85),
            inset 0 -1px 0 rgba(148, 163, 184, 0.15);
        transform-style: preserve-3d;
        transition: transform 420ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 420ms cubic-bezier(0.22, 1, 0.36, 1);
        animation: spCalcCardEnter 520ms cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .dark .sp-calc-card {
        background: linear-gradient(135deg, rgba(15, 23, 42, 0.68) 0%, rgba(30, 41, 59, 0.48) 100%);
        border: 1px solid rgba(255, 255, 255, 0.11);
        box-shadow:
            0 24px 50px -16px rgba(2, 6, 23, 0.65),
            inset 0 1px 0 rgba(255, 255, 255, 0.14),
            inset 0 -1px 0 rgba(2, 6, 23, 0.4);
    }

    .sp-calc-card:hover {
        transform: translateY(-2px);
        box-shadow:
            0 26px 56px -18px rgba(15, 23, 42, 0.22),
            inset 0 1px 0 rgba(255, 255, 255, 0.9);
    }

    .dark .sp-calc-card:hover {
        box-shadow:
            0 28px 60px -16px rgba(2, 6, 23, 0.8),
            inset 0 1px 0 rgba(255, 255, 255, 0.2);
    }

    /* Ambient floating orbs */
    .sp-calc-orb {
        position: absolute;
        border-radius: 9999px;
        pointer-events: none;
        filter: blur(42px);
        opacity: 0.42;
        z-index: 0;
    }

    .sp-calc-orb-1 {
        width: 220px;
        height: 220px;
        top: -85px;
        right: -40px;
        background: radial-gradient(circle, rgba(245, 158, 11, 0.55) 0%, rgba(245, 158, 11, 0) 70%);
        animation: spCalcOrbFloatA 9s ease-in-out infinite alternate;
    }

    .sp-calc-orb-2 {
        width: 190px;
        height: 190px;
        bottom: -75px;
        left: -35px;
        background: radial-gradient(circle, rgba(16, 185, 129, 0.42) 0%, rgba(16, 185, 129, 0) 70%);
        animation: spCalcOrbFloatB 11s ease-in-out infinite alternate;
    }

    .sp-calc-sheen {
        position: absolute;
        inset: 0;
        pointer-events: none;
        background: linear-gradient(115deg, transparent 25%, rgba(255, 255, 255, 0.16) 45%, transparent 65%);
        opacity: 0.45;
        z-index: 0;
    }

    .dark .sp-calc-sheen {
        background: linear-gradient(115deg, transparent 25%, rgba(255, 255, 255, 0.05) 45%, transparent 65%);
    }

    .sp-calc-inner {
        position: relative;
        z-index: 1;
        display: flex;
        flex-direction: column;
        gap: 0.95rem;
    }

    /* Header & 3D Badge */
    .sp-calc-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
    }

    .sp-calc-title-group {
        display: flex;
        align-items: center;
        gap: 0.85rem;
    }

    .sp-calc-3d-stage {
        perspective: 640px;
        width: 44px;
        height: 44px;
        flex-shrink: 0;
    }

    .sp-calc-3d-badge {
        position: relative;
        width: 44px;
        height: 44px;
        transform-style: preserve-3d;
        animation: spCalc3dFloat 6s cubic-bezier(0.22, 1, 0.36, 1) infinite;
    }

    .sp-calc-3d-face {
        position: relative;
        width: 44px;
        height: 44px;
        border-radius: 0.85rem;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(145deg, rgba(245, 158, 11, 0.95) 0%, rgba(217, 119, 6, 0.88) 100%);
        color: #020617;
        box-shadow:
            0 10px 20px -6px rgba(217, 119, 6, 0.55),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65),
            inset 0 -3px 6px rgba(120, 53, 15, 0.35);
        transform: translateZ(8px);
    }

    .sp-calc-3d-icon {
        width: 22px;
        height: 22px;
    }

    .sp-calc-3d-glow {
        position: absolute;
        inset: 4px;
        border-radius: 0.85rem;
        background: rgba(245, 158, 11, 0.4);
        filter: blur(10px);
        transform: translateZ(-6px);
    }

    .sp-calc-title {
        margin: 0;
        font-family: var(--font-display);
        font-size: 1.2rem;
        font-weight: 300;
        letter-spacing: -0.025em;
        color: #0f172a;
        line-height: 1.18;
    }

    .dark .sp-calc-title {
        color: #f8fafc;
    }

    .sp-calc-subtitle {
        margin: 0.15rem 0 0;
        font-size: 0.74rem;
        font-weight: 500;
        color: #64748b;
    }

    .dark .sp-calc-subtitle {
        color: #94a3b8;
    }

    .sp-calc-seat-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 0.4rem;
    }

    .sp-calc-pill {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.65rem;
        border-radius: 9999px;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.02em;
        backdrop-filter: blur(8px);
    }

    .sp-calc-pill-seats {
        background: rgba(15, 23, 42, 0.07);
        color: #334155;
        border: 1px solid rgba(15, 23, 42, 0.1);
    }

    .dark .sp-calc-pill-seats {
        background: rgba(255, 255, 255, 0.08);
        color: #e2e8f0;
        border: 1px solid rgba(255, 255, 255, 0.12);
    }

    .sp-calc-pill-eligible {
        background: rgba(16, 185, 129, 0.14);
        color: #047857;
        border: 1px solid rgba(16, 185, 129, 0.28);
    }

    .dark .sp-calc-pill-eligible {
        color: #34d399;
    }

    .sp-calc-pill-done {
        background: rgba(245, 158, 11, 0.14);
        color: #b45309;
        border: 1px solid rgba(245, 158, 11, 0.28);
    }

    .dark .sp-calc-pill-done {
        color: #fbbf24;
    }

    /* Controls */
    .sp-calc-controls {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.75rem;
    }

    .sp-calc-field {
        display: flex;
        flex-direction: column;
        gap: 0.3rem;
    }

    .sp-calc-label {
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #64748b;
    }

    .dark .sp-calc-label {
        color: #94a3b8;
    }

    .sp-calc-select {
        width: 100%;
        appearance: none;
        -webkit-appearance: none;
        border-radius: 0.75rem;
        padding: 0.5rem 2.625rem 0.5rem 0.875rem;
        font-size: 0.84rem;
        font-weight: 600;
        color: #0f172a;
        background-color: rgba(255, 255, 255, 0.62);
        background-image: url("data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%2364748b' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3E%3C/svg%3E");
        background-position: right 0.875rem center;
        background-repeat: no-repeat;
        background-size: 1.35em 1.35em;
        border: 1px solid rgba(148, 163, 184, 0.35);
        backdrop-filter: blur(10px);
        transition: border-color 220ms ease, box-shadow 220ms ease;
    }

    .dark .sp-calc-select {
        color: #f8fafc;
        background-color: rgba(15, 23, 42, 0.62);
        background-image: url("data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%2394a3b8' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3E%3C/svg%3E");
        border: 1px solid rgba(255, 255, 255, 0.14);
    }

    .sp-calc-select:focus {
        outline: none;
        border-color: rgba(245, 158, 11, 0.75);
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.18);
    }

    /* Hero Numbers & Breakdown */
    .sp-calc-result-shell {
        display: flex;
        flex-direction: column;
        gap: 0.9rem;
        padding-top: 0.25rem;
        animation: spCalcValueReveal 420ms cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .sp-calc-hero-row {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1rem;
        padding: 0.9rem 1.05rem;
        border-radius: 1rem;
        background: rgba(255, 255, 255, 0.45);
        border: 1px solid rgba(255, 255, 255, 0.55);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.7);
    }

    .dark .sp-calc-hero-row {
        background: rgba(2, 6, 23, 0.34);
        border: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.06);
    }

    .sp-calc-eyebrow {
        display: block;
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.09em;
        color: #64748b;
        margin-bottom: 0.2rem;
    }

    .dark .sp-calc-eyebrow {
        color: #94a3b8;
    }

    .sp-calc-hero-value {
        display: flex;
        align-items: baseline;
        gap: 0.4rem;
        color: #0f172a;
        line-height: 1;
    }

    .dark .sp-calc-hero-value {
        color: #f8fafc;
    }

    .sp-calc-hero-value.sp-calc-hero-muted {
        opacity: 0.52;
    }

    .sp-calc-currency {
        font-size: 1.15rem;
        font-weight: 300;
        color: #64748b;
    }

    .dark .sp-calc-currency {
        color: #94a3b8;
    }

    .sp-calc-hero-number {
        font-family: var(--font-display);
        font-size: clamp(2.15rem, 4.4vw, 3.65rem);
        font-weight: 200;
        letter-spacing: -0.04em;
        font-variant-numeric: tabular-nums;
    }

    .sp-calc-gain-block {
        text-align: right;
    }

    .sp-calc-gain-value {
        font-family: var(--font-display);
        font-size: clamp(1.4rem, 2.5vw, 2.05rem);
        font-weight: 200;
        letter-spacing: -0.035em;
        font-variant-numeric: tabular-nums;
        line-height: 1.1;
    }

    .sp-calc-positive {
        color: #059669;
    }

    .dark .sp-calc-positive {
        color: #34d399;
    }

    .sp-calc-negative {
        color: #dc2626;
    }

    .dark .sp-calc-negative {
        color: #f87171;
    }

    .sp-calc-gain-note {
        display: block;
        margin-top: 0.2rem;
        font-size: 0.7rem;
        color: #64748b;
    }

    .dark .sp-calc-gain-note {
        color: #94a3b8;
    }

    .sp-calc-metrics {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0.6rem;
    }

    .sp-calc-metric {
        padding: 0.6rem 0.75rem;
        border-radius: 0.85rem;
        background: rgba(255, 255, 255, 0.38);
        border: 1px solid rgba(148, 163, 184, 0.18);
    }

    .dark .sp-calc-metric {
        background: rgba(15, 23, 42, 0.42);
        border: 1px solid rgba(255, 255, 255, 0.07);
    }

    .sp-calc-metric-label {
        display: block;
        font-size: 0.67rem;
        font-weight: 600;
        color: #64748b;
        margin-bottom: 0.15rem;
    }

    .dark .sp-calc-metric-label {
        color: #94a3b8;
    }

    .sp-calc-metric-value {
        display: block;
        font-family: var(--font-display);
        font-size: 1.05rem;
        font-weight: 300;
        letter-spacing: -0.015em;
        font-variant-numeric: tabular-nums;
        color: #0f172a;
    }

    .dark .sp-calc-metric-value {
        color: #f1f5f9;
    }

    .sp-calc-deduct {
        color: #d97706;
    }

    .dark .sp-calc-deduct {
        color: #fbbf24;
    }

    .sp-calc-empty {
        padding: 1rem;
        border-radius: 0.85rem;
        text-align: center;
        font-size: 0.82rem;
        color: #64748b;
        background: rgba(255, 255, 255, 0.32);
    }

    .dark .sp-calc-empty {
        color: #94a3b8;
        background: rgba(15, 23, 42, 0.35);
    }

    @keyframes spCalcCardEnter {
        from {
            opacity: 0;
            transform: translateY(10px) scale(0.99);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @keyframes spCalcValueReveal {
        from {
            opacity: 0;
            transform: translateY(6px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes spCalc3dFloat {
        0%, 100% {
            transform: rotateX(10deg) rotateY(-14deg) translateY(0);
        }
        50% {
            transform: rotateX(16deg) rotateY(14deg) translateY(-4px);
        }
    }

    @keyframes spCalcOrbFloatA {
        from { transform: translate(0, 0) scale(1); }
        to { transform: translate(-18px, 14px) scale(1.08); }
    }

    @keyframes spCalcOrbFloatB {
        from { transform: translate(0, 0) scale(1); }
        to { transform: translate(18px, -12px) scale(1.06); }
    }

    @media (max-width: 767px) {
        .sp-calc-controls {
            grid-template-columns: 1fr;
        }

        .sp-calc-gain-block {
            text-align: left;
        }

        .sp-calc-metrics {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .sp-calc-card,
        .sp-calc-result-shell,
        .sp-calc-3d-badge,
        .sp-calc-orb-1,
        .sp-calc-orb-2 {
            animation: none !important;
            transition: none !important;
        }
    }

    /* Portfolio Net Gain Simulator Extensions */
    .sp-calc-3d-face-emerald {
        background: linear-gradient(145deg, rgba(16, 185, 129, 0.95) 0%, rgba(5, 150, 105, 0.88) 100%);
        color: #ffffff;
        box-shadow:
            0 10px 20px -6px rgba(5, 150, 105, 0.5),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.55),
            inset 0 -3px 6px rgba(6, 78, 59, 0.35);
    }

    .sp-calc-3d-glow-emerald {
        background: rgba(16, 185, 129, 0.4);
    }

    .sp-port-seat-list {
        display: flex;
        flex-direction: column;
        gap: 0.45rem;
        max-height: 11.5rem;
        overflow-y: auto;
        padding-right: 0.15rem;
    }

    .sp-port-seat-row {
        display: grid;
        grid-template-columns: auto minmax(0, 1fr) auto;
        align-items: center;
        gap: 0.65rem;
        padding: 0.45rem 0.65rem;
        border-radius: 0.75rem;
        background: rgba(255, 255, 255, 0.38);
        border: 1px solid rgba(148, 163, 184, 0.2);
    }

    .dark .sp-port-seat-row {
        background: rgba(15, 23, 42, 0.44);
        border: 1px solid rgba(255, 255, 255, 0.08);
    }

    .sp-port-seat-tag {
        font-size: 0.72rem;
        font-weight: 700;
        color: #0f172a;
        white-space: nowrap;
    }

    .dark .sp-port-seat-tag {
        color: #f8fafc;
    }

    .sp-port-seat-status {
        font-size: 0.74rem;
        font-weight: 500;
        color: #64748b;
    }

    .dark .sp-port-seat-status {
        color: #94a3b8;
    }

    .sp-port-seat-select {
        padding-top: 0.32rem !important;
        padding-bottom: 0.32rem !important;
        font-size: 0.76rem !important;
        border-radius: 0.6rem !important;
    }

    .sp-port-seat-gain {
        font-size: 0.78rem;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    .sp-port-locked-wrap {
        position: relative;
        border-radius: 1rem;
        overflow: hidden;
    }

    .sp-port-locked-content {
        filter: grayscale(0.88) blur(1.5px);
        opacity: 0.34;
        pointer-events: none;
        user-select: none;
    }

    .sp-port-locked-overlay {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        padding: 1rem;
        text-align: center;
        border-radius: 1rem;
        background: rgba(248, 250, 252, 0.35);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
    }

    .dark .sp-port-locked-overlay {
        background: rgba(2, 6, 23, 0.42);
    }

    .sp-port-locked-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.7rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        background: rgba(100, 116, 139, 0.2);
        color: #334155;
        border: 1px solid rgba(100, 116, 139, 0.35);
    }

    .dark .sp-port-locked-badge {
        background: rgba(148, 163, 184, 0.16);
        color: #cbd5e1;
        border: 1px solid rgba(148, 163, 184, 0.28);
    }

    .sp-port-locked-text {
        margin: 0;
        max-width: 24ch;
        font-size: 0.78rem;
        font-weight: 500;
        color: #475569;
        line-height: 1.4;
    }

    .dark .sp-port-locked-text {
        color: #94a3b8;
    }

    /* Global Slide-Over Modal Width (7xl) & Mobile Modal Scroll/Background Fix */
    .fi-modal.fi-modal-slide-over > .fi-modal-window-ctn > .fi-modal-window {
        max-width: 80rem !important;
    }

    @media (max-width: 767px) {
        .fi-modal:not(.fi-modal-slide-over):not(.fi-width-screen) > .fi-modal-window-ctn {
            padding: 0.75rem !important;
            overflow-y: auto !important;
            align-items: flex-start !important;
        }

        .fi-modal:not(.fi-modal-slide-over):not(.fi-width-screen) > .fi-modal-window-ctn > .fi-modal-window {
            height: auto !important;
            min-height: 0 !important;
            max-height: calc(100dvh - 1.5rem) !important;
            overflow-y: auto !important;
            margin-block: auto !important;
            border-radius: 1rem !important;
        }

        .fi-modal.fi-modal-slide-over > .fi-modal-window-ctn > .fi-modal-window {
            height: 100dvh !important;
            max-height: 100dvh !important;
            overflow-y: auto !important;
        }
    }

    /* Global Reduced Motion Support (Accessibility) */
    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after {
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.01ms !important;
            scroll-behavior: auto !important;
        }
    }
</style>
