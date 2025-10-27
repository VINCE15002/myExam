<!DOCTYPE html>
<html>
<head>
    <title>TPS Project</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        :root {
            --bg: #0b1020; /* deep navy */
            --bg-2: #0f1733; /* slightly lighter */
            --primary: #1b3b8a; /* dark blue */
            --primary-2: #2b55c0; /* accent blue */
            --text: #e6ecff; /* light text */
            --muted: #a8b3d6;
            --card: rgba(255, 255, 255, 0.06);
            --card-strong: rgba(255, 255, 255, 0.12);
            --border: rgba(255, 255, 255, 0.18);
            --shadow: rgba(3, 8, 30, 0.6);
            --success: #3ddc97;
            --warning: #ffcc66;
            --danger: #ff6b6b;
        }
        * { box-sizing: border-box; }
        html, body { margin:0; padding:0; height:100%; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen, Ubuntu, Cantarell, "Helvetica Neue", Arial, "Noto Sans", sans-serif;
            background: radial-gradient(1200px 800px at 10% -10%, #13204a 0%, var(--bg) 60%),
                        radial-gradient(1000px 600px at 120% 20%, #0e1b3d 0%, transparent 60%),
                        linear-gradient(180deg, var(--bg-2), var(--bg));
            color: var(--text);
            display: flex;
            min-height: 100vh;
        }
        a { color: var(--text); text-decoration: none; }
        a:hover { color: #ffffff; }

        /* Layout */
        .app {
            display: flex;
            width: 100%;
        }
        .sidebar {
            width: 260px;
            min-width: 260px;
            background: linear-gradient(180deg, rgba(255,255,255,0.08), rgba(255,255,255,0.02));
            border-right: 1px solid var(--border);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 10px 30px var(--shadow);
            position: sticky;
            top: 0;
            height: 100vh;
            padding: 24px 20px;
        }
        .brand {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-top: 5px;
            margin-bottom: 15px;   
        }
        .brand img {
            width: 60px; height: 100px; object-fit: contain;
            filter: drop-shadow(0 2px 6px rgba(0,0,0,0.25));
            
        }
        .nav {
            display: flex; flex-direction: column; gap: 8px;
            align-items: left;
        }
        .nav a {
            padding: 10px 12px;
            border-radius: 10px;
            color: var(--muted);
            border: 1px solid transparent;
        }
        .nav a:hover {
            color: var(--text);
            background: var(--card);
            border-color: var(--border);
        }
        .nav .cta {
            margin-top: 10px;
            color: #fff;
            background: linear-gradient(135deg, var(--primary), var(--primary-2));
            border: 1px solid rgba(255,255,255,0.12);
            box-shadow: 0 6px 20px rgba(28, 71, 175, 0.35);
        }

        .content {
            flex: 1;
            padding: 28px 28px 48px 28px;
            position: relative;
            z-index: 0;
        }

        /* Header */
        .header {
            display:flex; align-items:center; justify-content: space-between;
            margin-bottom: 18px;
        }
        .breadcrumbs { color: white; font-size: 20px; }

        /* Page card */
        .page-card {
            background: linear-gradient(180deg, rgba(255,255,255,0.09), rgba(255,255,255,0.04));
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 18px 18px 6px 18px;
            box-shadow: 0 10px 30px var(--shadow);
            position: relative;
            z-index: 1;
        }

        /* Buttons */
        .btn { display:inline-flex; align-items:center; gap:8px; padding:10px 14px; border-radius:10px; border:1px solid var(--border); color:var(--text); background:var(--card); cursor:pointer; }
        .btn:hover { background: var(--card-strong); }
        .btn.primary { background: linear-gradient(135deg, var(--primary), var(--primary-2)); border-color: rgba(255,255,255,0.14); }
        .btn.primary:hover { filter: brightness(1.05); }
        .btn.success { background: rgba(61,220,151,0.15); border-color: rgba(61,220,151,0.35); color: #c9ffe8; }
        .btn.warning { background: rgba(255,204,102,0.15); border-color: rgba(255,204,102,0.35); color: #fff3d6; }
        .btn.danger { background: rgba(255,107,107,0.15); border-color: rgba(255,107,107,0.35); color: #ffe1e1; }

        /* Glass table */
        .glass-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            overflow: hidden;
            border-radius: 14px;
            background: rgba(255,255,255,0.04);
            border: 1px solid var(--border);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            box-shadow: 0 10px 30px var(--shadow);
        }
        .glass-table thead th {
            text-align: left;
            color: var(--muted);
            font-weight: 600;
            padding: 14px 16px;
            background: rgba(255,255,255,0.05);
        }
        .glass-table tbody td { padding: 14px 16px; border-top: 1px solid var(--border); }
        .glass-table tbody tr:hover { background: rgba(255,255,255,0.05); }
        .table-actions { display:flex; align-items:center; gap:8px; }

        /* Utilities */
        .spacer { height: 16px; }
        .page-title { margin: 0 0 8px 0; font-size: 22px; }
        .muted { color: var(--muted); }
        .row { display:flex; gap:12px; flex-wrap: wrap; }
        /* Forms */
        .form-row { display:flex; gap:10px; flex-wrap: wrap; align-items: center; }
        .input, .select {
            background: rgba(255,255,255,0.06);
            border: 1px solid var(--border);
            color: var(--text);
            border-radius: 10px;
            padding: 10px 12px;
            outline: none;
        }
        
        .input::placeholder { color: var(--muted); }
        .select { appearance: none; }
        /* Themed dropdowns */
        select.select, select.select:focus {
            background-color: rgba(255,255,255,0.06);
            color: var(--text);
            font-family: inherit;
        }
        select.select option {
            background-color: #0f1733; /* dark menu */
            color: var(--text);
            font-family: inherit;
        }
        select.select:disabled { color: var(--muted); opacity: 0.7; }
        optgroup { background-color: #0f1733; color: var(--muted); font-family: inherit; }
        .field { display:flex; flex-direction: column; gap:6px; }
        label { color: var(--muted); font-size: 14px; }
        .form-card { background: linear-gradient(180deg, rgba(255,255,255,0.09), rgba(255,255,255,0.04)); border:1px solid var(--border); border-radius: 14px; padding: 18px; box-shadow: 0 10px 30px var(--shadow); }
        .actions { display:flex; gap:10px; }

        /* Dashboard background logo watermark */
        .content::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: url('{{ asset('pics/logo.png') }}');
            background-repeat: no-repeat;
            background-position: center 20%; 
            background-size: clamp(500px, 1000vw, 800px);
            opacity: 0.2; /* transparent */
            pointer-events: none;
            z-index: 0;
        }

        /* Modal (centered confirm) */
        .modal-backdrop { position: fixed; inset: 0; background: rgba(2,5,15,0.6); backdrop-filter: blur(2px); -webkit-backdrop-filter: blur(2px); display: none; align-items: center; justify-content: center; z-index: 999; }
        .modal { width: min(92vw, 420px); background: linear-gradient(180deg, rgba(255,255,255,0.10), rgba(255,255,255,0.06)); border: 1px solid var(--border); border-radius: 16px; box-shadow: 0 20px 60px var(--shadow); padding: 18px; color: var(--text); }
        .modal h3 { margin: 0 0 8px 0; font-size: 18px; }
        .modal p { margin: 0 0 14px 0; color: var(--muted); }
        .modal .modal-actions { display:flex; justify-content:flex-end; gap:10px; }

        /* Metrics */
        .metrics { display:flex; gap:10px; align-items:center; flex-wrap: wrap; }
        .metric { display:inline-flex; align-items:center; gap:8px; padding:8px 12px; border-radius:12px; border:1px solid var(--border); background: rgba(255,255,255,0.06); box-shadow: 0 6px 18px var(--shadow); }
        .metric .value { font-weight: 700; }
        .metric .label { color: var(--muted); font-size: 13px; }
    </style>
</head>
<body>
    <div class="app">
        <aside class="sidebar">
            <div class="brand">
                <img src="{{ asset('pics/logo2.png') }}" alt="Logo">
            </div>
            <nav class="nav">
                <a href="{{ route('sections.index') }}">Sections</a>
                <a href="{{ route('students.index') }}">Students</a>
            </nav>
        </aside>
        <main class="content">
            <div class="header">
                <div class="breadcrumbs">STUDENT MANAGEMENT SYSTEM</div>
            </div>
            <div class="page-card">
                @yield('content')
            </div>
        </main>
    </div>
    <!-- Centered Confirmation Modal -->
    <div class="modal-backdrop" id="confirmModal">
        <div class="modal">
            <h3 id="confirmTitle">Confirm Delete</h3>
            <p id="confirmMessage">Are you sure you want to delete this item? This action cannot be undone.</p>
            <div class="modal-actions">
                <button class="btn" type="button" id="cancelDelete">Cancel</button>
                <button class="btn danger" type="button" id="confirmDelete">Delete</button>
            </div>
        </div>
    </div>
    <script>
        (function(){
            const modal = document.getElementById('confirmModal');
            if(!modal) return;
            const title = document.getElementById('confirmTitle');
            const message = document.getElementById('confirmMessage');
            const btnCancel = document.getElementById('cancelDelete');
            const btnConfirm = document.getElementById('confirmDelete');
            let pendingForm = null;

            function openModal(form, entity, name){
                pendingForm = form;
                title.textContent = 'Confirm Delete';
                const label = (entity ? entity.charAt(0).toUpperCase()+entity.slice(1) : 'Item');
                message.textContent = `Delete ${label}${name ? ': ' + name : ''}? This action cannot be undone.`;
                modal.style.display = 'flex';
            }
            function closeModal(){
                modal.style.display = 'none';
                pendingForm = null;
            }
            btnCancel && btnCancel.addEventListener('click', closeModal);
            btnConfirm && btnConfirm.addEventListener('click', function(){
                if(pendingForm){ pendingForm.submit(); }
                closeModal();
            });
            modal.addEventListener('click', function(e){ if(e.target === modal) closeModal(); });

            document.addEventListener('submit', function(e){
                const form = e.target;
                if(form && form.classList && form.classList.contains('js-confirm-delete')){
                    e.preventDefault();
                    openModal(form, form.getAttribute('data-entity'), form.getAttribute('data-name'));
                }
            }, true);
        })();
    </script>
</body>
</html>
