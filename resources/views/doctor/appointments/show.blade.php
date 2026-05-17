/* Inside show.blade.php — replace the <style> block with: */
<style>
    :root {
        --ink: #1e293b;
        --ink-mid: #334155;
        --slate: #64748b;
        --muted: #94a3b8;
        --border: #e2e8f0;
        --mist: #f8fafc;
        --white: #ffffff;
        --emerald: #059669;
        --emerald-d: #047857;
        --emerald-l: #d1fae5;
        --amber: #d97706;
        --amber-l: #fef3c7;
        --sky: #0284c7;
        --sky-l: #e0f2fe;
        --rose: #e11d48;
        --rose-l: #ffe4e6;
        --violet: #7c3aed;
        --violet-l: #ede9fe;
        --radius-md: 12px;
        --radius-lg: 20px;
        --shadow-sm: 0 1px 2px rgba(0,0,0,0.03), 0 4px 12px rgba(0,0,0,0.05);
        --shadow-md: 0 4px 12px rgba(0,0,0,0.05), 0 1px 2px rgba(0,0,0,0.03);
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: var(--ink);
        background: var(--mist);
    }

    /* Typography */
    .doc-page-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.75rem;
        font-weight: 600;
        color: var(--ink);
    }
    .doc-page-sub {
        font-size: 0.8rem;
        color: var(--muted);
    }

    /* Back button */
    .doc-back-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--slate);
        text-decoration: none;
        border: 1px solid var(--border);
        border-radius: 40px;
        padding: 6px 18px;
        background: var(--white);
        transition: all 0.2s ease;
    }
    .doc-back-btn:hover {
        background: var(--emerald-l);
        border-color: var(--emerald);
        color: var(--emerald);
    }

    /* Flash message */
    .flash-ok {
        background: var(--emerald-l);
        border-left: 3px solid var(--emerald);
        border-radius: var(--radius-md);
        padding: 12px 18px;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 12px;
        color: var(--emerald-d);
        font-size: 0.85rem;
    }

    /* Status Hero */
    .status-hero {
        background: var(--white);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        margin-bottom: 1.5rem;
        overflow: hidden;
    }
    .status-bar {
        height: 4px;
        background: var(--emerald);
    }
    .status-body {
        padding: 1.5rem;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }
    .status-ico-wrap {
        width: 48px;
        height: 48px;
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
    }
    .status-lbl {
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--muted);
    }
    .status-val {
        font-family: 'Playfair Display', serif;
        font-size: 1.3rem;
        font-weight: 600;
    }

    /* Meta clusters */
    .meta-cluster {
        display: flex;
        gap: 2rem;
        flex-wrap: wrap;
    }
    .meta-it {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .meta-lbl {
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        color: var(--muted);
    }
    .meta-val {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--ink);
    }

    /* Cards */
    .doc-card, .sidebar-card, .rec-card {
        background: var(--white);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        margin-bottom: 1.5rem;
        overflow: hidden;
    }
    .doc-card-hdr {
        padding: 1rem 1.25rem;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .doc-card-hdr h6 {
        font-family: 'Playfair Display', serif;
        font-size: 1rem;
        margin: 0;
    }
    .doc-card-body {
        padding: 1.25rem;
    }

    /* Patient avatar */
    .pat-avatar {
        width: 54px;
        height: 54px;
        background: var(--emerald);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 1rem;
    }

    /* Info grid */
    .info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-top: 1rem;
    }
    .info-tile {
        background: var(--mist);
        padding: 10px 14px;
        border-radius: var(--radius-md);
    }
    .notes-tile {
        grid-column: span 2;
    }

    /* Status update form */
    .step-hint, .warn-hint {
        padding: 12px;
        border-radius: var(--radius-md);
        font-size: 0.8rem;
        margin-bottom: 1rem;
    }
    .step-hint {
        background: var(--sky-l);
        border-left: 3px solid var(--sky);
        color: var(--sky);
    }
    .warn-hint {
        background: var(--amber-l);
        border-left: 3px solid var(--amber);
        color: var(--amber);
    }
    .doc-select-lg {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        font-size: 0.85rem;
    }
    .btn-update {
        background: var(--ink);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: var(--radius-md);
        font-weight: 600;
        transition: 0.2s;
    }
    .btn-update:hover {
        background: var(--emerald);
    }

    /* Timeline */
    .tl-item {
        display: flex;
        gap: 12px;
        padding: 14px 1.25rem;
        border-bottom: 1px solid var(--border);
    }
    .tl-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        margin-top: 4px;
    }
    .tl-dot.done { background: var(--emerald); }
    .tl-dot.active { background: var(--sky); box-shadow: 0 0 0 3px var(--sky-l); }
    .tl-dot.danger { background: var(--rose); }
    .tl-dot.purple { background: var(--violet); }
    .tl-lbl { font-weight: 600; font-size: 0.85rem; }
    .tl-sub { font-size: 0.7rem; color: var(--muted); }

    /* Responsive */
    @media (max-width: 768px) {
        .status-body {
            flex-direction: column;
            align-items: flex-start;
        }
        .info-grid {
            grid-template-columns: 1fr;
        }
        .notes-tile {
            grid-column: span 1;
        }
        .detail-grid {
            grid-template-columns: 1fr;
        }
    }
</style>