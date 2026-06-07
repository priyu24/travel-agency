<?php
if (!isset($_SESSION['user_email'])) {
    echo "<script>window.open('login.php?not_admin=You are not an Admin!','_self')</script>";
} else {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Upload Manager</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #111;
            color: #111;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        /* ── Page shell ── */
        .page-label {
            position: fixed;
            top: 24px;
            left: 24px;
            color: #888;
            font-size: 14px;
        }
        .page-note {
            position: fixed;
            top: 24px;
            right: 24px;
            color: #fff;
            font-size: 13px;
            font-weight: 500;
        }

        /* ── Card ── */
        .card {
            background: #fff;
            border-radius: 12px;
            width: 100%;
            max-width: 1100px;
            padding: 24px;
            box-shadow: 0 4px 40px rgba(0,0,0,.3);
        }

        /* ── Header bar ── */
        .card-header {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 16px;
            border-bottom: 1px solid #f0f0f0;
            margin-bottom: 20px;
        }
        .back-btn {
            width: 28px; height: 28px;
            border: 1px solid #ddd;
            border-radius: 6px;
            background: none;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; color: #555;
        }
        .upload-icon-box {
            width: 36px; height: 36px;
            background: #e8efff;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
        }
        .card-title { font-size: 16px; font-weight: 600; }
        .due-badge {
            background: #fff3e0;
            color: #e65100;
            font-size: 12px;
            font-weight: 500;
            padding: 3px 8px;
            border-radius: 20px;
        }
        .complete-btn {
            margin-left: auto;
            background: #f5f5f5;
            border: none;
            border-radius: 8px;
            padding: 8px 18px;
            font-size: 13px;
            font-weight: 500;
            color: #777;
            cursor: pointer;
        }

        /* ── Toolbar ── */
        .toolbar {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 14px;
        }
        .upload-files-btn {
            display: flex; align-items: center; gap: 6px;
            background: none;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 8px 14px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            color: #333;
        }
        .search-box {
            display: flex; align-items: center; gap: 6px;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 7px 12px;
            flex: 1;
            max-width: 260px;
        }
        .search-box input {
            border: none; outline: none;
            font-size: 13px; color: #333;
            width: 100%; background: transparent;
        }
        .filter-btn {
            display: flex; align-items: center; gap: 6px;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 8px 14px;
            background: none;
            font-size: 13px;
            cursor: pointer;
            color: #333;
        }
        .sort-btn {
            display: flex; align-items: center; gap: 4px;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 8px 14px;
            background: none;
            font-size: 13px;
            cursor: pointer;
            color: #333;
            margin-left: auto;
        }

        /* ── View toggle ── */
        .view-toggle {
            display: flex;
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
        }
        .view-btn {
            padding: 7px 10px;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 15px;
            color: #aaa;
            transition: background .15s, color .15s;
        }
        .view-btn.active {
            background: #f0f0f0;
            color: #333;
        }

        .file-count { font-size: 13px; color: #888; margin-bottom: 14px; }

        /* ══════════════════════════════════
           LIST VIEW
        ══════════════════════════════════ */
        #list-view { display: block; }
        #grid-view  { display: none; }

        .list-table { width: 100%; border-collapse: collapse; }
        .list-table th {
            text-align: left;
            font-size: 12px;
            color: #999;
            font-weight: 500;
            padding: 6px 12px;
            border-bottom: 1px solid #f0f0f0;
        }
        .list-table td {
            padding: 12px;
            border-bottom: 1px solid #f5f5f5;
            vertical-align: middle;
        }
        .list-table tr:last-child td { border-bottom: none; }

        .file-thumb {
            width: 36px; height: 36px;
            border-radius: 6px;
            object-fit: cover;
            background: #eee;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
        }
        .file-thumb img { width: 36px; height: 36px; border-radius: 6px; object-fit: cover; }
        .file-info { display: flex; align-items: center; gap: 10px; }
        .file-name-col { font-size: 13px; font-weight: 500; }
        .file-meta { font-size: 11px; color: #aaa; }
        .version-badge {
            background: #e8efff;
            color: #3b6ef5;
            font-size: 10px;
            font-weight: 600;
            padding: 2px 6px;
            border-radius: 10px;
        }

        /* type dropdown */
        .type-select {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 6px 10px;
            font-size: 13px;
            color: #333;
            background: #fff;
            cursor: pointer;
            outline: none;
            min-width: 110px;
        }

        /* toggle */
        .toggle-wrap { display: flex; align-items: center; gap: 8px; font-size: 13px; color: #555; }
        .toggle { position: relative; display: inline-block; width: 38px; height: 22px; }
        .toggle input { opacity: 0; width: 0; height: 0; }
        .slider {
            position: absolute; top: 0; left: 0; right: 0; bottom: 0;
            background: #ccc; border-radius: 22px; transition: .2s;
            cursor: pointer;
        }
        .slider:before {
            content: '';
            position: absolute;
            width: 16px; height: 16px;
            left: 3px; bottom: 3px;
            background: #fff;
            border-radius: 50%;
            transition: .2s;
        }
        .toggle input:checked + .slider { background: #4a7cf5; }
        .toggle input:checked + .slider:before { transform: translateX(16px); }
        .toggle input:disabled + .slider { opacity: .45; cursor: default; }

        /* doc ref chip */
        .doc-ref {
            display: inline-flex; align-items: center; gap: 4px;
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 4px 8px;
            font-size: 12px;
            color: #333;
        }
        .doc-ref .x { cursor: pointer; color: #aaa; font-size: 10px; }

        /* kebab */
        .kebab { background: none; border: none; font-size: 18px; cursor: pointer; color: #bbb; padding: 4px 8px; }

        /* checkbox */
        input[type=checkbox] { width: 15px; height: 15px; cursor: pointer; accent-color: #4a7cf5; }

        /* ══════════════════════════════════
           GRID VIEW
        ══════════════════════════════════ */
        .grid-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 16px;
        }
        .grid-card {
            border: 1px solid #eee;
            border-radius: 12px;
            overflow: hidden;
            transition: box-shadow .2s;
            position: relative;
        }
        .grid-card:hover { box-shadow: 0 4px 16px rgba(0,0,0,.1); }

        .grid-thumb {
            width: 100%; height: 130px;
            background: #f5f7ff;
            display: flex; align-items: center; justify-content: center;
            font-size: 42px;
            position: relative;
            overflow: hidden;
        }
        .grid-thumb img { width: 100%; height: 100%; object-fit: cover; }

        .grid-checkbox {
            position: absolute;
            top: 10px; left: 10px;
        }
        .grid-kebab {
            position: absolute;
            top: 8px; right: 8px;
            background: rgba(255,255,255,.85);
            border: none;
            border-radius: 6px;
            padding: 2px 8px;
            font-size: 16px;
            cursor: pointer;
            color: #555;
            opacity: 0;
            transition: opacity .15s;
        }
        .grid-card:hover .grid-kebab { opacity: 1; }

        .grid-body { padding: 12px; }
        .grid-name { font-size: 13px; font-weight: 600; margin-bottom: 2px; display: flex; align-items: center; gap: 5px; }
        .grid-meta { font-size: 11px; color: #aaa; margin-bottom: 10px; }

        .grid-type-select {
            width: 100%;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 6px 10px;
            font-size: 12px;
            color: #333;
            background: #fff;
            cursor: pointer;
            outline: none;
            margin-bottom: 10px;
        }

        .grid-row { display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px; }
        .grid-label { font-size: 11px; color: #888; }

        .grid-doc-ref {
            display: inline-flex; align-items: center; gap: 4px;
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 3px 7px;
            font-size: 11px;
            color: #333;
            width: 100%;
        }
        .grid-doc-ref .x { cursor: pointer; color: #aaa; font-size: 10px; margin-left: auto; }

        /* right sidebar icons */
        .right-sidebar {
            position: fixed;
            right: 24px;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            flex-direction: column;
            gap: 20px;
            color: #555;
            font-size: 20px;
        }
        .sidebar-icon { cursor: pointer; opacity: .6; }
        .sidebar-icon:hover { opacity: 1; }
    </style>
</head>
<body>

<div class="page-label">Files uploaded</div>
<div class="page-note">Only Artwork will have Document References.</div>

<!-- Right sidebar icons -->
<div class="right-sidebar">
    <span class="sidebar-icon" title="List">&#9776;</span>
    <span class="sidebar-icon" title="Columns">&#9707;</span>
    <span class="sidebar-icon" title="Folder">&#128193;</span>
    <span class="sidebar-icon" title="Settings">&#9881;</span>
</div>

<div class="card">

    <!-- Header -->
    <div class="card-header">
        <button class="back-btn">&#8249;</button>
        <div class="upload-icon-box">&#11014;</div>
        <span class="card-title">Artwork_upload</span>
        <span class="due-badge">Due date: 27 June 2025</span>
        <button class="complete-btn">Complete task</button>
    </div>

    <!-- Toolbar -->
    <div class="toolbar">
        <button class="upload-files-btn">&#11014; Upload Files</button>
        <div class="search-box">
            <span style="color:#aaa">&#128269;</span>
            <input type="text" placeholder="Search files" id="searchInput" oninput="filterFiles()">
        </div>
        <button class="filter-btn">File type &#8964;</button>
        <button class="filter-btn" style="padding:8px 10px">&#9965;</button>
        <button class="sort-btn">Sort by &#8964;</button>

        <!-- View toggle -->
        <div class="view-toggle">
            <button class="view-btn" id="btn-list" onclick="setView('list')" title="List view">
                &#8801;
            </button>
            <button class="view-btn active" id="btn-grid" onclick="setView('grid')" title="Grid view">
                &#9638;
            </button>
        </div>
    </div>

    <div class="file-count" id="fileCount">Showing 5 files</div>

    <!-- ════════════ LIST VIEW ════════════ -->
    <div id="list-view">
        <table class="list-table">
            <thead>
                <tr>
                    <th style="width:20px"><input type="checkbox"></th>
                    <th>File name</th>
                    <th>File type</th>
                    <th>Review required</th>
                    <th>Document references</th>
                    <th></th>
                </tr>
            </thead>
            <tbody id="list-body">
                <!-- rows injected by JS -->
            </tbody>
        </table>
    </div>

    <!-- ════════════ GRID VIEW ════════════ -->
    <div id="grid-view">
        <div class="grid-container" id="grid-body">
            <!-- cards injected by JS -->
        </div>
    </div>

</div>

<script>
// ── Data ──────────────────────────────────────────────
const files = [
    { id:1, name:'Design_Brief',        ext:'PDF', size:'250 KB', version:'V1', type:'Artwork', review:true,  docRef:'DC_final.pdf', emoji:'🖼️' },
    { id:2, name:'Documents',           ext:'PDF', size:'250 KB', version:'V1', type:'Artwork', review:true,  docRef:'DC_final.pdf', emoji:'📄' },
    { id:3, name:'User_Research_Notes', ext:'PDF', size:'204 KB', version:'V1', type:'Artwork', review:true,  docRef:'DC_final.pdf', emoji:'🖼️' },
    { id:4, name:'Notes',               ext:'FIG', size:'250 KB', version:'V1', type:'Artwork', review:true,  docRef:'DC_final.pdf', emoji:'📝' },
    { id:5, name:'Notes',               ext:'FIG', size:'250 KB', version:'V1', type:'Others',  review:false, docRef:'',             emoji:'🎨' },
];

const typeOptions = ['Artwork','Documents','Others'];

// ── Render helpers ────────────────────────────────────
function typeSelect(val, extraClass='') {
    const opts = typeOptions.map(o =>
        `<option ${o===val?'selected':''}>${o}</option>`
    ).join('');
    return `<select class="type-select ${extraClass}">${opts}</select>`;
}

function toggle(checked, disabled=false) {
    return `
    <label class="toggle">
        <input type="checkbox" ${checked?'checked':''} ${disabled?'disabled':''}>
        <span class="slider"></span>
    </label>`;
}

function docRefChip(ref, show) {
    if (!show || !ref) return '';
    return `<span class="doc-ref">${ref} <span class="x">&#10005;</span></span>`;
}

// ── List row ──────────────────────────────────────────
function renderListRow(f) {
    return `
    <tr data-name="${f.name.toLowerCase()}">
        <td><input type="checkbox"></td>
        <td>
            <div class="file-info">
                <div class="file-thumb">${f.emoji}</div>
                <div>
                    <div class="file-name-col">
                        ${f.name} <span class="version-badge">${f.version}</span>
                    </div>
                    <div class="file-meta">${f.ext} &bull; ${f.size}</div>
                </div>
            </div>
        </td>
        <td>${typeSelect(f.type)}</td>
        <td>
            <div class="toggle-wrap">
                ${toggle(f.review, !f.review && f.type==='Others')}
                Mark for Review
            </div>
        </td>
        <td>${docRefChip(f.docRef, f.type==='Artwork')}</td>
        <td><button class="kebab">&#8942;</button></td>
    </tr>`;
}

// ── Grid card ─────────────────────────────────────────
function renderGridCard(f) {
    return `
    <div class="grid-card" data-name="${f.name.toLowerCase()}">
        <div class="grid-thumb">
            <input type="checkbox" class="grid-checkbox">
            ${f.emoji}
            <button class="grid-kebab">&#8942;</button>
        </div>
        <div class="grid-body">
            <div class="grid-name">
                ${f.name} <span class="version-badge">${f.version}</span>
            </div>
            <div class="grid-meta">${f.ext} &bull; ${f.size}</div>

            ${typeSelect(f.type, 'grid-type-select')}

            <div class="grid-row">
                <span class="grid-label">Review required</span>
                ${toggle(f.review, !f.review && f.type==='Others')}
            </div>

            ${f.type==='Artwork' && f.docRef ? `
            <div>
                <div class="grid-label" style="margin-bottom:4px">Document reference</div>
                <span class="grid-doc-ref">${f.docRef} <span class="x">&#10005;</span></span>
            </div>` : ''}
        </div>
    </div>`;
}

// ── Initial render ────────────────────────────────────
function renderAll(data) {
    document.getElementById('list-body').innerHTML = data.map(renderListRow).join('');
    document.getElementById('grid-body').innerHTML = data.map(renderGridCard).join('');
    document.getElementById('fileCount').textContent = `Showing ${data.length} files`;
}

renderAll(files);

// ── View toggle ───────────────────────────────────────
let currentView = 'grid';

function setView(v) {
    currentView = v;
    document.getElementById('list-view').style.display = v==='list' ? 'block' : 'none';
    document.getElementById('grid-view').style.display = v==='grid' ? 'block' : 'none';
    document.getElementById('btn-list').classList.toggle('active', v==='list');
    document.getElementById('btn-grid').classList.toggle('active', v==='grid');
}

setView('grid'); // default to grid

// ── Search filter ─────────────────────────────────────
function filterFiles() {
    const q = document.getElementById('searchInput').value.toLowerCase();
    const filtered = files.filter(f => f.name.toLowerCase().includes(q));
    renderAll(filtered);
    setView(currentView);
}
</script>

</body>
</html>
<?php } ?>
