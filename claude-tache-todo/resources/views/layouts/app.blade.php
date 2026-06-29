<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TÂCHE</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,700;1,400;1,500;1,700&family=Courier+Prime:ital,wght@0,400;0,700;1,400&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --bg:        #eae4d6;
            --bg-line:   #d8d2c4;
            --header-bg: #0e0c09;
            --text:      #1a1510;
            --muted:     #9a8d7c;
            --border:    #c8c2b2;
            --accent:    #bf3820;
            --line-h:    40px;

            /* category colours */
            --cat-work:     #a06820;
            --cat-health:   #2e7a50;
            --cat-personal: #bf3820;
            --cat-study:    #2e5cb8;
            --cat-other:    #6e6258;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html, body { height: 100%; }

        body {
            font-family: 'Inter', system-ui, sans-serif;
            font-size: 14px;
            color: var(--text);
            background-color: var(--bg);
            /* Horizontal ruled lines */
            background-image: repeating-linear-gradient(
                to bottom,
                transparent 0px,
                transparent calc(var(--line-h) - 1px),
                var(--bg-line) calc(var(--line-h) - 1px),
                var(--bg-line) var(--line-h)
            );
        }

        .font-serif    { font-family: 'Playfair Display', Georgia, serif; }
        .font-mono     { font-family: 'Courier Prime', 'Courier New', monospace; }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 2px; }

        /* ─── Drawer ─────────────────────── */
        #drawer-overlay {
            position: fixed; inset: 0;
            background: rgba(10,8,5,0.6);
            backdrop-filter: blur(2px);
            z-index: 40;
            opacity: 0; pointer-events: none;
            transition: opacity 0.25s;
        }
        #drawer-overlay.open { opacity: 1; pointer-events: auto; }

        #task-drawer {
            position: fixed; top: 0; right: 0; bottom: 0;
            width: 420px;
            background: #171410;
            border-left: 1px solid #2e2820;
            z-index: 50;
            transform: translateX(100%);
            transition: transform 0.3s cubic-bezier(0.4,0,0.2,1);
            display: flex; flex-direction: column;
            overflow-y: auto;
        }
        #task-drawer.open { transform: translateX(0); }

        /* ─── Delete modal ───────────────── */
        #delete-modal {
            position: fixed; inset: 0;
            background: rgba(5,4,3,0.8);
            backdrop-filter: blur(4px);
            z-index: 60;
            display: flex; align-items: center; justify-content: center;
            opacity: 0; pointer-events: none;
            transition: opacity 0.2s;
        }
        #delete-modal.open { opacity: 1; pointer-events: auto; }

        /* ─── Drawer form fields ─────────── */
        .d-input {
            width: 100%;
            background: transparent;
            border: none;
            border-bottom: 1px solid rgba(255,255,255,0.12);
            color: rgba(255,255,255,0.85);
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            padding: 10px 0;
            outline: none;
            transition: border-color 0.15s;
        }
        .d-input:focus { border-bottom-color: rgba(255,255,255,0.35); }
        .d-input::placeholder { color: rgba(255,255,255,0.2); }

        .d-label {
            display: block;
            font-size: 10px; font-weight: 600;
            letter-spacing: 0.1em; text-transform: uppercase;
            color: rgba(255,255,255,0.3);
            margin-bottom: 8px;
        }

        /* ─── Tag pills (drawer) ─────────── */
        .d-pill {
            padding: 4px 12px; border-radius: 2px;
            font-size: 11px; font-weight: 600;
            letter-spacing: 0.07em; text-transform: uppercase;
            cursor: pointer;
            border: 1px solid rgba(255,255,255,0.15);
            color: rgba(255,255,255,0.4);
            transition: all 0.15s;
            background: transparent;
        }
        .d-pill:hover { border-color: rgba(255,255,255,0.3); color: rgba(255,255,255,0.65); }
        .d-pill.on-work     { border-color: #c08030; color: #d09040; background: rgba(160,104,32,0.15); }
        .d-pill.on-health   { border-color: #3a9060; color: #50b070; background: rgba(46,122,80,0.15); }
        .d-pill.on-personal { border-color: #c04030; color: #d05040; background: rgba(191,56,32,0.15); }
        .d-pill.on-study    { border-color: #4070d0; color: #6090e0; background: rgba(46,92,184,0.15); }
        .d-pill.on-other    { border-color: #7a6e60; color: #9a8e80; background: rgba(110,98,88,0.15); }
        .d-pill.on-low          { border-color: #3a9060; color: #50b070; background: rgba(46,122,80,0.15); }
        .d-pill.on-medium       { border-color: #c08030; color: #d09040; background: rgba(160,104,32,0.15); }
        .d-pill.on-high         { border-color: #c04030; color: #d05040; background: rgba(191,56,32,0.15); }
        .d-pill.on-pending      { border-color: rgba(255,255,255,0.3); color: rgba(255,255,255,0.7); background: rgba(255,255,255,0.06); }
        .d-pill.on-in_progress  { border-color: #4070d0; color: #6090e0; background: rgba(46,92,184,0.15); }
        .d-pill.on-completed    { border-color: #3a9060; color: #50b070; background: rgba(46,122,80,0.15); }

        /* ─── Category badge (task list) ─── */
        .cat-badge {
            display: inline-flex; align-items: center;
            padding: 2px 8px;
            border: 1px solid currentColor;
            border-radius: 2px;
            font-size: 10px; font-weight: 700;
            letter-spacing: 0.1em; text-transform: uppercase;
            font-family: 'Inter', sans-serif;
            white-space: nowrap;
        }
        .cat-work     { color: var(--cat-work); }
        .cat-health   { color: var(--cat-health); }
        .cat-personal { color: var(--cat-personal); }
        .cat-study    { color: var(--cat-study); }
        .cat-other    { color: var(--cat-other); }
    </style>
</head>
<body>

{{-- ══════════════════════════════════════════════
     HEADER
══════════════════════════════════════════════ --}}
<header style="background: var(--header-bg); position: sticky; top: 0; z-index: 30;">
    <div style="max-width: 900px; margin: 0 auto; padding: 0 40px; height: 64px; display: flex; align-items: center; justify-content: space-between;">

        {{-- Logo --}}
        <a href="{{ route('todos.index') }}" style="text-decoration:none; display:flex; align-items:baseline; gap:0; line-height:1;">
            <span style="font-family:'Playfair Display',serif; font-weight:700; font-size:1.35rem; color:#fff; letter-spacing:0.05em;">TÂ</span><span style="font-family:'Playfair Display',serif; font-weight:400; font-style:italic; font-size:1.35rem; color:var(--accent); letter-spacing:0.05em;">CHE</span>
        </a>

        {{-- Date --}}
        <span style="font-size:10px; font-weight:500; letter-spacing:0.12em; color:rgba(255,255,255,0.35); text-transform:uppercase;">
            {{ now()->format('l, d F Y') }}
        </span>
    </div>
</header>

{{-- Main wrapper --}}
<div style="max-width: 900px; margin: 0 auto; padding: 0 40px;">
    @yield('content')
</div>

{{-- ══════════════════════════════════════════════
     RIGHT DRAWER  (Add / Edit task)
══════════════════════════════════════════════ --}}
<div id="drawer-overlay" onclick="closeDrawer()"></div>
<div id="task-drawer">
    <div style="padding: 40px 36px; display:flex; flex-direction:column; height:100%;">

        {{-- Title --}}
        <div style="margin-bottom: 36px;">
            <p style="font-family:'Playfair Display',serif; font-size:2rem; font-weight:400; line-height:1.2; color:rgba(255,255,255,0.88);">
                <span id="d-verb">New</span><br>
                <em id="d-noun" style="font-style:italic; color:var(--accent);">task</em>
            </p>
        </div>

        <form id="d-form" method="POST" style="display:flex; flex-direction:column; flex:1; gap:24px;">
            @csrf
            <input type="hidden" name="_method" id="d-method" value="POST">

            <div>
                <input type="text" name="title" id="d-title" required
                       class="d-input font-serif"
                       style="font-size:1rem;"
                       placeholder="What task is to be done?">
            </div>

            <div>
                <textarea name="description" id="d-desc" rows="3"
                          class="d-input" style="resize:none;"
                          placeholder="Add a note or additional info…"></textarea>
            </div>

            <div>
                <span class="d-label">Category</span>
                <div style="display:flex; gap:8px; flex-wrap:wrap;">
                    @foreach(['work','health','personal','study','other'] as $cat)
                    <button type="button" class="d-pill" data-g="category" data-v="{{ $cat }}"
                            onclick="pickTag(this,'category')">{{ ucfirst($cat) }}</button>
                    @endforeach
                </div>
                <input type="hidden" name="category" id="d-category" value="work">
            </div>

            <div>
                <span class="d-label">Priority</span>
                <div style="display:flex; gap:8px;">
                    @foreach(['low','medium','high'] as $p)
                    <button type="button" class="d-pill" data-g="priority" data-v="{{ $p }}"
                            onclick="pickTag(this,'priority')">{{ ucfirst($p) }}</button>
                    @endforeach
                </div>
                <input type="hidden" name="priority" id="d-priority" value="medium">
            </div>

            <div>
                <span class="d-label">Status</span>
                <div style="display:flex; gap:8px; flex-wrap:wrap;">
                    @foreach(['pending'=>'To Do','in_progress'=>'In Progress','completed'=>'Done'] as $v=>$l)
                    <button type="button" class="d-pill" data-g="status" data-v="{{ $v }}"
                            onclick="pickTag(this,'status')">{{ $l }}</button>
                    @endforeach
                </div>
                <input type="hidden" name="status" id="d-status" value="pending">
            </div>

            <div>
                <span class="d-label">Due date</span>
                <input type="date" name="due_date" id="d-due" class="d-input" style="color-scheme:dark;">
            </div>

            <div style="margin-top:auto; display:flex; gap:10px; padding-top:8px;">
                <button type="button" onclick="closeDrawer()"
                        style="flex:1; padding:12px; border-radius:2px; background:rgba(255,255,255,0.06); color:rgba(255,255,255,0.4); font-size:13px; font-weight:600; letter-spacing:0.05em; border:none; cursor:pointer; text-transform:uppercase;">
                    Cancel
                </button>
                <button type="submit"
                        style="flex:2; padding:12px; border-radius:2px; background:rgba(255,255,255,0.88); color:#171410; font-size:13px; font-weight:700; letter-spacing:0.05em; border:none; cursor:pointer; text-transform:uppercase; transition: opacity 0.15s;"
                        onmouseover="this.style.opacity='0.9'" onmouseout="this.style.opacity='1'">
                    Save Task
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ══════════════════════════════════════════════
     DELETE MODAL
══════════════════════════════════════════════ --}}
<div id="delete-modal" onclick="if(event.target===this)closeDeleteModal()">
    <div style="background:var(--bg); border:1px solid var(--border); border-radius:2px; padding:36px; width:360px; max-width:90vw;">
        <p style="font-family:'Playfair Display',serif; font-size:1.75rem; font-weight:400; line-height:1.2; color:var(--text); margin-bottom:12px;">
            Delete<br><em style="font-style:italic; color:var(--accent);">task?</em>
        </p>
        <p style="font-size:13px; color:var(--muted); margin-bottom:6px;">This action cannot be undone.</p>
        <p id="del-name" style="font-size:13px; font-weight:600; color:var(--text); margin-bottom:28px;"></p>
        <div style="display:flex; gap:10px;">
            <button onclick="closeDeleteModal()"
                    style="flex:1; padding:10px; border:1px solid var(--border); background:transparent; border-radius:2px; font-size:12px; font-weight:600; letter-spacing:0.06em; text-transform:uppercase; color:var(--muted); cursor:pointer;">
                Cancel
            </button>
            <form id="del-form" method="POST" style="flex:1;">
                @csrf @method('DELETE')
                <button type="submit"
                        style="width:100%; padding:10px; border:none; background:var(--accent); border-radius:2px; font-size:12px; font-weight:700; letter-spacing:0.06em; text-transform:uppercase; color:#fff; cursor:pointer;">
                    Delete
                </button>
            </form>
        </div>
    </div>
</div>

@stack('scripts')

<script>
// ── Drawer ────────────────────────────
function openCreateDrawer() {
    document.getElementById('d-verb').textContent = 'New';
    document.getElementById('d-form').action = '{{ route("todos.store") }}';
    document.getElementById('d-method').value = 'POST';
    document.getElementById('d-title').value = '';
    document.getElementById('d-desc').value = '';
    document.getElementById('d-due').value = '';
    setTag('category','work'); setTag('priority','medium'); setTag('status','pending');
    showDrawer();
}
function openEditDrawer(id, title, desc, cat, priority, status, due) {
    document.getElementById('d-verb').textContent = 'Edit';
    document.getElementById('d-form').action = '/todos/' + id;
    document.getElementById('d-method').value = 'PUT';
    document.getElementById('d-title').value = title;
    document.getElementById('d-desc').value = desc || '';
    document.getElementById('d-due').value = due || '';
    setTag('category', cat); setTag('priority', priority); setTag('status', status);
    showDrawer();
}
function showDrawer() {
    document.getElementById('task-drawer').classList.add('open');
    document.getElementById('drawer-overlay').classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeDrawer() {
    document.getElementById('task-drawer').classList.remove('open');
    document.getElementById('drawer-overlay').classList.remove('open');
    document.body.style.overflow = '';
}

// ── Tag pills ──────────────────────────
function pickTag(el, group) { setTag(group, el.dataset.v); }
function setTag(group, value) {
    document.querySelectorAll(`[data-g="${group}"]`).forEach(b => {
        b.className = 'd-pill';
    });
    const t = document.querySelector(`[data-g="${group}"][data-v="${value}"]`);
    if (t) t.classList.add('on-' + value);
    document.getElementById('d-' + group).value = value;
}

// ── Delete modal ───────────────────────
function openDeleteModal(id, title) {
    document.getElementById('del-form').action = '/todos/' + id;
    document.getElementById('del-name').textContent = '"' + title + '"';
    document.getElementById('delete-modal').classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeDeleteModal() {
    document.getElementById('delete-modal').classList.remove('open');
    document.body.style.overflow = '';
}
</script>
</body>
</html>
