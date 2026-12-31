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
    @media (max-width: 768px) {
        .demo-toolbar input, .demo-toolbar select { min-width: 100%; }
        .demo-table th, .demo-table td { padding: 0.6rem; }
    }
</style>
