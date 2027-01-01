<style>
    .demo-toolbar { display: flex; flex-wrap: wrap; gap: 0.75rem; margin-bottom: 1rem; align-items: center; }
    .demo-toolbar input, .demo-toolbar select { min-width: 12rem; border: 1px solid #d1d5db; border-radius: 0.5rem; padding: 0.5rem 0.75rem; background: #fff; color: #111827; }
    .demo-table-wrap { overflow-x: auto; background: #fff; color: #111827; border-radius: 0.75rem; box-shadow: 0 1px 2px rgb(0 0 0 / 0.05); }
    .demo-table { width: 100%; border-collapse: collapse; font-size: 0.875rem; }
    .demo-table th, .demo-table td { padding: 0.75rem 1rem; text-align: left; border-bottom: 1px solid #e5e7eb; vertical-align: top; }
    .demo-table th { font-size: 0.75rem; text-transform: uppercase; letter-spacing: .04em; color: #6b7280; background: #f9fafb; }
    .demo-actions { display: flex; flex-wrap: wrap; gap: 0.4rem; }
    .demo-actions a, .demo-actions button { font-size: 0.8rem; color: #047857; background: none; border: 0; cursor: pointer; }
    .demo-empty { padding: 2rem; text-align: center; color: #6b7280; }
    .demo-pager { display: flex; gap: 0.5rem; justify-content: flex-end; margin-top: 0.75rem; align-items: center; }
    .demo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem; }
    .demo-card { background: #fff; color: #111827; border-radius: 0.75rem; padding: 1rem 1.1rem; box-shadow: 0 1px 2px rgb(0 0 0 / 0.05); }
    .demo-card h3, .demo-card p, .demo-card a { color: inherit; }
    .demo-card .label { color: #6b7280; font-size: 0.8rem; }
    .demo-card .value { font-size: 1.5rem; font-weight: 700; color: #065f46; }
    .demo-muted { color: #6b7280; font-size: 0.85rem; }
    .demo-indicator { display: inline-flex; align-items: center; gap: 0.5rem; font-size: 0.75rem; color: #065f46; background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 999px; padding: 0.2rem 0.7rem; }
    .demo-stack { display: grid; gap: 1rem; }
    .dark .demo-toolbar input, .dark .demo-toolbar select { background: #18181b; color: #f4f4f5; border-color: #3f3f46; }
    .dark .demo-table-wrap, .dark .demo-card { background: #18181b; color: #f4f4f5; }
    .dark .demo-table th { background: #27272a; color: #a1a1aa; }
    .dark .demo-table th, .dark .demo-table td { border-bottom-color: #3f3f46; }
    .dark .demo-card .label, .dark .demo-muted, .dark .demo-empty { color: #a1a1aa; }
    .dark .demo-card .value { color: #6ee7b7; }
    .dark .demo-actions a, .dark .demo-actions button { color: #6ee7b7; }
    .demo-reset { font-size: 0.75rem; color: #065f46; text-decoration: underline; background: none; border: 0; cursor: pointer; }
    .dark .demo-reset { color: #6ee7b7; }
    .demo-dash { display: grid; gap: 1rem; }
    .demo-dash-kpis { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 1rem; }
    .demo-dash-split { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1rem; }
    .demo-dash-kpi, .demo-dash-panel { background: #fff; color: #111827; border: 1px solid #e5e7eb; border-radius: 0.9rem; padding: 1.05rem 1.15rem 1.15rem; box-shadow: 0 1px 2px rgb(0 0 0 / 0.04); }
    .demo-dash-panel h3 { margin: 0 0 0.85rem; font-size: 0.95rem; font-weight: 600; }
    .demo-dash-kpi-top, .demo-dash-kpi-bottom { display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; }
    .demo-dash-kpi-bottom { margin-top: 0.85rem; }
    .demo-dash-kpi-label { color: #6b7280; font-size: 0.8rem; }
    .demo-dash-kpi-icon, .demo-dash-btn-icon, .demo-dash-activity-svg { width: 1.15rem; height: 1.15rem; }
    .demo-dash-kpi-icon { color: #9ca3af; }
    .demo-dash-kpi-value { font-size: 1.85rem; line-height: 1; font-weight: 700; color: #047857; }
    .demo-dash-kpi-value.is-warning { color: #b45309; }
    .demo-dash-pill { display: inline-flex; align-items: center; border-radius: 999px; padding: 0.2rem 0.55rem; font-size: 0.72rem; font-weight: 600; white-space: nowrap; }
    .demo-dash-pill--success { color: #047857; background: #ecfdf5; }
    .demo-dash-pill--warning { color: #b45309; background: #fffbeb; }
    .demo-dash-chips { display: flex; flex-wrap: wrap; gap: 0.35rem; margin-bottom: 0.85rem; }
    .demo-dash-chip { display: inline-flex; align-items: center; gap: 0.25rem; border-radius: 999px; padding: 0.16rem 0.48rem; font-size: 0.72rem; background: #f3f4f6; color: #374151; }
    .demo-dash-chip strong { font-weight: 700; }
    .demo-dash-chip--draft { background: #f3f4f6; color: #4b5563; }
    .demo-dash-chip--pending, .demo-dash-chip--approaching { background: #fffbeb; color: #b45309; }
    .demo-dash-chip--approved { background: #ecfdf5; color: #047857; }
    .demo-dash-chip--completed { background: #f0fdf4; color: #166534; }
    .demo-dash-chip--published { background: #d1fae5; color: #065f46; }
    .demo-dash-chip--expired, .demo-dash-chip--revoked { background: #fef2f2; color: #b91c1c; }
    .demo-dash-bar { display: flex; overflow: hidden; height: 0.55rem; border-radius: 999px; background: #e5e7eb; }
    .demo-dash-bar-seg { display: block; min-width: 0.4rem; height: 100%; }
    .demo-dash-bar-seg--draft { background: #9ca3af; }
    .demo-dash-bar-seg--pending, .demo-dash-bar-seg--approaching { background: #f59e0b; }
    .demo-dash-bar-seg--approved { background: #10b981; }
    .demo-dash-bar-seg--completed { background: #34d399; }
    .demo-dash-bar-seg--published { background: #059669; }
    .demo-dash-bar-seg--expired { background: #f87171; }
    .demo-dash-bar-seg--revoked { background: #ef4444; }
    .demo-dash-actions { display: flex; flex-wrap: wrap; gap: 0.65rem; }
    .demo-dash-btn { display: inline-flex; align-items: center; gap: 0.4rem; border: 1px solid #d1d5db; border-radius: 0.6rem; padding: 0.5rem 0.8rem; font-size: 0.85rem; font-weight: 600; color: #065f46; background: #fff; text-decoration: none; }
    .demo-dash-btn--primary { border-color: #059669; background: #059669; color: #fff; }
    .demo-dash-btn--primary:hover { background: #047857; }
    .demo-dash-activity { display: grid; }
    .demo-dash-activity-row { display: grid; grid-template-columns: auto minmax(0, 1fr) auto; gap: 0.75rem; align-items: center; padding: 0.7rem 0; border-bottom: 1px solid #f3f4f6; }
    .demo-dash-activity-row:last-child { border-bottom: 0; padding-bottom: 0.15rem; }
    .demo-dash-activity-icon { display: inline-flex; align-items: center; justify-content: center; width: 1.7rem; height: 1.7rem; border-radius: 999px; background: #f3f4f6; color: #4b5563; }
    .demo-dash-activity-icon.is-success { background: #ecfdf5; color: #047857; }
    .demo-dash-activity-icon.is-warning { background: #fffbeb; color: #b45309; }
    .demo-dash-activity-icon.is-danger { background: #fef2f2; color: #b91c1c; }
    .demo-dash-activity-copy { min-width: 0; font-size: 0.9rem; }
    .demo-dash-activity-row a { color: #047857; font-size: 0.82rem; font-weight: 600; text-decoration: none; white-space: nowrap; }
    .dark .demo-dash-kpi, .dark .demo-dash-panel { background: #18181b; color: #f4f4f5; border-color: #27272a; }
    .dark .demo-dash-kpi-label, .dark .demo-dash-kpi-icon { color: #a1a1aa; }
    .dark .demo-dash-kpi-value { color: #6ee7b7; }
    .dark .demo-dash-kpi-value.is-warning { color: #fbbf24; }
    .dark .demo-dash-pill--success { color: #6ee7b7; background: rgb(6 78 59 / 0.45); }
    .dark .demo-dash-pill--warning { color: #fbbf24; background: rgb(120 53 15 / 0.4); }
    .dark .demo-dash-chip { background: #27272a; color: #d4d4d8; }
    .dark .demo-dash-chip--draft { background: #27272a; color: #d4d4d8; }
    .dark .demo-dash-chip--pending, .dark .demo-dash-chip--approaching { background: rgb(120 53 15 / 0.4); color: #fbbf24; }
    .dark .demo-dash-chip--approved { background: rgb(6 78 59 / 0.45); color: #6ee7b7; }
    .dark .demo-dash-chip--completed { background: rgb(6 95 70 / 0.35); color: #86efac; }
    .dark .demo-dash-chip--published { background: rgb(4 120 87 / 0.4); color: #a7f3d0; }
    .dark .demo-dash-chip--expired, .dark .demo-dash-chip--revoked { background: rgb(127 29 29 / 0.4); color: #fca5a5; }
    .dark .demo-dash-bar { background: #3f3f46; }
    .dark .demo-dash-btn { background: #18181b; border-color: #3f3f46; color: #6ee7b7; }
    .dark .demo-dash-btn--primary { background: #059669; border-color: #059669; color: #fff; }
    .dark .demo-dash-activity-row { border-bottom-color: #27272a; }
    .dark .demo-dash-activity-icon { background: #27272a; color: #d4d4d8; }
    .dark .demo-dash-activity-icon.is-success { background: rgb(6 78 59 / 0.45); color: #6ee7b7; }
    .dark .demo-dash-activity-icon.is-warning { background: rgb(120 53 15 / 0.4); color: #fbbf24; }
    .dark .demo-dash-activity-icon.is-danger { background: rgb(127 29 29 / 0.4); color: #fca5a5; }
    .dark .demo-dash-activity-row a { color: #6ee7b7; }
    @media (max-width: 1100px) {
        .demo-dash-kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .demo-dash-split { grid-template-columns: 1fr; }
    }
    @media (max-width: 768px) {
        .demo-toolbar input, .demo-toolbar select { min-width: 100%; }
        .demo-table th, .demo-table td { padding: 0.6rem; }
        .demo-dash-kpis { grid-template-columns: 1fr; }
        .demo-dash-kpi-bottom { align-items: flex-start; flex-direction: column; }
        .demo-dash-activity-row { grid-template-columns: auto minmax(0, 1fr); }
        .demo-dash-activity-row a { grid-column: 2; }
    }
</style>
