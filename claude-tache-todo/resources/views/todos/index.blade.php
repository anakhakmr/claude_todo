@extends('layouts.app')

@section('content')

{{-- ══════════════ HERO ══════════════ --}}
<div style="padding: 48px 0 24px;">
    <h1 style="font-family:'Playfair Display',serif; font-size:clamp(2rem,3.5vw,2.75rem); font-weight:400; color:var(--text); line-height:1.25;">
        Today's&thinsp;<em style="font-style:italic; font-weight:700; color:var(--accent);">work</em>,<br>
        elegantly done.
    </h1>
    <p style="margin-top:10px; font-size:11px; font-weight:600; letter-spacing:0.14em; text-transform:uppercase; color:var(--muted);">
        A place for what matters
    </p>
</div>

{{-- ══════════════ INPUT ROW ══════════════ --}}
<div style="display:flex; border:1.5px solid var(--text); border-radius:2px; margin-bottom:40px; overflow:hidden; background:var(--bg);">

    {{-- Search / quick input --}}
    <div style="flex:1; display:flex; align-items:center; padding:0 16px; gap:10px;">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24"
             stroke="currentColor" stroke-width="1.8" style="color:var(--muted); flex-shrink:0;">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 111 11a6 6 0 0116 0z"/>
        </svg>
        <input type="text" id="q-search" placeholder="Add a new task…"
               oninput="liveFilter(this.value)"
               style="flex:1; background:transparent; border:none; outline:none; font-size:14px; color:var(--text); padding:14px 0; font-family:'Inter',sans-serif;">
    </div>

    {{-- Sort label --}}
    <button onclick="cycleSortTodos()"
            style="border-left:1.5px solid var(--text); padding:0 20px; font-size:11px; font-weight:600; letter-spacing:0.1em; color:var(--muted); background:transparent; border-top:none; border-bottom:none; border-right:none; cursor:pointer; white-space:nowrap; display:flex; align-items:center; gap:6px; text-transform:uppercase; transition: color 0.15s;"
            onmouseover="this.style.color='var(--text)'" onmouseout="this.style.color='var(--muted)'"
            id="sort-btn" title="Sort tasks">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7h18M6 12h12M10 17h4"/>
        </svg>
        — None
    </button>

    {{-- Add --}}
    <button onclick="openCreateDrawer()"
            style="border-left:1.5px solid var(--text); background:var(--text); color:var(--bg); padding:0 24px; font-size:12px; font-weight:700; letter-spacing:0.1em; text-transform:uppercase; cursor:pointer; border-top:none; border-bottom:none; border-right:none; transition:opacity 0.15s; white-space:nowrap;"
            onmouseover="this.style.opacity='0.85'" onmouseout="this.style.opacity='1'">
        + Add
    </button>
</div>

{{-- Flash --}}
@if(session('success'))
<div style="margin-bottom:20px; padding:10px 16px; background:rgba(46,122,80,0.1); border:1px solid rgba(46,122,80,0.25); border-radius:2px; font-size:13px; color:#2e7a50; display:flex; align-items:center; gap:8px;">
    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
    {{ session('success') }}
</div>
@endif

{{-- ══════════════ STATS ══════════════ --}}
<div style="margin-bottom:8px;">
    <div style="display:flex; align-items:flex-end; gap:48px;">
        <div>
            <div style="font-family:'Playfair Display',serif; font-size:2.25rem; font-weight:700; color:var(--text); line-height:1;">{{ $counts['all'] }}</div>
            <div style="font-size:10px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:var(--muted); margin-top:4px;">Total</div>
        </div>
        <div>
            <div style="font-family:'Playfair Display',serif; font-size:2.25rem; font-weight:700; color:var(--text); line-height:1;">{{ $counts['done'] }}</div>
            <div style="font-size:10px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:var(--muted); margin-top:4px;">Done</div>
        </div>
        <div>
            <div style="font-family:'Playfair Display',serif; font-size:2.25rem; font-weight:700; color:var(--text); line-height:1;">{{ $counts['remaining'] }}</div>
            <div style="font-size:10px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:var(--muted); margin-top:4px;">Remaining</div>
        </div>
    </div>
    {{-- Red accent bar --}}
    <div style="margin-top:14px; height:2px; width:120px; background:var(--accent);"></div>
</div>

{{-- ══════════════ FILTER TABS ══════════════ --}}
@php $f = $filter ?? 'all'; @endphp
<div style="display:flex; align-items:center; gap:28px; margin-top:20px; margin-bottom:0; border-bottom:1px solid var(--border); padding-bottom:0;">
    @foreach(['all'=>'All','active'=>'Active','done'=>'Done'] as $key=>$label)
    @php $isActive = $f === $key; @endphp
    <a href="{{ route('todos.index', ['filter'=>$key]) }}"
       style="font-size:12px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; text-decoration:none; padding-bottom:10px; display:inline-block; border-bottom:{{ $isActive ? '2px solid var(--accent)' : '2px solid transparent' }}; color:{{ $isActive ? 'var(--text)' : 'var(--muted)' }}; transition: color 0.15s; margin-bottom:-1px;">
        {{ $label }}
    </a>
    @endforeach
</div>

{{-- ══════════════ TASK LIST ══════════════ --}}
<div style="margin-top:4px;">
    <div style="padding: 10px 0 4px; font-size:10px; font-weight:600; letter-spacing:0.12em; text-transform:uppercase; color:var(--muted);">
        Tasks
    </div>

    <div id="task-list">
        @forelse($todos as $todo)
        @php
            $done = $todo->status === 'completed';
            $cat  = $todo->category ?? 'other';
            $catLabel = strtoupper($cat);
        @endphp

        <div class="task-row" data-title="{{ strtolower($todo->title) }}" data-due="{{ $todo->due_date?->format('Y-m-d') ?? '' }}"
             style="display:flex; align-items:center; gap:16px; padding:14px 0; border-bottom:1px solid var(--border); position:relative;">

            {{-- Checkbox --}}
            <form action="{{ route('todos.toggle', $todo) }}" method="POST" style="flex-shrink:0;">
                @csrf @method('PATCH')
                <button type="submit"
                        style="width:16px; height:16px; border:1.5px solid {{ $done ? 'var(--text)' : 'var(--border)' }}; border-radius:2px; background:{{ $done ? 'var(--text)' : 'transparent' }}; cursor:pointer; display:flex; align-items:center; justify-content:center; padding:0; transition:all 0.15s; flex-shrink:0;"
                        title="Toggle">
                    @if($done)
                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" fill="none" viewBox="0 0 24 24" stroke="#eae4d6" stroke-width="3.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    @endif
                </button>
            </form>

            {{-- Title --}}
            <span style="flex:1; font-family:'Courier Prime','Courier New',monospace; font-size:14px; color:{{ $done ? 'var(--muted)' : 'var(--text)' }}; {{ $done ? 'text-decoration:line-through;' : '' }} transition:color 0.15s;">
                {{ $todo->title }}
            </span>

            {{-- Due date --}}
            @if($todo->due_date)
            @php $overdue = $todo->due_date->isPast() && !$done; @endphp
            <span style="font-size:11px; color:{{ $overdue ? 'var(--accent)' : 'var(--muted)' }}; font-variant-numeric:tabular-nums; white-space:nowrap;">
                {{ $todo->due_date->format('d M') }}
            </span>
            @endif

            {{-- Category badge --}}
            <span class="cat-badge cat-{{ $cat }}">{{ $catLabel }}</span>

            {{-- Row actions (hover) --}}
            <div class="row-actions" style="display:flex; align-items:center; gap:4px; position:absolute; right:-4px; opacity:0; transition:opacity 0.15s; background:var(--bg); padding-left:8px;">
                <button onclick="openEditDrawer(
                            {{ $todo->id }},
                            {{ json_encode($todo->title) }},
                            {{ json_encode($todo->description) }},
                            '{{ $cat }}',
                            '{{ $todo->priority }}',
                            '{{ $todo->status }}',
                            '{{ $todo->due_date?->format('Y-m-d') }}'
                        )"
                        style="width:28px; height:28px; border:none; background:transparent; cursor:pointer; display:flex; align-items:center; justify-content:center; border-radius:2px; color:var(--muted); transition:all 0.15s;"
                        onmouseover="this.style.background='var(--border)'; this.style.color='var(--text)'"
                        onmouseout="this.style.background='transparent'; this.style.color='var(--muted)'"
                        title="Edit">
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </button>
                <button onclick="openDeleteModal({{ $todo->id }}, {{ json_encode($todo->title) }})"
                        style="width:28px; height:28px; border:none; background:transparent; cursor:pointer; display:flex; align-items:center; justify-content:center; border-radius:2px; color:var(--muted); transition:all 0.15s;"
                        onmouseover="this.style.background='rgba(191,56,32,0.1)'; this.style.color='var(--accent)'"
                        onmouseout="this.style.background='transparent'; this.style.color='var(--muted)'"
                        title="Delete">
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Hover show actions via JS --}}
        <style>
        .task-row:hover .row-actions { opacity: 1 !important; }
        </style>
        @empty

        {{-- Empty state --}}
        <div style="padding:60px 0; text-align:center;">
            <p style="font-family:'Playfair Display',serif; font-size:1.5rem; font-weight:400; color:var(--muted); margin-bottom:8px;">
                No <em style="font-style:italic; color:var(--accent);">tasks</em> yet.
            </p>
            <p style="font-size:13px; color:var(--border); margin-bottom:24px;">Start by adding something to your day.</p>
            <button onclick="openCreateDrawer()"
                    style="padding:10px 24px; background:var(--text); color:var(--bg); border:none; border-radius:2px; font-size:12px; font-weight:700; letter-spacing:0.1em; text-transform:uppercase; cursor:pointer;">
                + Add Task
            </button>
        </div>
        @endforelse
    </div>
</div>

<div style="height:80px;"></div>
@endsection

@push('scripts')
<script>
// ── Live search filter ────────────────
function liveFilter(q) {
    const s = q.toLowerCase().trim();
    document.querySelectorAll('.task-row').forEach(row => {
        row.style.display = (!s || (row.dataset.title||'').includes(s)) ? '' : 'none';
    });
}

// ── Sort cycle (due date asc/desc/default) ─
const sorts = ['none','asc','desc'];
let sortIdx = 0;
const sortLabels = { none:'— None', asc:'↑ Date', desc:'↓ Date' };

function cycleSortTodos() {
    sortIdx = (sortIdx + 1) % sorts.length;
    const mode = sorts[sortIdx];
    document.getElementById('sort-btn').innerHTML =
        `<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7h18M6 12h12M10 17h4"/></svg>` +
        sortLabels[mode];

    const list = document.getElementById('task-list');
    const rows = Array.from(list.querySelectorAll('.task-row'));
    if (mode === 'none') {
        rows.sort((a,b) => 0); // keep server order — re-append in existing order
    } else {
        rows.sort((a,b) => {
            const da = a.dataset.due || (mode==='asc' ? '9999' : '0000');
            const db = b.dataset.due || (mode==='asc' ? '9999' : '0000');
            return mode === 'asc' ? da.localeCompare(db) : db.localeCompare(da);
        });
    }
    rows.forEach(r => list.appendChild(r));
}
</script>
@endpush
