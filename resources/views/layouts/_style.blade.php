<style>
    :root { --navy:#202734; --slate:#36415A; --sage:#B7D894; --mint:#E0F8C7; --line:rgba(183,216,148,.25); --coral:#F28B82; }
    body { --bs-body-bg:var(--navy); --bs-body-color:var(--mint); --bs-body-color-rgb:224,248,199;
           --bs-secondary-color:rgba(224,248,199,.68); --bs-border-color:var(--line);
           background:var(--navy); color:var(--mint); min-height:100vh; display:flex; flex-direction:column; }
    main { flex:1; }
    a { color:var(--sage); } a:hover { color:var(--mint); }
    .text-sage { color:var(--sage)!important; } .text-mint { color:var(--mint)!important; }
    .text-soft { color:rgba(224,248,199,.68)!important; }

    .navbar-krl { background:var(--slate); border-bottom:2px solid var(--sage); }
    .navbar-krl .navbar-brand, .navbar-krl .nav-link { color:var(--mint); }
    .navbar-krl .nav-link:hover, .navbar-krl .nav-link.active { color:var(--sage); }
    .navbar-krl .navbar-toggler { border-color:var(--sage); }
    .navbar-krl .navbar-toggler-icon { filter:invert(1) sepia(1) hue-rotate(40deg); }

    .card-slate { background:var(--slate); border:1px solid var(--line); color:var(--mint); border-radius:1rem; }
    .card-slate .card-header { background:transparent; border-bottom:1px solid var(--line); }

    .btn-sage { background:var(--sage); border-color:var(--sage); color:var(--navy); font-weight:600; }
    .btn-sage:hover, .btn-sage:focus { background:var(--mint); border-color:var(--mint); color:var(--navy); }
    .btn-outline-sage { border-color:var(--sage); color:var(--sage); }
    .btn-outline-sage:hover { background:var(--sage); color:var(--navy); }
    .btn-outline-mint { border-color:rgba(224,248,199,.5); color:var(--mint); }
    .btn-outline-mint:hover { background:var(--mint); color:var(--navy); }

    .form-control, .form-select { background-color:var(--navy); border:1px solid rgba(183,216,148,.4); color:var(--mint); color-scheme:dark; }
    .form-control:focus, .form-select:focus { background-color:var(--navy); color:var(--mint); border-color:var(--sage); box-shadow:0 0 0 .2rem rgba(183,216,148,.25); }
    .form-control::placeholder { color:rgba(224,248,199,.45); }
    .form-control:disabled, .form-control[readonly] { background-color:rgba(32,39,52,.6); color:rgba(224,248,199,.7); }
    .form-label { color:var(--mint); font-weight:500; }
    .form-check-input:checked { background-color:var(--sage); border-color:var(--sage); }
    .form-control.is-invalid, .form-select.is-invalid { border-color:var(--coral); }
    .invalid-feedback { color:var(--coral); }

    .alert-krl { background:rgba(183,216,148,.14); border:1px solid var(--sage); color:var(--mint); }
    .alert-krl-error { background:rgba(242,139,130,.12); border:1px solid var(--coral); color:var(--mint); }

    /* badge status */
    .badge-status { padding:.4em .75em; border-radius:2rem; font-weight:600; font-size:.78rem; }
    .status-ok { background:var(--sage); color:var(--navy); }
    .status-ready { background:var(--mint); color:var(--navy); }
    .status-late { background:var(--coral); color:var(--navy); }

    /* papan keberangkatan */
    .hero-board { background:linear-gradient(135deg,var(--slate),var(--navy)); border:1px solid var(--line); border-radius:1.25rem; }
    .clock { font-family:'Courier New',monospace; font-size:2.2rem; color:var(--sage); letter-spacing:.08em; }
    .board-card { transition:transform .15s, border-color .15s; overflow:hidden; }
    .board-card:hover { transform:translateY(-2px); border-color:var(--sage); }
    .board-img { width:100%; height:100%; min-height:170px; object-fit:cover; background:var(--navy); }
    .kode-badge { background:var(--navy); border:1px solid var(--sage); color:var(--sage); font-family:'Courier New',monospace; padding:.2em .6em; border-radius:.4rem; font-weight:700; }
    .depart-time { font-family:'Courier New',monospace; font-size:2rem; font-weight:700; color:var(--sage); background:var(--navy); border:1px solid var(--sage); border-radius:.6rem; padding:.1rem .7rem; display:inline-block; letter-spacing:.06em; }
    .arrive-time { font-family:'Courier New',monospace; font-size:1.4rem; font-weight:700; color:var(--mint); }
    .meta-label { font-size:.7rem; text-transform:uppercase; letter-spacing:.1em; color:rgba(224,248,199,.6); }

    /* tabel & DataTables */
    .table-krl { --bs-table-bg:transparent; --bs-table-color:var(--mint); --bs-table-hover-bg:rgba(183,216,148,.08); --bs-table-hover-color:var(--mint); --bs-table-border-color:var(--line); margin-bottom:0; }
    .table-krl thead th { background:var(--navy)!important; color:var(--sage)!important; border-bottom:2px solid var(--sage)!important; white-space:nowrap; }
    .table-krl td { vertical-align:middle; }
    .thumb { width:84px; height:48px; object-fit:cover; border-radius:.4rem; border:1px solid var(--line); }
    div.dt-container, .dataTables_wrapper { color:var(--mint); }
    .dataTables_wrapper .dataTables_length, .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_info, .dataTables_wrapper .dataTables_paginate { color:var(--mint)!important; }
    .page-link { background:var(--navy); border-color:var(--line); color:var(--mint); }
    .page-link:hover { background:var(--slate); color:var(--sage); border-color:var(--sage); }
    .page-item.active .page-link { background:var(--sage); border-color:var(--sage); color:var(--navy); }
    .page-item.disabled .page-link { background:var(--navy); border-color:var(--line); color:rgba(224,248,199,.35); }
    table.dataTable thead .sorting:before, table.dataTable thead .sorting:after,
    table.dataTable thead .sorting_asc:before, table.dataTable thead .sorting_asc:after,
    table.dataTable thead .sorting_desc:before, table.dataTable thead .sorting_desc:after { color:var(--sage); }

    .detail-row { display:flex; padding:.6rem 0; border-bottom:1px dashed var(--line); }
    .detail-row .k { width:190px; color:rgba(224,248,199,.65); }
    .footer-krl { background:var(--slate); border-top:2px solid var(--sage); color:var(--mint); }
</style>

