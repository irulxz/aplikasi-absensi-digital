<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Absensi Digital</title>

    <style>
        :root {
            --navy: #0f172a;
            --navy-light: #1e293b;
            --blue: #4f46e5;
            --blue-hover: #4338ca;
            --blue-light: #eef2ff;
            --bg: #f1f5f9;
            --text: #0f172a;
            --muted: #64748b;
            --border: #e2e8f0;
            --white: #ffffff;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
            font-size: 14px;
        }

        a {
            color: inherit;
        }

        .app-header {
            min-height: 76px;
            padding: 0 30px;
            background: var(--white);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 20px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .brand-mark {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            color: white;
            display: grid;
            place-items: center;
            box-shadow: 0 4px 12px rgba(79, 70, 229, .28);
        }

        .brand-mark svg {
            width: 20px;
            height: 20px;
            display: block;
        }

        .brand small {
            display: block;
            margin-top: 3px;
            color: var(--muted);
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: var(--blue-light);
            color: #4f46e5;
            font-weight: 800;
            font-size: 15px;
        }

        .user-details strong {
            display: block;
            font-size: 13px;
        }

        .user-details span {
            display: block;
            margin-top: 4px;
            color: var(--muted);
            font-size: 12px;
        }

        .logout-button {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 13px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: white;
            color: #475569;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .logout-button:hover {
            background: #fff1f2;
            color: #be123c;
            border-color: #fecdd3;
        }

        .app-layout {
            display: flex;
            min-height: calc(100vh - 76px);
        }

        .sidebar {
            width: 258px;
            flex-shrink: 0;
            padding: 27px 17px;
            background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
            color: white;
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(255, 255, 255, .06);
        }

        .sidebar-heading {
            padding: 0 13px;
            margin: 0 0 15px;
            color: #9aabc3;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .sidebar nav {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 14px;
            border-radius: 10px;
            color: #c7d2e3;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: background .2s, color .2s;
        }

        .menu-icon {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .menu-icon svg {
            width: 18px;
            height: 18px;
            display: block;
        }

        .menu-link:hover {
            background: rgba(255, 255, 255, .08);
            color: white;
        }

        .menu-link.active {
            background: linear-gradient(90deg, #4f46e5, #6366f1);
            color: white;
            box-shadow: 0 5px 14px rgba(79, 70, 229, .32);
        }

        .sidebar-bottom {
            margin-top: auto;
            padding: 20px 12px 0;
        }

        .sidebar-note {
            padding: 15px;
            border: 1px solid #34445d;
            border-radius: 12px;
            color: #d5deeb;
            font-size: 12px;
            line-height: 1.7;
        }

        .sidebar-note strong {
            display: block;
            margin-bottom: 5px;
            color: white;
        }

        .main-area {
            flex: 1;
            min-width: 0;
            padding: 30px;
        }

        .page-top {
            margin-bottom: 25px;
        }

        .breadcrumb {
            margin-bottom: 8px;
            color: var(--muted);
            font-size: 12px;
        }

        .page-heading {
            margin: 0;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -.6px;
            color: #172033;
        }

        .welcome-card {
            position: relative;
            overflow: hidden;
            padding: 30px;
            margin-bottom: 25px;
            border-radius: 16px;
            background: linear-gradient(125deg, #1e1b4b 0%, #312e81 48%, #4f46e5 100%);
            color: white;
            box-shadow: 0 8px 24px rgba(49, 46, 129, .18);
        }

        .welcome-card h2 {
            margin: 0 0 10px;
            font-size: 25px;
        }

        .welcome-card p {
            max-width: 650px;
            margin: 0;
            color: #e5edff;
            line-height: 1.8;
        }

        .section-title {
            margin: 0 0 17px;
            font-size: 18px;
            font-weight: 750;
        }

        .card-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        
        .content-card {
            min-width: 0;
            min-height: 180px;
            padding: 24px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, .025);

            display: flex;
            flex-direction: column;

            transition:
                box-shadow .2s ease,
                border-color .2s ease,
                transform .2s ease;
        }

        .content-card:hover {
            border-color: #d5e3fa;
            box-shadow: 0 8px 22px rgba(15, 23, 42, .07);
            transform: translateY(-2px);
        }

        .card-heading {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
        }

        .card-heading h3 {
            margin: 0;
            font-size: 16px;
            line-height: 1.5;
        }

        .card-icon {
            flex-shrink: 0;
            font-size: 20px;
        }

        .content-card p {
            margin: 0 0 16px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        .card-action {
            margin-top: auto;
            padding-top: 4px;
        }

        .card-action .primary-button {
            max-width: 100%;
        }

        .feature-note {
            margin-top: auto !important;
            padding: 10px 12px;
            border-radius: 8px;
            background: #f5f7fb;
            font-size: 12px !important;
        }

        .status-dot {
            display: inline-block;
            width: 8px;
            height: 8px;
            margin-right: 6px;
            border-radius: 50%;
            background: #94a3b8;
        }


        .content-card h3 {
            margin: 0 0 10px;
            font-size: 17px;
        }

        .content-card p {
            margin: 0 0 18px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        .primary-button,
        .secondary-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 11px 16px;
            border: 0;
            border-radius: 9px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .primary-button {
            background: var(--blue);
            color: white;
        }

        .primary-button:hover {
            background: var(--blue-hover);
        }

        .secondary-button {
            background: #edf1f7;
            color: #475569;
        }

        .secondary-button:hover {
            background: #dfe7f1;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            padding: 21px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, .025);
        }

        .stat-card .stat-label {
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
        }

        .stat-card .stat-value {
            margin-top: 12px;
            font-size: 28px;
            font-weight: 800;
            color: #172033;
        }

        .stat-card .stat-icon {
            margin-top: 12px;
            font-size: 22px;
        }

        .table-card {
            overflow: hidden;
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            white-space: nowrap;
        }

        th, td {
            padding: 15px 18px;
            border-bottom: 1px solid var(--border);
            text-align: left;
            font-size: 13px;
        }

        th {
            background: #f8fafc;
            color: #64748b;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        tbody tr:hover {
            background: #f8fbff;
        }

        .footer {
            padding: 25px 0 5px;
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
        }

        @media (max-width: 1100px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .sidebar {
                width: 225px;
            }

            .main-area {
                padding: 24px;
            }
        }

        @media (max-width: 760px) {
            .app-header {
                min-height: 68px;
                padding: 12px 16px;
                flex-wrap: wrap;
            }

            .brand {
                font-size: 17px;
            }

            .brand-mark {
                width: 36px;
                height: 36px;
            }

            .header-right {
                gap: 10px;
            }

            .user-details strong {
                max-width: 130px;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            .app-layout {
                display: block;
            }

            .sidebar {
                width: 100%;
                padding: 16px 12px;
            }

            .sidebar-heading {
                margin-bottom: 10px;
            }

            .sidebar nav {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 4px;
            }

            .menu-link {
                margin: 0;
                padding: 11px 9px;
                gap: 8px;
                font-size: 12px;
            }

            .sidebar-bottom {
                display: none;
            }

            .main-area {
                padding: 22px 16px;
            }

            .page-heading {
                font-size: 23px;
            }

            .welcome-card {
                padding: 23px;
            }

            .welcome-card h2 {
                font-size: 21px;
            }

            .card-grid {
                grid-template-columns: 1fr;
                gap: 14px;
            }
        }

        @media (max-width: 420px) {
            .brand small {
                font-size: 10px;
            }

            .user-profile {
                gap: 7px;
            }

            .avatar {
                width: 34px;
                height: 34px;
                font-size: 13px;
            }

            .user-details span {
                font-size: 11px;
            }

            .logout-button {
                padding: 9px 10px;
                font-size: 12px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .sidebar nav {
                grid-template-columns: 1fr;
            }
        }
        /* Optimasi tampilan kompak khusus role Admin agar tidak memanjang ke bawah */
        body.role-admin .app-header {
            min-height: 60px;
            padding: 0 24px;
        }

        body.role-admin .brand {
            font-size: 18px;
        }

        body.role-admin .brand-mark {
            width: 36px;
            height: 36px;
            font-size: 18px;
        }

        body.role-admin .app-layout {
            height: calc(100vh - 60px);
            min-height: 0;
        }

        body.role-admin .sidebar {
            width: 240px;
            padding: 18px 14px;
            overflow-y: auto;
        }

        body.role-admin .sidebar-heading {
            margin-bottom: 10px;
        }

        body.role-admin .menu-link {
            padding: 10px 12px;
            gap: 11px;
        }

        body.role-admin .sidebar-bottom {
            padding: 14px 8px 0;
        }

        body.role-admin .sidebar-note {
            padding: 12px;
            line-height: 1.5;
        }

        body.role-admin .main-area {
            padding: 18px 24px;
            overflow-y: auto;
        }

        body.role-admin .page-top {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            padding: 15px 20px 15px 24px;
            margin-bottom: 16px;
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(15, 23, 42, .03);
        }

        body.role-admin .page-top::before {
            content: "";
            position: absolute;
            inset: 0 auto 0 0;
            width: 4px;
            background: linear-gradient(180deg, #4f46e5, #6366f1);
        }

        body.role-admin .page-top-main {
            min-width: 0;
        }

        body.role-admin .breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 4px;
            font-size: 11.5px;
            font-weight: 600;
            color: var(--muted);
        }

        body.role-admin .breadcrumb-current {
            color: #2563eb;
        }

        body.role-admin .page-heading {
            font-size: 21px;
            line-height: 1.25;
            margin: 0;
        }

        body.role-admin .page-subtitle {
            margin: 4px 0 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.5;
        }

        body.role-admin .page-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            flex-shrink: 0;
        }

        body.role-admin .welcome-card {
            padding: 18px 22px;
            margin-bottom: 16px;
        }

        body.role-admin .welcome-card h2 {
            margin-bottom: 6px;
            font-size: 20px;
        }

        body.role-admin .welcome-card p {
            line-height: 1.55;
            font-size: 13px;
        }

        body.role-admin .section-title {
            margin-bottom: 12px;
            font-size: 16px;
        }

        body.role-admin .card-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
        }

        body.role-admin .content-card {
            min-height: 142px;
            padding: 16px 18px;
        }

        body.role-admin .card-heading {
            margin-bottom: 8px;
        }

        body.role-admin .content-card p {
            margin-bottom: 12px;
            line-height: 1.55;
        }

        body.role-admin .primary-button,
        body.role-admin .secondary-button {
            padding: 9px 14px;
            font-size: 12.5px;
        }

        /* Seragamkan tampilan tabel & data panjang pada semua menu Admin */
        body.role-admin .users-table-card,
        body.role-admin .peserta-card,
        body.role-admin .peserta-list-card,
        body.role-admin .tutor-panel,
        body.role-admin .jadwal-table-card,
        body.role-admin .absensi-page .panel,
        body.role-admin .rekap-page .panel {
            background: #ffffff;
            border: 1px solid #e5eaf2;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, .035);
            overflow: hidden;
        }

        body.role-admin .tutor-panel {
            padding: 0;
        }

        body.role-admin .users-table-header,
        body.role-admin .peserta-list-toolbar,
        body.role-admin .tutor-toolbar,
        body.role-admin .jadwal-table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding: 14px 18px;
            margin-bottom: 0;
            border-bottom: 1px solid #edf0f5;
        }

        body.role-admin .peserta-search,
        body.role-admin .tutor-search,
        body.role-admin .users-search,
        body.role-admin .jadwal-search input,
        body.role-admin .absensi-page .field input,
        body.role-admin .absensi-page .field select,
        body.role-admin .rekap-page .field input,
        body.role-admin .rekap-page .field select {
            height: 38px;
            min-height: 38px;
            padding: 0 12px;
            border: 1px solid #d9e1ec;
            border-radius: 9px;
            background: #ffffff;
            color: #1e293b;
            font-family: inherit;
            font-size: 13px;
            outline: none;
            box-sizing: border-box;
            transition: border-color .2s, box-shadow .2s;
        }

        body.role-admin .peserta-search,
        body.role-admin .tutor-search,
        body.role-admin .users-search,
        body.role-admin .jadwal-search input {
            width: 280px;
            max-width: 100%;
        }

        body.role-admin .peserta-search:focus,
        body.role-admin .tutor-search:focus,
        body.role-admin .users-search:focus,
        body.role-admin .jadwal-search input:focus,
        body.role-admin .absensi-page .field input:focus,
        body.role-admin .absensi-page .field select:focus,
        body.role-admin .rekap-page .field input:focus,
        body.role-admin .rekap-page .field select:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, .14);
        }

        body.role-admin .jadwal-reset,
        body.role-admin .absensi-page .filter-actions .btn,
        body.role-admin .rekap-page .filter-actions .btn {
            height: 38px;
            padding: 0 14px;
            border-radius: 9px;
            font-size: 12.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        body.role-admin .table-responsive,
        body.role-admin .peserta-table-wrap,
        body.role-admin .tutor-table-wrap,
        body.role-admin .table-wrap {
            width: 100%;
            max-height: 430px;
            overflow: auto;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
        }

        body.role-admin .table-responsive::-webkit-scrollbar,
        body.role-admin .peserta-table-wrap::-webkit-scrollbar,
        body.role-admin .tutor-table-wrap::-webkit-scrollbar,
        body.role-admin .table-wrap::-webkit-scrollbar {
            width: 7px;
            height: 7px;
        }

        body.role-admin .table-responsive::-webkit-scrollbar-thumb,
        body.role-admin .peserta-table-wrap::-webkit-scrollbar-thumb,
        body.role-admin .tutor-table-wrap::-webkit-scrollbar-thumb,
        body.role-admin .table-wrap::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 999px;
        }

        body.role-admin table {
            width: 100%;
            border-collapse: collapse;
            white-space: normal;
        }

        body.role-admin thead th {
            position: sticky;
            top: 0;
            z-index: 2;
            background: #f8fafc;
            color: #64748b;
            font-size: 11px;
            font-weight: 750;
            text-transform: uppercase;
            letter-spacing: .45px;
            white-space: nowrap;
            border-bottom: 0;
            box-shadow: inset 0 -1px 0 #e5eaf2;
        }

        body.role-admin th,
        body.role-admin td,
        body.role-admin .peserta-table th,
        body.role-admin .peserta-table td,
        body.role-admin .tutor-table th,
        body.role-admin .tutor-table td,
        body.role-admin .absensi-page th,
        body.role-admin .absensi-page td,
        body.role-admin .rekap-page th,
        body.role-admin .rekap-page td {
            padding: 11px 14px;
            font-size: 13px;
            line-height: 1.45;
            vertical-align: middle;
        }

        body.role-admin tbody td {
            color: #334155;
            border-bottom: 1px solid #edf1f7;
            word-break: break-word;
        }

        body.role-admin tbody tr:nth-child(even) {
            background: #fcfdff;
        }

        body.role-admin tbody tr:hover {
            background: #f3f7ff;
        }

        body.role-admin .peserta-address,
        body.role-admin .user-email {
            max-width: 240px;
            white-space: normal;
            word-break: break-word;
        }

        body.role-admin .number-cell,
        body.role-admin .nis-cell,
        body.role-admin .date-cell,
        body.role-admin .jadwal-time,
        body.role-admin .user-actions,
        body.role-admin .jadwal-actions,
        body.role-admin .tutor-actions {
            white-space: nowrap;
        }

        body.role-admin .users-summary,
        body.role-admin .jadwal-summary {
            padding: 13px 18px;
            margin-bottom: 14px;
            border-radius: 12px;
        }

        /* Gaya form terpadu untuk semua halaman Tambah & Edit Admin */
        body.role-admin .admin-form-page {
            width: 100%;
            max-width: 1000px;
            margin: 0 auto;
        }

        body.role-admin .admin-form-alert {
            padding: 13px 16px;
            margin-bottom: 16px;
            border: 1px solid #fecaca;
            border-radius: 9px;
            background: #fef2f2;
            color: #991b1b;
            font-size: 13px;
        }

        body.role-admin .admin-form-alert ul {
            margin: 8px 0 0;
            padding-left: 20px;
        }

        body.role-admin .admin-form-card {
            padding: 22px 24px;
            background: #ffffff;
            border: 1px solid #e5eaf2;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, .035);
        }

        body.role-admin .admin-form-section {
            margin: 0 0 16px;
        }

        body.role-admin .admin-form-section:not(:first-child) {
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid #edf1f7;
        }

        body.role-admin .admin-form-section h3 {
            margin: 0 0 4px;
            color: #172033;
            font-size: 15px;
            font-weight: 800;
        }

        body.role-admin .admin-form-section p {
            margin: 0;
            color: #64748b;
            font-size: 12.5px;
        }

        body.role-admin .admin-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px 20px;
        }

        body.role-admin .admin-form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
            min-width: 0;
        }

        body.role-admin .admin-form-group.full-width {
            grid-column: 1 / -1;
        }

        body.role-admin .admin-form-group label {
            color: #334155;
            font-size: 12px;
            font-weight: 700;
        }

        body.role-admin .admin-form-group input,
        body.role-admin .admin-form-group select,
        body.role-admin .admin-form-group textarea {
            width: 100%;
            min-height: 40px;
            padding: 9px 12px;
            border: 1px solid #dbe3ee;
            border-radius: 8px;
            outline: none;
            background: #ffffff;
            color: #334155;
            font-family: inherit;
            font-size: 13px;
            box-sizing: border-box;
            transition: border-color .2s, box-shadow .2s;
        }

        body.role-admin .admin-form-group textarea {
            min-height: 82px;
            resize: vertical;
        }

        body.role-admin .admin-form-group input:focus,
        body.role-admin .admin-form-group select:focus,
        body.role-admin .admin-form-group textarea:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, .14);
        }

        body.role-admin .admin-form-group input.is-invalid,
        body.role-admin .admin-form-group select.is-invalid,
        body.role-admin .admin-form-group textarea.is-invalid {
            border-color: #ef4444;
        }

        body.role-admin .admin-form-hint {
            color: #64748b;
            font-size: 11.5px;
            line-height: 1.5;
        }

        body.role-admin .admin-field-error {
            color: #dc2626;
            font-size: 11.5px;
        }

        body.role-admin .admin-form-footer {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid #edf1f7;
        }

        body.role-admin .admin-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 38px;
            padding: 9px 16px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: background .2s, box-shadow .2s;
        }

        body.role-admin .admin-btn-primary {
            background: #4f46e5;
            color: #ffffff;
        }

        body.role-admin .admin-btn-primary:hover:not(:disabled) {
            background: #4338ca;
        }

        body.role-admin .admin-btn-primary:disabled {
            opacity: .55;
            cursor: not-allowed;
        }

        body.role-admin .admin-btn-secondary {
            border-color: #dbe3ee;
            background: #ffffff;
            color: #475569;
        }

        body.role-admin .admin-btn-secondary:hover {
            background: #f8fafc;
        }

        body.role-admin .absensi-page .page-heading,
        body.role-admin .rekap-page .page-heading {
            margin-bottom: 14px;
        }

        body.role-admin .absensi-page .page-heading h1,
        body.role-admin .rekap-page .page-heading h1 {
            font-size: 22px;
            margin-bottom: 4px;
        }

        body.role-admin .absensi-page .summary-grid,
        body.role-admin .rekap-page .summary-grid {
            gap: 12px;
            margin-bottom: 14px;
        }

        body.role-admin .absensi-page .summary-card,
        body.role-admin .rekap-page .summary-card {
            padding: 14px 16px;
        }

        body.role-admin .absensi-page .summary-label,
        body.role-admin .rekap-page .summary-label {
            margin-bottom: 6px;
        }

        body.role-admin .absensi-page .summary-value,
        body.role-admin .rekap-page .summary-value {
            font-size: 24px;
        }

        body.role-admin .absensi-page .panel,
        body.role-admin .rekap-page .panel {
            margin-bottom: 14px;
        }

        body.role-admin .absensi-page .panel-header,
        body.role-admin .rekap-page .panel-header,
        body.role-admin .absensi-page .table-header,
        body.role-admin .rekap-page .table-heading {
            padding: 14px 18px;
        }

        body.role-admin .absensi-page .filter-form,
        body.role-admin .rekap-page .filter-form {
            padding: 14px 18px;
            gap: 12px;
        }

        body.role-admin .footer {
            padding: 16px 0 4px;
        }

        @media (max-width: 1100px) {
            body.role-admin .card-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 760px) {
            body.role-admin .app-layout {
                height: auto;
            }

            body.role-admin .sidebar {
                width: 100%;
                overflow-y: visible;
            }

            body.role-admin .main-area {
                padding: 16px;
                overflow-y: visible;
            }

            body.role-admin .card-grid {
                grid-template-columns: 1fr;
            }

            body.role-admin .admin-form-card {
                padding: 18px;
            }

            body.role-admin .admin-form-grid {
                grid-template-columns: 1fr;
            }

            body.role-admin .admin-form-group.full-width {
                grid-column: auto;
            }
        }

        /* Standar tampilan kompak & seragam untuk role Tutor (mengacu pada Admin) */
        body.role-tutor .app-header {
            min-height: 60px;
            padding: 0 24px;
        }

        body.role-tutor .brand {
            font-size: 18px;
        }

        body.role-tutor .brand-mark {
            width: 36px;
            height: 36px;
            font-size: 18px;
        }

        body.role-tutor .app-layout {
            height: calc(100vh - 60px);
            min-height: 0;
        }

        body.role-tutor .sidebar {
            width: 240px;
            padding: 18px 14px;
            overflow-y: auto;
        }

        body.role-tutor .sidebar-heading {
            margin-bottom: 10px;
        }

        body.role-tutor .menu-link {
            padding: 10px 12px;
            gap: 11px;
        }

        body.role-tutor .sidebar-bottom {
            padding: 14px 8px 0;
        }

        body.role-tutor .sidebar-note {
            padding: 12px;
            line-height: 1.5;
        }

        body.role-tutor .main-area {
            padding: 18px 24px;
            overflow-y: auto;
        }

        body.role-tutor .page-top {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            padding: 15px 20px 15px 24px;
            margin-bottom: 16px;
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(15, 23, 42, .03);
        }

        body.role-tutor .page-top::before {
            content: "";
            position: absolute;
            inset: 0 auto 0 0;
            width: 4px;
            background: linear-gradient(180deg, #4f46e5, #6366f1);
        }

        body.role-tutor .page-top-main {
            min-width: 0;
        }

        body.role-tutor .breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 4px;
            font-size: 11.5px;
            font-weight: 600;
            color: var(--muted);
        }

        body.role-tutor .breadcrumb-current {
            color: #2563eb;
        }

        body.role-tutor .page-heading {
            font-size: 21px;
            line-height: 1.25;
            margin: 0;
        }

        body.role-tutor .page-subtitle {
            margin: 4px 0 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.5;
        }

        body.role-tutor .page-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            flex-shrink: 0;
        }

        body.role-tutor .tutor-welcome {
            padding: 18px 22px;
            margin-bottom: 16px;
        }

        body.role-tutor .tutor-welcome h2 {
            font-size: 20px;
            margin-bottom: 6px;
        }

        body.role-tutor .tutor-stats {
            gap: 14px;
            margin-bottom: 16px;
        }

        body.role-tutor .tutor-stat {
            padding: 14px 18px;
        }

        body.role-tutor .tutor-grid {
            gap: 14px;
        }

        body.role-tutor .tutor-card {
            padding: 16px 18px;
        }

        body.role-tutor .jadwal-table-wrap,
        body.role-tutor .absensi-table-wrap,
        body.role-tutor .rekap-table-wrap,
        body.role-tutor .table-responsive {
            width: 100%;
            max-height: 430px;
            overflow: auto;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
        }

        body.role-tutor .jadwal-table-wrap::-webkit-scrollbar,
        body.role-tutor .absensi-table-wrap::-webkit-scrollbar,
        body.role-tutor .rekap-table-wrap::-webkit-scrollbar,
        body.role-tutor .table-responsive::-webkit-scrollbar {
            width: 7px;
            height: 7px;
        }

        body.role-tutor .jadwal-table-wrap::-webkit-scrollbar-thumb,
        body.role-tutor .absensi-table-wrap::-webkit-scrollbar-thumb,
        body.role-tutor .rekap-table-wrap::-webkit-scrollbar-thumb,
        body.role-tutor .table-responsive::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 999px;
        }

        body.role-tutor table {
            width: 100%;
            border-collapse: collapse;
            white-space: normal;
        }

        body.role-tutor thead th {
            position: sticky;
            top: 0;
            z-index: 2;
            background: #f8fafc;
            color: #64748b;
            font-size: 11px;
            font-weight: 750;
            text-transform: uppercase;
            letter-spacing: .45px;
            white-space: nowrap;
            border-bottom: 0;
            box-shadow: inset 0 -1px 0 #e5eaf2;
        }

        body.role-tutor th,
        body.role-tutor td {
            padding: 11px 14px;
            font-size: 13px;
            line-height: 1.45;
            vertical-align: middle;
        }

        body.role-tutor tbody td {
            color: #334155;
            border-bottom: 1px solid #edf1f7;
            word-break: break-word;
        }

        body.role-tutor tbody tr:nth-child(even) {
            background: #fcfdff;
        }

        body.role-tutor tbody tr:hover {
            background: #f3f7ff;
        }

        body.role-tutor .jadwal-search,
        body.role-tutor .absensi-search,
        body.role-tutor .rekap-search {
            height: 38px;
            min-height: 38px;
            width: 280px;
            max-width: 100%;
            padding: 0 12px;
            border: 1px solid #d9e1ec;
            border-radius: 9px;
            background: #ffffff;
            color: #1e293b;
            font-family: inherit;
            font-size: 13px;
            outline: none;
            box-sizing: border-box;
            transition: border-color .2s, box-shadow .2s;
        }

        body.role-tutor .jadwal-table-header,
        body.role-tutor .absensi-table-header,
        body.role-tutor .rekap-group-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding: 14px 18px;
            border-bottom: 1px solid #edf0f5;
        }

        body.role-tutor .jadwal-search:focus,
        body.role-tutor .absensi-search:focus,
        body.role-tutor .rekap-search:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, .14);
        }

        body.role-tutor .footer {
            padding: 16px 0 4px;
        }

        @media (max-width: 760px) {
            body.role-tutor .app-layout {
                height: auto;
            }

            body.role-tutor .sidebar {
                width: 100%;
                overflow-y: visible;
            }

            body.role-tutor .main-area {
                padding: 16px;
                overflow-y: visible;
            }

            body.role-tutor .jadwal-search,
            body.role-tutor .absensi-search,
            body.role-tutor .rekap-search {
                width: 100%;
            }
        }

        /* Standar tampilan kompak & seragam untuk role Peserta Didik (mengacu pada Admin & Tutor) */
        body.role-peserta_didik .app-header {
            min-height: 60px;
            padding: 0 24px;
        }

        body.role-peserta_didik .brand {
            font-size: 18px;
        }

        body.role-peserta_didik .brand-mark {
            width: 36px;
            height: 36px;
            font-size: 18px;
        }

        body.role-peserta_didik .app-layout {
            height: calc(100vh - 60px);
            min-height: 0;
        }

        body.role-peserta_didik .sidebar {
            width: 240px;
            padding: 18px 14px;
            overflow-y: auto;
        }

        body.role-peserta_didik .sidebar-heading {
            margin-bottom: 10px;
        }

        body.role-peserta_didik .menu-link {
            padding: 10px 12px;
            gap: 11px;
        }

        body.role-peserta_didik .sidebar-bottom {
            padding: 14px 8px 0;
        }

        body.role-peserta_didik .sidebar-note {
            padding: 12px;
            line-height: 1.5;
        }

        body.role-peserta_didik .main-area {
            padding: 18px 24px;
            overflow-y: auto;
        }

        body.role-peserta_didik .page-top {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            padding: 15px 20px 15px 24px;
            margin-bottom: 16px;
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(15, 23, 42, .03);
        }

        body.role-peserta_didik .page-top::before {
            content: "";
            position: absolute;
            inset: 0 auto 0 0;
            width: 4px;
            background: linear-gradient(180deg, #4f46e5, #6366f1);
        }

        body.role-peserta_didik .page-top-main {
            min-width: 0;
        }

        body.role-peserta_didik .breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 4px;
            font-size: 11.5px;
            font-weight: 600;
            color: var(--muted);
        }

        body.role-peserta_didik .breadcrumb-current {
            color: #2563eb;
        }

        body.role-peserta_didik .page-heading {
            font-size: 21px;
            line-height: 1.25;
            margin: 0;
        }

        body.role-peserta_didik .page-subtitle {
            margin: 4px 0 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.5;
        }

        body.role-peserta_didik .page-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            flex-shrink: 0;
        }

        body.role-peserta_didik .page-actions .student-card,
        body.role-peserta_didik .page-actions .program-card,
        body.role-peserta_didik .page-actions .history-info {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 8px 14px;
            border-radius: 10px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            font-size: 12.5px;
        }

        body.role-peserta_didik .page-actions .student-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #dbeafe;
            color: #1d4ed8;
            font-weight: 800;
            font-size: 13px;
        }

        body.role-peserta_didik .container-fluid {
            padding: 0 !important;
        }

        body.role-peserta_didik .table-responsive {
            width: 100%;
            max-height: 430px;
            overflow: auto;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
        }

        body.role-peserta_didik .table-responsive::-webkit-scrollbar {
            width: 7px;
            height: 7px;
        }

        body.role-peserta_didik .table-responsive::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 999px;
        }

        body.role-peserta_didik table {
            width: 100%;
            border-collapse: collapse;
            white-space: normal;
        }

        body.role-peserta_didik thead th {
            position: sticky;
            top: 0;
            z-index: 2;
            background: #f8fafc;
            color: #64748b;
            font-size: 11px;
            font-weight: 750;
            text-transform: uppercase;
            letter-spacing: .45px;
            white-space: nowrap;
            border-bottom: 0;
            box-shadow: inset 0 -1px 0 #e5eaf2;
        }

        body.role-peserta_didik th,
        body.role-peserta_didik td {
            padding: 11px 14px;
            font-size: 13px;
            line-height: 1.45;
            vertical-align: middle;
        }

        body.role-peserta_didik tbody td {
            color: #334155;
            border-bottom: 1px solid #edf1f7;
            word-break: break-word;
        }

        body.role-peserta_didik tbody tr:nth-child(even) {
            background: #fcfdff;
        }

        body.role-peserta_didik tbody tr:hover {
            background: #f3f7ff;
        }

        body.role-peserta_didik .schedule-header > div,
        body.role-peserta_didik .absensi-header > div,
        body.role-peserta_didik .history-header > div {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding: 14px 18px;
            border-bottom: 1px solid #edf0f5;
        }

        body.role-peserta_didik .schedule-header h5,
        body.role-peserta_didik .absensi-header h5,
        body.role-peserta_didik .history-header h5 {
            margin: 0 0 3px;
            font-size: 16px;
            font-weight: 700;
            color: #172033;
        }

        body.role-peserta_didik .schedule-header p,
        body.role-peserta_didik .absensi-header p,
        body.role-peserta_didik .history-header p {
            margin: 0;
            font-size: 12.5px;
            color: #64748b;
        }

        body.role-peserta_didik .peserta-search-input {
            height: 38px;
            min-height: 38px;
            width: 280px;
            max-width: 100%;
            padding: 0 12px;
            border: 1px solid #d9e1ec;
            border-radius: 9px;
            background: #ffffff;
            color: #1e293b;
            font-family: inherit;
            font-size: 13px;
            outline: none;
            box-sizing: border-box;
            transition: border-color .2s, box-shadow .2s;
        }

        body.role-peserta_didik .peserta-search-input:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, .14);
        }

        body.role-peserta_didik .footer {
            padding: 16px 0 4px;
        }

        @media (max-width: 760px) {
            body.role-peserta_didik .app-layout {
                height: auto;
            }

            body.role-peserta_didik .sidebar {
                width: 100%;
                overflow-y: visible;
            }

            body.role-peserta_didik .main-area {
                padding: 16px;
                overflow-y: visible;
            }
        }
        /* Status kosong pencarian seragam untuk semua role (Admin, Tutor, Peserta Didik) */
        .search-empty-state {
            padding: 36px 20px;
            text-align: center;
            color: #64748b;
            background: #ffffff;
        }

        .search-empty-state[hidden] {
            display: none !important;
        }

        .search-empty-icon {
            width: 44px;
            height: 44px;
            margin: 0 auto 10px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #eef2ff;
            color: #4f46e5;
            font-size: 18px;
        }

        .search-empty-state strong {
            display: block;
            margin: 0 0 4px;
            color: #17243b;
            font-size: 14px;
            font-weight: 750;
        }

        .search-empty-state p {
            margin: 0;
            color: #64748b;
            font-size: 13px;
        }

        td .search-empty-state {
            padding: 24px 16px;
        }
    </style>
</head>
@php
    $user = auth()->user();
    $role = $user->role;

    $roleLabels = [
        'admin' => 'Admin',
        'tutor' => 'Tutor',
        'peserta_didik' => 'Peserta Didik',
    ];

    $initial = strtoupper(substr($user->nama ?? 'U', 0, 1));
@endphp
<body class="role-{{ $role }}">

    <header class="app-header">
        <div class="brand">
            <div class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 11l3 3L22 4" />
                    <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                </svg>
            </div>
            <div>
                Absensi Digital
                <small>Sistem Informasi Kehadiran</small>
            </div>
        </div>

        <div class="header-right">
            <div class="user-profile">
                <div class="avatar">{{ $initial }}</div>
                <div class="user-details">
                    <strong>{{ $user->nama }}</strong>
                    <span>{{ $roleLabels[$role] ?? $role }}</span>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                        <polyline points="16 17 21 12 16 7" />
                        <line x1="21" y1="12" x2="9" y2="12" />
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </header>

    <div class="app-layout">
        <aside class="sidebar">
            <p class="sidebar-heading">Menu Utama</p>

            <nav>
                {{-- MENU ADMIN --}}
                @if ($role === 'admin')
                    <a href="{{ route('admin.dashboard') }}"
                       class="menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <span class="menu-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="7" height="9" rx="1" />
                                <rect x="14" y="3" width="7" height="5" rx="1" />
                                <rect x="14" y="12" width="7" height="9" rx="1" />
                                <rect x="3" y="16" width="7" height="5" rx="1" />
                            </svg>
                        </span>
                        Dashboard
                    </a>

                    <a href="{{ route('admin.users.index') }}"
                       class="menu-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <span class="menu-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                            </svg>
                        </span>
                        Manajemen Pengguna
                    </a>

                    <a href="{{ route('admin.peserta.index') }}"
                       class="menu-link {{ request()->routeIs('admin.peserta.*') ? 'active' : '' }}">
                        <span class="menu-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
                                <path d="M6 12v5c0 2 2 3 6 3s6-1 6-3v-5" />
                            </svg>
                        </span>
                        Data Peserta Didik
                    </a>

                    <a href="{{ route('admin.tutor.index') }}"
                       class="menu-link {{ request()->routeIs('admin.tutor.*') ? 'active' : '' }}">
                        <span class="menu-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <polyline points="16 11 18 13 22 9" />
                            </svg>
                        </span>
                        Data Tutor
                    </a>

                    {{--KELAS DAN JADWAL--}}
                    <a href="{{ route('admin.kelas.index') }}"
                       class="menu-link {{ request()->routeIs('admin.kelas.*') ? 'active' : '' }}">
                        <span class="menu-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                                <line x1="16" y1="2" x2="16" y2="6" />
                                <line x1="8" y1="2" x2="8" y2="6" />
                                <line x1="3" y1="10" x2="21" y2="10" />
                            </svg>
                        </span>
                        Kelas dan Jadwal
                    </a>

                    <a href="{{ route('admin.absensi.index') }}"
                       class="menu-link {{ request()->routeIs('admin.absensi.*') ? 'active' : '' }}">
                        <span class="menu-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="8" y="2" width="8" height="4" rx="1" ry="1" />
                                <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
                                <path d="m9 14 2 2 4-4" />
                            </svg>
                        </span>
                        Manajemen Absensi
                    </a>

                    <a href="{{ route('admin.rekap.index') }}"
                       class="menu-link {{ request()->routeIs('admin.rekap.*') ? 'active' : '' }}">
                        <span class="menu-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 3v18h18" />
                                <path d="M18 17V9" />
                                <path d="M13 17V5" />
                                <path d="M8 17v-3" />
                            </svg>
                        </span>
                        Rekap Absensi
                    </a>

                {{-- MENU TUTOR --}}
                @elseif ($role === 'tutor')
                    <a href="{{ route('tutor.dashboard') }}"
                       class="menu-link {{ request()->routeIs('tutor.dashboard') ? 'active' : '' }}">
                        <span class="menu-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="7" height="9" rx="1" />
                                <rect x="14" y="3" width="7" height="5" rx="1" />
                                <rect x="14" y="12" width="7" height="9" rx="1" />
                                <rect x="3" y="16" width="7" height="5" rx="1" />
                            </svg>
                        </span>
                        Dashboard
                    </a>

                    <a href="{{ route('tutor.jadwal.index') }}"
                       class="menu-link {{ request()->routeIs('tutor.jadwal.*') ? 'active' : '' }}">
                        <span class="menu-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                                <line x1="16" y1="2" x2="16" y2="6" />
                                <line x1="8" y1="2" x2="8" y2="6" />
                                <line x1="3" y1="10" x2="21" y2="10" />
                            </svg>
                        </span>
                        Jadwal Mengajar
                    </a>

                    <a href="{{ route('tutor.absensi.index') }}"
                       class="menu-link {{ request()->routeIs('tutor.absensi.*') ? 'active' : '' }}">
                        <span class="menu-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="8" y="2" width="8" height="4" rx="1" ry="1" />
                                <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
                                <path d="m9 14 2 2 4-4" />
                            </svg>
                        </span>
                        Input Absensi
                    </a>

                    <a href="{{ route('tutor.rekap.index') }}"
                       class="menu-link {{ request()->routeIs('tutor.rekap.*') ? 'active' : '' }}">
                        <span class="menu-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 3v18h18" />
                                <path d="M18 17V9" />
                                <path d="M13 17V5" />
                                <path d="M8 17v-3" />
                            </svg>
                        </span>
                        Rekap Absensi
                    </a>

                {{-- MENU PESERTA DIDIK --}}
                @elseif ($role === 'peserta_didik')
                    <a href="{{ route('peserta.dashboard') }}"
                       class="menu-link {{ request()->routeIs('peserta.dashboard') ? 'active' : '' }}">
                        <span class="menu-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="7" height="9" rx="1" />
                                <rect x="14" y="3" width="7" height="5" rx="1" />
                                <rect x="14" y="12" width="7" height="9" rx="1" />
                                <rect x="3" y="16" width="7" height="5" rx="1" />
                            </svg>
                        </span>
                        Dashboard
                    </a>

                    <a href="{{ route('peserta.jadwal.index') }}"
                       class="menu-link {{ request()->routeIs('peserta.jadwal.*') ? 'active' : '' }}">
                        <span class="menu-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                                <line x1="16" y1="2" x2="16" y2="6" />
                                <line x1="8" y1="2" x2="8" y2="6" />
                                <line x1="3" y1="10" x2="21" y2="10" />
                            </svg>
                        </span>
                        Jadwal Belajar
                    </a>

                    <a href="{{ route('peserta.absensi.index') }}"
                       class="menu-link {{ request()->routeIs('peserta.absensi.*') ? 'active' : '' }}">
                        <span class="menu-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="8" y="2" width="8" height="4" rx="1" ry="1" />
                                <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
                                <path d="m9 14 2 2 4-4" />
                            </svg>
                        </span>
                        Absensi Saya
                    </a>

                    <a href="{{ route('peserta.riwayat.index') }}"
                       class="menu-link {{ request()->routeIs('peserta.riwayat.*') ? 'active' : '' }}">
                        <span class="menu-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10" />
                                <polyline points="12 6 12 12 16 14" />
                            </svg>
                        </span>
                        Riwayat Absensi
                    </a>

                @endif
                </nav>


            <div class="sidebar-bottom">
                <div class="sidebar-note">
                    <strong>Absensi Digital</strong>
                    Sistem pencatatan kehadiran yang mudah dan terintegrasi.
                </div>
            </div>
        </aside>

        <main class="main-area">
            <div class="page-top">
                <div class="page-top-main">
                    <div class="breadcrumb">
                        <span>Absensi Digital</span>
                        <span>/</span>
                        <span>{{ $roleLabels[$role] ?? $role }}</span>
                        @if (in_array($role, ['admin', 'tutor', 'peserta_didik'], true))
                            <span>/</span>
                            <span class="breadcrumb-current">@yield('page-title', 'Dashboard')</span>
                        @endif
                    </div>

                    <h1 class="page-heading">
                        @yield('page-title', 'Dashboard')
                    </h1>

                    @if (in_array($role, ['admin', 'tutor', 'peserta_didik'], true) && View::hasSection('page-subtitle'))
                        <p class="page-subtitle">@yield('page-subtitle')</p>
                    @endif
                </div>

                @if (in_array($role, ['admin', 'tutor', 'peserta_didik'], true) && View::hasSection('page-actions'))
                    <div class="page-actions">
                        @yield('page-actions')
                    </div>
                @endif
            </div>

            @yield('content')

            <footer class="footer">
                &copy; {{ date('Y') }} Aplikasi Absensi Digital
            </footer>
        </main>
    </div>
</body>
</html>
