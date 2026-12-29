<style>
    :root {
        --bs-primary: #0284c7;
        --bs-primary-rgb: 2, 132, 199;
        --bs-link-color: #0284c7;
        --bs-link-hover-color: #0369a1;
        --cf-bg: #f4f9fd;
        --cf-sky-soft: #e0f2fe;
        --cf-sky-pale: #f0f9ff;
        --cf-sky-border: #bae6fd;
        --cf-card-border: #dbeafe;
        --cf-navy: #0c4a6e;
    }

    body.cf-body {
        background-color: var(--cf-bg);
        color: #1e293b;
    }

    .cf-navbar {
        background: linear-gradient(135deg, #e0f2fe 0%, #ffffff 100%);
        border-bottom: 1px solid var(--cf-sky-border);
    }

    .cf-navbar .navbar-brand {
        color: var(--cf-navy);
        font-size: 1.05rem;
        line-height: 1.2;
    }

    .cf-navbar .navbar-brand:hover,
    .cf-navbar .navbar-brand:focus {
        color: #0369a1;
    }

    .cf-navbar .nav-link {
        color: #0369a1;
        font-weight: 500;
        border-radius: 0.5rem;
        padding: 0.45rem 0.85rem;
    }

    .cf-navbar .nav-link:hover {
        background-color: rgba(2, 132, 199, 0.08);
        color: var(--cf-navy);
    }

    .cf-navbar .nav-link.active {
        background-color: var(--bs-primary);
        color: #ffffff;
    }

    .cf-brand-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        border-radius: 0.5rem;
        background-color: var(--bs-primary);
        color: #ffffff;
        flex-shrink: 0;
    }

    .cf-card {
        background-color: #ffffff;
        border: 1px solid var(--cf-card-border);
        border-radius: 0.75rem;
        box-shadow: 0 2px 10px rgba(2, 132, 199, 0.06);
    }

    .cf-card-header {
        background: linear-gradient(180deg, #f0f9ff 0%, #ffffff 100%);
        border-bottom: 1px solid var(--cf-card-border);
        color: var(--cf-navy);
    }

    .cf-stat-card {
        background: #ffffff;
        border: 1px solid var(--cf-card-border);
        border-top: 4px solid #38bdf8;
        border-radius: 0.75rem;
        box-shadow: 0 2px 10px rgba(2, 132, 199, 0.06);
    }

    .cf-stat-card.cf-stat-primary {
        border-top-color: #0284c7;
    }

    .cf-stat-card.cf-stat-info {
        border-top-color: #38bdf8;
    }

    .cf-stat-card.cf-stat-success {
        border-top-color: #0ea5e9;
    }

    .cf-stat-card.cf-stat-warning {
        border-top-color: #0369a1;
    }

    .cf-table thead th {
        background-color: var(--cf-sky-pale);
        color: var(--cf-navy);
        border-bottom: 1px solid var(--cf-sky-border);
        font-weight: 600;
        white-space: nowrap;
    }

    .cf-table tfoot td,
    .cf-table tfoot th {
        background-color: var(--cf-sky-pale);
        color: var(--cf-navy);
        font-weight: 600;
    }

    .btn-primary {
        background-color: #0284c7;
        border-color: #0284c7;
    }

    .btn-primary:hover,
    .btn-primary:focus {
        background-color: #0369a1;
        border-color: #0369a1;
    }

    .btn-outline-primary {
        color: #0284c7;
        border-color: #7dd3fc;
        background-color: #ffffff;
    }

    .btn-outline-primary:hover,
    .btn-outline-primary:focus {
        background-color: #0284c7;
        border-color: #0284c7;
        color: #ffffff;
    }

    .cf-header-hero {
        background: linear-gradient(135deg, #0284c7 0%, #38bdf8 100%);
        color: #ffffff;
    }

    @media (max-width: 575.98px) {
        .cf-navbar .navbar-brand {
            font-size: 0.95rem;
        }

        .cf-page-title {
            font-size: 1.25rem !important;
        }

        .cf-subtitle {
            font-size: 0.85rem;
        }

        .cf-stat-value {
            font-size: 1.3rem !important;
        }

        .cf-table {
            font-size: 0.85rem;
        }

        .cf-mobile-actions .btn {
            font-size: 0.85rem;
            padding: 0.375rem 0.65rem;
        }
    }
</style>
