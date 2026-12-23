<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'VoxLapor') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/skeleton.css') ?>">
    <style>
        @view-transition {
            navigation: auto;
        }

        ::view-transition-old(root) {
            animation: 220ms ease-out both page-fade-out;
        }

        ::view-transition-new(root) {
            animation: 220ms ease-out both page-fade-in;
        }

        @keyframes page-fade-out {
            to { opacity: 0; }
        }

        @keyframes page-fade-in {
            from { opacity: 0; }
        }

        html {
            scroll-behavior: smooth;
            scrollbar-width: none;
        }

        html::-webkit-scrollbar {
            display: none;
        }

        body {
            min-height: 100vh;
            -ms-overflow-style: none;
            background-color: #F0F4F8;
        }

        /* Wadah Utama Dark Glassmorphism */
    .glass-form-card {
        background: rgba(255, 255, 255, 0.0.1);
        backdrop-filter: blur(3px);
        -webkit-backdrop-filter: blur(4px);
        border: 3px solid rgba(255, 255, 255, 0.29);
        border-radius: 1.5rem;
        padding: 2rem;
        box-shadow: 0 12px 32px rgba(255, 128, 0, 0.1);
    }

    /* Lencana Nomor Bulat Oranye */
    .step-badge {
        width: 36px;
        height: 36px;
        background-color: #f59e0b;
        color: #ffffff;
        font-weight: 700;
        font-size: 1.1rem;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .step-title {
        color: #fbbf24;
        font-weight: 700;
        font-size: 1.35rem;
    }

    /* Input Group Kapsul Transparan */
    .glass-input-group {
        background: rgba(0, 0, 0, 0.25);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 50rem;
        /* Bentuk kapsul (pill) */
        padding: 0.2rem 1rem;
        display: flex;
        align-items: center;
        transition: all 0.2s ease;
    }

    .glass-input-group:focus-within {
        border-color: #fbbf24;
        background: rgba(0, 0, 0, 0.4);
        box-shadow: 0 0 0 0.2rem rgba(251, 191, 36, 0.2);
    }

    .glass-input-group i {
        color: rgba(255, 255, 255, 0.75);
        font-size: 1.1rem;
        margin-right: 0.6rem;
    }

    /* Menghilangkan background bawaan Bootstrap pada input & select */
    .glass-input-group .form-control,
    .glass-input-group .form-select {
        background-color: transparent !important;
        border: none !important;
        color: #ffffff !important;
        box-shadow: none !important;
        padding-left: 0;
    }

    .glass-input-group .form-control::placeholder {
        color: rgba(255, 255, 255, 0.65);
    }

    /* Warna opsi dropdown agar tetap terbaca saat dibuka */
    .glass-input-group .form-select option {
        background-color: #1f2937;
        color: #ffffff;
    }

    /* Mengubah ikon panah dropdown & kalender menjadi putih */
    .glass-input-group .form-select {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://w3.org' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23ffffff' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e") !important;
    }

    input[type="date"]::-webkit-calendar-picker-indicator {
        filter: invert(1);
        opacity: 0.8;
        cursor: pointer;
    }

    /* Menghilangkan kotak biru muda bawaan Chrome/Edge saat autofill */
    .glass-input-group .form-control:-webkit-autofill,
    .glass-input-group .form-control:-webkit-autofill:hover,
    .glass-input-group .form-control:-webkit-autofill:focus,
    .glass-input-group .form-control:-webkit-autofill:active {
        -webkit-text-fill-color: #ffffff !important;
        -webkit-box-shadow: 0 0 0 1000px transparent inset !important;
        box-shadow: 0 0 0 1000px transparent inset !important;
        transition: background-color 9999s ease-in-out 0s;
    }

    /* Menjaga input readonly atau disabled tetap transparan (tidak abu-abu/putih) */
    .glass-input-group .form-control[readonly],
    .glass-input-group .form-control:disabled {
        background-color: transparent !important;
        color: #ffffff !important;
        opacity: 0.9;
    }

    .glass-textarea-group {
        background: rgba(0, 0, 0, 0.25);
        border: 1px solid rgba(255, 255, 255, 0.28);
        border-radius: 1.25rem;
        /* Sudut melengkung lembut untuk kotak besar */
        padding: 0.75rem 1rem;
        display: flex;
        align-items: flex-start;
        transition: all 0.2s ease;
    }

    .glass-textarea-group:focus-within {
        border-color: #fbbf24;
        background: rgba(0, 0, 0, 0.4);
        box-shadow: 0 0 0 0.2rem rgba(251, 191, 36, 0.2);
    }

    .glass-textarea-group i {
        color: rgba(255, 255, 255, 0.75);
        font-size: 1.1rem;
        margin-right: 0.65rem;
        margin-top: 0.2rem;
    }

    .glass-textarea-group .form-control {
        background-color: transparent !important;
        border: none !important;
        color: #ffffff !important;
        box-shadow: none !important;
        padding: 0;
        resize: vertical;
    }

    .glass-textarea-group .form-control::placeholder {
        color: rgba(255, 255, 255, 0.65);
    }

    /* Styling Radio Button Tingkat Prioritas */
    .glass-radio .form-check-input {
        background-color: rgba(255, 255, 255, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.45);
        cursor: pointer;
    }

    .glass-radio .form-check-input:checked {
        background-color: #f59e0b;
        border-color: #f59e0b;
        box-shadow: 0 0 8px rgba(245, 158, 11, 0.6);
    }

    .glass-radio .form-check-label {
        color: #ffffff;
        cursor: pointer;
    }

    /* Kotak Upload Foto (Dashed Glass Dropzone) */
    .glass-upload-box {
        background: rgba(0, 0, 0, 0.25);
        border: 2px dashed rgba(255, 255, 255, 0.35);
        border-radius: 1.25rem;
        transition: all 0.2s ease;
    }

    .glass-upload-box:hover {
        border-color: #fbbf24;
        background: rgba(0, 0, 0, 0.35);
    }

    /* Input File Transparan */
    .glass-file-input {
        background: rgba(255, 255, 255, 0.1) !important;
        border: 1px solid rgba(255, 255, 255, 0.25) !important;
        color: #ffffff !important;
        border-radius: 50rem;
    }

    .glass-file-input::file-selector-button {
        background-color: #f59e0b;
        color: #ffffff;
        border: none;
        padding: 0.45rem 1.1rem;
        margin-right: 0.85rem;
        border-radius: 50rem;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.2s ease;
    }

    .glass-file-input::file-selector-button:hover {
        background-color: #d97706;
    }

    .glass-signature-wrapper {
        background: rgba(255, 255, 255, 0.1);
        /* Tetap terang agar goresan tinta hitam jelas & hasil export PNG bersih */
        border: 2px dashed rgba(255, 255, 255, 0.45);
        border-radius: 1.25rem;
        padding: 0.5rem;
        overflow: hidden;
    }

    .glass-signature-wrapper canvas {
        width: 100%;
        height: auto;
        display: block;
        cursor: crosshair;
        border-radius: 0.85rem;
    }

    /* Tombol Hapus Tanda Tangan Gaya Kaca */
    .btn-glass-clear {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.35);
        color: #ffffff;
        border-radius: 50rem;
        padding: 0.4rem 1.1rem;
        transition: all 0.2s ease;
    }

    .btn-glass-clear:hover {
        background: rgba(239, 68, 68, 0.85);
        border-color: rgba(239, 68, 68, 0.9);
        color: #ffffff;
    }

    .glass-icon-box {
        width: 100px;
        height: 100px;
        min-width: 72px;
        background: rgba(255, 255, 255, 0.14);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1.5px solid rgba(255, 255, 255, 0.35);
        border-radius: 1.15rem;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
    }

    .glass-icon-box i {
        font-size: 4.50rem;
        color: #ffffff;
        transform: rotate(-15deg);
        /* Sedikit miring dinamis seperti ikon megafon di gambar */
    }

    /* Supaya dropdown yang terbuka tidak terpotong oleh kartu kaca di bawahnya */
    .glass-form-card {
        position: relative;
        z-index: 1;
    }

    .glass-form-card:focus-within {
        z-index: 20;
    }

    /* Menu Dropdown Kaca Buram */
    .glass-dropdown-menu {
        background: rgba(22, 24, 30, 0.82) !important;
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border: 1px solid rgba(255, 255, 255, 0.25) !important;
        border-radius: 1.25rem !important;
        padding: 0.5rem !important;
        box-shadow: 0 16px 36px rgba(0, 0, 0, 0.55);
        max-height: 250px;
        overflow-y: auto;
        width: 100%;
        z-index: 1050;
    }

    /* Scrollbar tipis agar rapi */
    .glass-dropdown-menu::-webkit-scrollbar {
        width: 6px;
    }

    .glass-dropdown-menu::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.25);
        border-radius: 10px;
    }

    /* Item Pilihan di Dalam Dropdown */
    .glass-dropdown-menu .dropdown-item {
        color: #f3f4f6;
        border-radius: 0.85rem;
        padding: 0.55rem 1rem;
        font-size: 0.95rem;
        margin-bottom: 2px;
        transition: all 0.15s ease;
    }

    .glass-dropdown-menu .dropdown-item.active {
        background-color: #FC9406 !important;
        color: #ffffff !important;
        font-weight: 600;
    }


    .glass-dropdown-menu .dropdown-item:hover,
    .glass-dropdown-menu .dropdown-item:focus {
        background: rgba(252, 148, 6, 0.22);
        color: #fbbf24;
    }

    .glass-dropdown-menu .dropdown-item.active {
        background: #FC9406;
        color: #ffffff;
        font-weight: 600;
    }

    /* 1. Tombol Utama (Aksen Oranye Glowing) */
    .btn-glass-primary {
        background: linear-gradient(90deg, #FBBF49 0%, #FC8A00 100%);
        border: 1.5px solid rgba(255, 255, 255, 0.55);
        color: #ffffff;
        font-weight: 600;
        border-radius: 50rem;
        box-shadow: 0 6px 20px rgba(252, 138, 0, 0.35);
        transition: all 0.25s ease;
    }

    .btn-glass-primary:hover,
    .btn-glass-primary:focus {
        background: linear-gradient(90deg, #f5b027 0%, #e07b00 100%);
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(252, 138, 0, 0.55);
    }

    .btn-glass-primary i {
        transform: rotate(-12deg);
        font-size: 1.15rem;
    }

    .btn-glass-primary:active {
        transform: translateY(0);
    }

    /* 2. Tombol Sekunder (Kaca Transparan / Kembali) */
    .btn-glass-secondary {
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: #ffffff;
        font-weight: 500;
        border-radius: 50rem;
        padding: 0.7rem 1.75rem;
        transition: all 0.25s ease;
    }

    .btn-glass-secondary:hover,
    .btn-glass-secondary:focus {
        background: rgba(255, 255, 255, 0.22);
        border-color: rgba(255, 255, 255, 0.6);
        color: #ffffff;
        transform: translateY(-2px);
    }

    /* 3. Tombol Reset / Bahaya (Kaca Merah Lembut) */
    .btn-glass-danger {
        background: rgba(239, 68, 68, 0.15);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(239, 68, 68, 0.4);
        color: #fca5a5;
        font-weight: 500;
        border-radius: 50rem;
        padding: 0.7rem 1.75rem;
        transition: all 0.25s ease;
    }

    .btn-glass-danger:hover {
        background: rgba(239, 68, 68, 0.85);
        border-color: #ef4444;
        color: #ffffff;
        transform: translateY(-2px);
    }

    /* 1. Dark Glass Card (Sesuai tema formulir gelapmu saat ini) */
    .glass-card {
        background: rgba(25, 25, 25, 0.1);
        backdrop-filter: blur(7px);
        -webkit-backdrop-filter: blur(6px);
        border: 3px solid rgba(255, 255, 255, 0.29);
        border-radius: 1.5rem;
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.35);
        color: #ffffff;
    }

    .glass-card-orange {
        background: rgba(25, 25, 25, 0.1);
        backdrop-filter: blur(7px);
        -webkit-backdrop-filter: blur(6px);
        border: 3px solid rgba(255, 162, 0, 0.85);
        border-radius: 1.5rem;
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.35);
        color: #ffffff;
    }

    /* 2. Light Glass Card (Opsional: jika ingin versi kaca terang) */
    .glass-card-light {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 3px solid rgba(255, 255, 255, 0.29);
        border-radius: 1.5rem;
        box-shadow: 0 8px 32px rgba(19, 4, 227, 0.1);
        color: #1f2937;
    }

        /* sambutan css */
        .sambutan-hero {
            position: relative;
            isolation: isolate;
            background-image:
                linear-gradient(rgba(50, 49, 49, 0.84)),
                url("<?= base_url('assets/bg-gedung.jpg') ?>");
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 105vh;
            overflow: hidden;
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed, fixed;
        }

        /* content 2 css */
        #content-2 {
            position: relative;
            margin-top: -2rem;
        }

        #content-2 .content-deskripsi {
            text-align: justify;
        }

        .content-illustration {
            width: 75%;
            height: 45rem;
            object-fit: contain;
            border-radius: 1rem;
        }

        #Polban {
            width: clamp(10rem, 28vh, 18rem);
            height: auto;
            max-height: 32vh;
            padding-bottom: 0 !important;
            object-fit: contain;
        }

    @media (max-width: 991.98px) {
        .sambutan-hero #Polban {
            width: clamp(8rem, 26vw, 14rem);
            height: auto;
            max-height: 30vh;
            padding-bottom: 0 !important;
            object-fit: contain;
        }

        #content-2 .row {
            padding: 1.5rem !important;
        }

        #content-2 h1 {
            font-size: clamp(1.5rem, 4vw, 2rem);
        }

        #content-2 .content-deskripsi {
            font-size: 0.95rem;
            line-height: 1.55;
        }

        #content-2 .content-illustration {
            display: block;
            width: min(100%, 32rem);
            height: auto;
            max-height: 55vh;
            margin-inline: auto;
        }
    }

    @media (max-width: 575.98px) {
        #content-2 .row {
            --bs-gutter-y: 2rem;
            padding: 1.75rem 1.25rem !important;
        }

        #content-2 h1 {
            margin-bottom: 1.25rem;
            font-size: clamp(1.15rem, 5vw, 1.45rem);
            line-height: 1.35;
        }

        #content-2 .content-deskripsi {
            font-size: 0.82rem;
            line-height: 1.65;
        }

        #content-2 .content-deskripsi + .content-deskripsi {
            margin-top: 1rem;
        }
    }

    @media (max-width: 767.98px) {
        .sambutan-hero {
            min-height: 95vh;
            min-height: 95svh;
            padding-block: clamp(2rem, 6vh, 4rem);
        }

        .sambutan-hero #Polban {
            width: clamp(8rem, 38vw, 11rem);
            max-height: 30vh;
            max-height: 30svh;
        }

        .sambutan-hero h1 {
            font-size: clamp(1.65rem, 7vw, 2.25rem);
        }

        .sambutan-hero h4 {
            font-size: clamp(1rem, 4.5vw, 1.3rem);
        }

        .sambutan-hero .lead {
            max-width: 38rem;
            margin-inline: auto;
            font-size: clamp(0.95rem, 3.8vw, 1.1rem);
        }
    }

    @media (max-width: 380px) {
        .sambutan-hero {
            padding-inline: 0.5rem;
        }
    }

    @media (max-height: 500px) and (orientation: landscape) {
        .sambutan-hero {
            min-height: 100vh;
            min-height: 100svh;
            padding-block: 1.5rem;
        }

        .sambutan-hero #Polban {
            width: clamp(6rem, 20vw, 9rem);
            max-height: 22vh;
            max-height: 22svh;
        }
    }
    
    /* user css */
    .user-dashboard {
        background-color: #F4F7FB;
        position: relative;
        z-index: 1;
        margin-top: -2rem;
    }

    .user-dashboard .btn-primary {
        --bs-btn-bg: #1304E3;
        --bs-btn-border-color: #1304E3;
        --bs-btn-hover-bg: #1003bd;
        --bs-btn-hover-border-color: #1003bd;
        --bs-btn-active-bg: #0e03a8;
        --bs-btn-active-border-color: #0e03a8;
        --bs-btn-focus-shadow-rgb: 19, 4, 227;
    }

    .user-dashboard-shell {
        max-width: 1140px;
    }


    .dashboard-overview {
        border-radius: 1rem;
        --dashboard-illustration-max-width: 28rem;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
    }

    .dashboard-overview .img-lapor {
        display: block;
        width: 100%;
        max-width: var(--dashboard-illustration-max-width);
        height: auto;
        margin-inline: auto;
    }

    .dashboard-filter-button {
        min-width: 92px;
    }


    .dashboard-filter-button {
        min-width: clamp(30px, 17vw, 92px);
        padding-inline: 0.5rem;
        font-size: clamp(0.72rem, 2.7vw, 0.875rem);
    }

    .dashboard-history-table {
        font-size: clamp(0.72rem, 2.7vw, 0.875rem);
    }

    .dashboard-history-table tbody {
        display: block;
        padding: 0.5rem;
    }

    .dashboard-history-table tbody tr[data-report-row] {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        gap: 0.65rem 0.75rem;
        margin-bottom: 0.75rem;
        padding: 1rem;
        border: 1px solid #334155;
        border-radius: 0.875rem;
        background-color: #1e293b;
        color: #fff;
    }

    .dashboard-history-table tbody tr[data-report-row] td {
        display: block;
        width: auto !important;
        min-width: 0;
        padding: 0;
        border: 0;
        background: transparent;
        color: inherit;
        box-shadow: none;
        overflow-wrap: anywhere;
    }

    .dashboard-history-table tbody tr[data-report-row] td:nth-child(1) {
        grid-column: 1;
        grid-row: 3;
        align-self: center;
        color: #cbd5e1;
        font-size: 0.75rem;
    }

    .dashboard-history-table tbody tr[data-report-row] td:nth-child(2) {
        grid-column: 1;
        grid-row: 1;
    }

    .dashboard-history-table .dashboard-history-number {
        color: #cbd5e1;
        font-size: 0.75rem;
    }

    .dashboard-history-table .dashboard-history-object {
        display: block;
        margin-top: 0.15rem;
        font-size: 1rem !important;
        line-height: 1.35;
    }

    .dashboard-history-table .dashboard-history-priority {
        display: inline-block;
        margin-top: 0.5rem;
        padding: 0.2rem 0.55rem;
        border-radius: 999px;
        background-color: #334155;
        font-size: 0.75rem;
    }

    /*
    .dashboard-history-table .dashboard-history-job,
    .dashboard-history-table .dashboard-history-description,
    */
    .dashboard-history-table .dashboard-history-reporter {
        display: none;
    }

    .dashboard-history-table tbody tr[data-report-row] td:nth-child(3) {
        grid-column: 1 / -1;
        grid-row: 2;
        color: #e2e8f0;
        font-size: 0.875rem;
    }

    .dashboard-history-table tbody tr[data-report-row] td:nth-child(4) {
        grid-column: 2;
        grid-row: 1;
        justify-self: end;
    }

    .dashboard-history-table tbody tr[data-report-row] td:nth-child(4) .badge {
        font-size: 0.7rem;
        white-space: nowrap;
    }

    .dashboard-history-table tbody tr[data-report-row] td:nth-child(5) {
        grid-column: 2;
        grid-row: 3;
        justify-self: end;
    }

    .dashboard-history-table tbody tr[data-report-row] td:nth-child(5) .btn {
        padding: 0.3rem 0.7rem !important;
        font-size: 0.75rem;
        white-space: nowrap;
    }

    .dashboard-history-table tbody tr[data-report-empty] {
        display: block;
    }

    .dashboard-history-table tbody tr[data-report-empty] td {
        display: block;
        width: auto;
    }

    @media (min-width: 768px) {
        .dashboard-history-table tbody {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.75rem;
        }

        .dashboard-history-table tbody tr[data-report-row] {
            margin-bottom: 0;
        }

        .dashboard-history-table tbody tr[data-report-empty] {
            grid-column: 1 / -1;
        }
    }

    /* petuas css */
    :root {
            --primary: #1428b8;
            --primary-dark: #0b1978;
            --bg-page: #f4f6fb;
            --bg-soft: #eef2ff;
            --border: #d5def2;
            --text: #1e293b;
            --muted: #64748b;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            font-family: system-ui, -apple-system, sans-serif;
        }

        body {
            margin: 0;
            background: var(--bg-page);
            color: var(--text);
            overflow-x: hidden;
        }

        /* Tidak dipakai oleh view yang menggunakan layout ini. */
        /*
        .server-bar {
            background: #07124d;
            color: #e2e8f0;
            font-size: 0.78rem;
            padding: 6px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }
        */

        /* Filter bar ini hanya ada pada view standalone yang memiliki CSS sendiri. */
        /*
        .filter-bar {
            background: #07124d;
            color: #e2e8f0;
            font-size: 0.78rem;
            padding: 6px 28px;
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .filter-link {
            text-decoration: none;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 600;
            border: 1px solid var(--primary);
            color: var(--primary);
            background: #fff;
        }
        */

        /* Navbar lama dan turunannya tidak dipakai oleh RoleSidebar. */
        /*
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            background: #fff;
            padding: 12px 28px;
            border-bottom: 1px solid var(--border);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 800;
            color: var(--primary-dark);
        }

        .nav-links {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px 22px;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--primary);
            font-weight: 600;
            font-size: 0.92rem;
        }

        .nav-links a.logout {
            color: #b91c1c;
        }
        */

        /* Tidak ada view layout utama yang memakai class .hero lama ini. */
        /*
        .hero {
            background: linear-gradient(rgba(15, 23, 82, 0.78), rgba(15, 23, 82, 0.78)), #1e3a8a;
            color: #fff;
            text-align: center;
            padding: 40px 16px;
        }

        .hero h1 {
            margin: 0 0 8px;
            font-size: clamp(1.5rem, 4vw, 2rem);
        }

        .hero .tagline {
            color: #fbbf24;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .hero p {
            margin: 0 auto;
            max-width: 640px;
            font-size: 0.95rem;
            opacity: 0.92;
        }
        */

        /* Digantikan oleh heading dan komponen dashboard yang aktif. */
        /*
        .page-title {
            text-align: center;
            margin: 28px 16px 20px;
        }

        .page-title h2 {
            margin: 0 0 4px;
            color: var(--primary-dark);
            font-size: clamp(1.25rem, 3.5vw, 1.5rem);
        }

        .page-title p {
            margin: 0;
            color: var(--muted);
            font-size: 0.9rem;
        }
        */

        .container {
            max-width: 1120px;
        }

        .panel {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 20px;
            margin-bottom: 24px;
            box-shadow: 0 4px 16px rgba(15, 23, 82, 0.04);
        }

        .panel-heading {
            margin: 0 0 14px;
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--primary-dark);
        }

        .search-wrap {
            margin-bottom: 16px;
        }

        .search-input {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 0.92rem;
            background: #f8faff;
        }

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .stat-card {
            border-radius: 10px;
            padding: 18px 20px;
            color: #fff;
            text-decoration: none;
            display: block;
            transition: transform 0.15s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
        }

        .stat-num {
            font-size: clamp(1.45rem, 3vw, 1.8rem);
            font-weight: 800;
            line-height: 1.1;
        }

        .stat-lbl {
            font-size: 0.88rem;
            opacity: 0.95;
            margin-top: 6px;
        }

        .c-navy {
            background: #0d217d;
        }

        .c-orange {
            background: #f59e0b;
        }

        .c-red {
            background: #b91c1c;
        }

        .c-purple {
            background: #6d28d9;
        }

        .c-blue {
            background: #1d4ed8;
        }

        .c-green {
            background: #2e7d5b;
        }

        /* Komponen tabel lama tidak memiliki markup pada view aktif. */
        /*
        .table-card {
            padding: 0;
            overflow: hidden;
        }

        .table-header-bar {
            background: var(--primary);
            color: #fff;
            padding: 14px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .table-header-bar h3 {
            margin: 0;
            font-size: 1.05rem;
        }

        .btn-print {
            background: #fff;
            color: var(--primary-dark);
            border: none;
            border-radius: 6px;
            padding: 6px 12px;
            font-weight: 700;
            font-size: 0.8rem;
            cursor: pointer;
        }
        */

        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        /* Tabel laporan aktif menggunakan .dashboard-history-table atau .daftar-table. */
        /*
        table.data-table {
            width: 100%;
            min-width: 600px;
            border-collapse: collapse;
            font-size: 0.9rem;
        }

        table.data-table thead th {
            background: var(--primary-dark);
            color: #fff;
            text-align: left;
            padding: 11px 16px;
            font-weight: 600;
            white-space: nowrap;
        }

        table.data-table tbody tr {
            background: var(--primary);
            color: #fff;
            border-bottom: 1px solid rgba(255, 255, 255, 0.16);
        }

        table.data-table tbody td {
            padding: 12px 16px;
            vertical-align: middle;
        }
        */

        /* Aksi ini berasal dari markup tabel lama yang sudah tidak digunakan. */
        /*
        .action-links {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }

        .action-btn {
            background: none;
            border: none;
            color: #fff;
            font-weight: 700;
            font-size: 0.82rem;
            cursor: pointer;
            text-decoration: underline;
            padding: 0;
        }
        */

        /*
        .table-footer {
            padding: 12px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            background: #fff;
            font-size: 0.88rem;
        }

        .more-link {
            color: var(--primary-dark);
            font-weight: 700;
            text-decoration: none;
        }
        */

        .loc-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.5fr) minmax(0, 1fr);
            gap: 18px;
            align-items: start;
        }

        .map-box {
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
            background: #eef2ff;
            min-height: 290px;
            position: relative;
            z-index: 1;
        }

        #petaKampus {
            width: 100%;
            height: 290px;
        }

        .label-gedung-peta {
            background: var(--primary-dark);
            color: #fff;
            border: 1px solid #fff;
            border-radius: 6px;
            padding: 2px 8px;
            font-size: 0.72rem;
            font-weight: 700;
            box-shadow: 0 2px 8px rgba(11, 25, 120, 0.35);
            white-space: nowrap;
        }

        .label-gedung-peta.aktif {
            background: #d97706;
            color: #fff;
        }

        .label-gedung-peta::before {
            display: none;
        }

        .building-card {
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
            background: #fff;
        }

        .building-head {
            background: var(--primary);
            color: #fff;
            padding: 10px 14px;
            font-weight: 700;
            font-size: 0.9rem;
        }

        .building-body {
            padding: 14px;
        }

        .building-select {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid var(--border);
            border-radius: 6px;
            margin-bottom: 12px;
            font-size: 0.88rem;
            background: #fff;
        }

        .building-photo {
            width: 100%;
            height: 125px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 10px;
            display: block;
            background: #eef2ff;
        }

        .building-name {
            margin: 0 0 8px;
            color: var(--primary-dark);
            font-size: 1rem;
        }

        .building-meta {
            font-size: 0.82rem;
            color: var(--muted);
            line-height: 1.6;
        }

        .coord-note {
            margin-top: 8px;
            font-size: 0.76rem;
            color: var(--primary-dark);
            background: var(--bg-soft);
            padding: 6px 8px;
            border-radius: 6px;
            word-break: break-all;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.3fr) minmax(0, 1fr);
            gap: 18px;
        }

        .bars-wrap {
            display: flex;
            align-items: flex-end;
            justify-content: space-around;
            height: 180px;
            padding: 16px 12px 8px;
            border-bottom: 1px solid var(--border);
            gap: 8px;
        }

        .bar-col {
            display: flex;
            flex-direction: column;
            align-items: center;
            flex: 1;
            max-width: 56px;
            height: 100%;
            justify-content: flex-end;
        }

        .bar-fill {
            width: 32px;
            max-width: 100%;
            background: var(--primary);
            border-radius: 6px 6px 0 0;
            min-height: 8px;
            transition: height 0.25s ease;
        }

        .bar-lbl {
            font-size: 0.78rem;
            color: var(--muted);
            margin-top: 6px;
        }

        .months-head {
            background: var(--primary-dark);
            color: #fff;
            padding: 10px 14px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .year-badge {
            background: #fff;
            color: var(--primary-dark);
            padding: 2px 10px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 0.8rem;
        }

        .month-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 8px;
        }

        .month-btn {
            border: 1px solid var(--border);
            background: #fff;
            color: var(--primary-dark);
            border-radius: 6px;
            padding: 7px 6px;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
        }

        .month-btn.active {
            background: var(--primary);
            color: #fff;
            border-color: var(--primary);
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 8px 0;
            border-bottom: 1px solid var(--border);
            font-size: 0.88rem;
        }

        .detail-label {
            color: var(--muted);
            font-weight: 600;
        }

        .detail-val {
            color: var(--text);
            font-weight: 700;
            text-align: right;
        }

        #area-print-satuan {
            display: none;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 24px;
        }

        .print-satuan-head {
            background: var(--primary);
            color: #fff;
            padding: 16px 20px;
        }

        .print-satuan-head h3 {
            margin: 0 0 4px;
            font-size: 1.15rem;
        }

        .print-satuan-head p {
            margin: 0;
            font-size: 0.85rem;
            opacity: 0.92;
        }

        .print-satuan-body {
            padding: 20px;
        }

        .print-meta-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px 20px;
            margin-bottom: 16px;
            font-size: 0.9rem;
        }

        .print-item-lbl {
            font-size: 0.78rem;
            color: var(--muted);
            font-weight: 600;
        }

        .print-item-val {
            font-weight: 700;
            color: var(--text);
            margin-top: 2px;
        }

        .print-uraian-box {
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 12px 14px;
            background: #f8faff;
            font-size: 0.9rem;
        }

        @media (max-width: 820px) {
            .stat-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .loc-grid,
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 520px) {
            .stat-grid {
                grid-template-columns: 1fr;
            }

            /*
            .server-bar,
            .topbar {
                padding: 10px 16px;
            }

            .topbar {
                flex-direction: column;
                gap: 10px;
            }
            */

            .month-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .print-meta-grid {
                grid-template-columns: 1fr;
            }
        }

        @media print {
            body {
                background: #fff;
            }

            /*
            .server-bar,
            .topbar,
            .hero,
            .page-title,
            .btn-print,
            .table-footer,
            */
            .search-wrap,
            .coord-note,
            dialog {
                display: none !important;
            }

            body.print-satuan main.container>section:not(#area-print-satuan) {
                display: none !important;
            }

            body.print-satuan #area-print-satuan {
                display: block !important;
                box-shadow: none;
            }
        }

    </style>
    <?= $this->renderSection('styles') ?>
</head>

<body>
    <?php if (empty($hideNavbar)): ?>
        <?php
        helper('auth');
        $navbarRole = 'public';

        if (logged_in()) {
            if (in_groups('admin')) {
                $navbarRole = 'admin';
            } elseif (in_groups('petugas')) {
                $navbarRole = 'petugas';
            } elseif (in_groups('user')) {
                $navbarRole = 'user';
            }
        }
        ?>
        <?= view('layout/RoleSidebar', ['roleSidebar' => $navbarRole]) ?>
    <?php endif ?>

    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <?php if (empty($hideFooter)): ?>
        <?= $this->include('layout/footer') ?>
    <?php endif ?>
    <script src="<?= base_url('assets/js/app.js') ?>" defer></script>
</body>

</html>