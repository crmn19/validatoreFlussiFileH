@extends($layout)

@push('style')
    <style>
        .flussi-h-validator { --charcoal: #4C184E; --paper: #fff; --ink: #252b2d; --muted: #6c5a6d; --line: #e1e8f0; --success: #28a745; --error: #9a2d2d; --info: #36a3f7; --info-ink: #155b91; --info-soft: #f0f8ff; color: var(--ink); font-size: 16px; line-height: 1.5; }
        /* Superficie bianca "sospesa", come il pannello di lavoro nell'interfaccia di riferimento. */
        .flussi-h-validator main { width: min(1400px, calc(100% - 32px)); margin: 48px auto; padding: 40px; border-radius: 6px; background: var(--paper); box-shadow: 0 10px 30px rgba(31, 40, 42, .08); box-sizing: border-box; }
        .flussi-h-validator .page-intro { margin: 0 0 24px; }
        .flussi-h-validator .page-intro h1 { margin: 0; color: var(--charcoal); font-size: 2.35em; font-weight: 750; line-height: 1.2; }
        .flussi-h-validator .page-intro p { margin: 7px 0 0; color: var(--muted); font-size: .95em; }
        .flussi-h-validator .notice { margin: 18px 0 0; padding: 14px 16px; border-left: 4px solid #4C184E; border-radius: 4px; color: #4C184E; background: #fafafa; font-size: .9em; line-height: 1.5; }
        .flussi-h-validator .card { overflow: hidden; border: 1px solid var(--line); border-radius: 12px; background: var(--paper); box-shadow: 0 8px 24px rgba(31, 40, 42, .06); }
        .flussi-h-validator .card-head { display: flex; justify-content: space-between; gap: 18px; align-items: center; padding: 20px 28px; border-bottom: 1px solid var(--line); }
        .flussi-h-validator .card-head h2 { margin: 0; color: var(--charcoal); font-size: 2.35em; font-weight: 750; line-height: 1.2; letter-spacing: .025em; }
        .flussi-h-validator .card-head p { margin: 4px 0 0; color: var(--ink); font-size: .86em; }
        .flussi-h-validator .required-files { flex: 0 0 auto; color: var(--muted); font-size: .82em; }
        .flussi-h-validator form { padding: 30px; }
        .flussi-h-validator .upload-step { display: flex; justify-content: space-between; align-items: center; gap: 18px; margin: 0 0 22px; }
        .flussi-h-validator .upload-step-title { display: flex; min-width: 0; align-items: center; gap: 14px; color: var(--ink); font-size: 1em; font-weight: 700; }
        .flussi-h-validator .step-number { display: inline-flex; width: 42px; height: 42px; flex: 0 0 auto; justify-content: center; align-items: center; border-radius: 50%; color: #fff; background: var(--charcoal); font-size: .94em; font-weight: 700; }
        .flussi-h-validator .file-count { flex: 0 0 auto; padding: 8px 14px; border-radius: 999px; color: var(--info-ink); background: var(--info-soft); font-size: .84em; font-weight: 650; }
        .flussi-h-validator .validator-layout { display: grid; grid-template-columns: minmax(0, 1fr) 300px; gap: 20px; align-items: start; }
        .flussi-h-validator .validator-main { min-width: 0; }
        .flussi-h-validator .validator-aside { display: flex; min-width: 0; flex-direction: column; gap: 16px; margin-top: 64px; }
        .flussi-h-validator .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
        .flussi-h-validator .upload { position: relative; display: flex; min-height: 270px; padding: 22px; flex-direction: column; justify-content: flex-start; align-items: stretch; border: 1px dashed #4C184E; border-radius: 14px; background: #fafafa; text-align: left; transition: .15s ease; }
        .flussi-h-validator .upload:hover, .flussi-h-validator .upload:focus-within, .flussi-h-validator .upload.is-dragging { border-color: #4C184E; background: #f5f2f6; }
        /* File selezionato indica solo la presenza del file, non la sua validità. */
        .flussi-h-validator .upload.has-file { border: 1px solid #c9ddec; background: #f3f8fd; }
        .flussi-h-validator .upload.has-file:hover, .flussi-h-validator .upload.has-file:focus-within, .flussi-h-validator .upload.has-file.is-dragging { border-color: var(--info); background: #edf5fc; }
        .flussi-h-validator .upload:focus-within { outline: 2px solid var(--charcoal); outline-offset: 3px; }
        .flussi-h-validator .upload input[type=file] { position: absolute; z-index: 1; inset: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; }
        .flussi-h-validator .upload-head { display: flex; min-width: 0; align-items: center; gap: 12px; }
        .flussi-h-validator .upload-icon-wrap { display: inline-flex; width: 48px; height: 48px; flex: 0 0 auto; justify-content: center; align-items: center; border: 1px solid #e1e8f0; border-radius: 12px; color: var(--charcoal); background: #fff; }
        .flussi-h-validator .upload-icon { width: 25px; height: 25px; }
        .flussi-h-validator .upload-title { min-width: 0; }
        .flussi-h-validator .upload strong { display: block; margin: 0; color: var(--ink); font-size: 1em; }
        .flussi-h-validator .upload small { display: block; margin: 2px 0 0; color: var(--muted); font-size: .82em; line-height: 1.5; }
        .flussi-h-validator .extension-badge { margin-left: auto; padding: 5px 9px; border: 1px solid #e1e8f0; border-radius: 9px; color: #526276; background: #fff; font-size: .78em; font-weight: 700; }
        .flussi-h-validator .upload-content { display: flex; flex: 1 1 auto; flex-direction: column; justify-content: center; align-items: center; padding: 20px 0 2px; text-align: center; }
        .flussi-h-validator .cloud-icon { width: 48px; height: 48px; margin-bottom: 9px; color: #b78abc; }
        .flussi-h-validator .upload-field { min-width: 0; }
        .flussi-h-validator .file-format { display: flex; margin: 8px 3px 0; align-items: center; gap: 6px; color: var(--muted); font-size: .78em; }
        .flussi-h-validator .file-format svg { width: 15px; height: 15px; flex: 0 0 auto; }
        .flussi-h-validator .file-format strong { color: var(--charcoal); }
        .flussi-h-validator .drop-prompt { display: block; margin-bottom: 12px; color: var(--muted); font-size: .9em; line-height: 1.5; }
        .flussi-h-validator .browse-button { display: inline-block; padding: 8px 16px; border: 1px solid #4C184E; border-radius: 9px; color: #fff; background: #4C184E; font-size: .9em; font-weight: 700; }
        .flussi-h-validator .file-selected { display: none; min-width: 0; align-items: center; gap: 12px; margin-top: auto; padding: 13px 14px; border: 1px solid #e1e8f0; border-radius: 11px; background: #fff; }
        .flussi-h-validator .upload.has-file .upload-content { display: none; }
        .flussi-h-validator .upload.has-file .file-selected { display: flex; }
        .flussi-h-validator .file-check { display: inline-flex; width: 42px; height: 42px; flex: 0 0 auto; justify-content: center; align-items: center; border-radius: 9px; color: var(--info-ink); background: #e0f0ff; }
        .flussi-h-validator .file-check svg { width: 22px; height: 22px; }
        .flussi-h-validator .file-selected-copy { min-width: 0; }
        .flussi-h-validator .file-name { max-width: 100%; overflow-wrap: anywhere; color: var(--ink); font-size: .88em; font-weight: 650; }
        .flussi-h-validator .file-selected small { color: var(--info-ink); }
        .flussi-h-validator .upload-hint { display: none; margin: 12px 2px 0; align-items: center; gap: 6px; color: var(--charcoal); font-size: .8em; font-weight: 650; }
        .flussi-h-validator .upload.has-file .upload-hint { display: flex; }
        .flussi-h-validator .upload-hint svg { width: 15px; height: 15px; flex: 0 0 auto; }
        .flussi-h-validator .errors { margin: 0 28px; padding: 15px 18px; border-left: 4px solid var(--error); border-radius: 8px; color: #7e2020; background: #fff0f0; }
        .flussi-h-validator .upload-error { margin: 8px 3px 0; color: var(--error); font-size: .82em; white-space: pre-line; }
        .flussi-h-validator .upload-dialog { width: min(440px, calc(100% - 40px)); box-sizing: border-box; overflow: hidden; padding: 28px; border: 0; border-radius: 14px; color: var(--ink); background: #fff; box-shadow: 0 20px 70px rgba(0, 0, 0, .25); }
        /* Simbolo di attenzione decorativo sullo sfondo, dietro testo e pulsante. */
        .flussi-h-validator .upload-dialog::before { content: '!'; position: absolute; top: -18px; right: -18px; display: flex; width: 170px; height: 170px; box-sizing: border-box; align-items: center; justify-content: center; border: 10px solid currentColor; border-radius: 50%; color: var(--charcoal); opacity: .08; font-size: 130px; font-weight: 800; line-height: 1; pointer-events: none; }
        .flussi-h-validator .upload-dialog > * { position: relative; z-index: 1; }
        .flussi-h-validator .upload-dialog::backdrop { background: rgba(25, 16, 26, .55); }
        .flussi-h-validator .upload-dialog h3 { margin: 0 0 12px; color: var(--charcoal); font-size: 1.3em; }
        .flussi-h-validator .upload-dialog p { margin: 0 0 24px; line-height: 1.6; white-space: pre-line; }
        .flussi-h-validator .upload-dialog button { min-width: 0; min-height: 44px; padding: 10px 20px; font-size: .95em; float: right; }
        .flussi-h-validator .actions { display: flex; justify-content: flex-end; gap: 20px; align-items: center; margin-top: 24px; }
        .flussi-h-validator .options-section { margin-top: 48px; padding: 18px 20px 20px; border: 1px solid #e1e8f0; border-radius: 12px; background: #fff; }
        .flussi-h-validator--embedded .options-section { margin-top: 8px; }
        .flussi-h-validator .options-title { display: flex; align-items: center; gap: 14px; margin: 0; color: var(--ink); font-size: 1em; font-weight: 700; }
        .flussi-h-validator .options-title .step-number { width: 38px; height: 38px; font-size: .98em; }
        .flussi-h-validator .options { display: flex; align-items: flex-start; gap: 10px; margin: 16px 0 0; padding: 13px 15px; border: 1px solid #e1e8f0; border-radius: 9px; color: var(--muted); background: #fafbfc; font-size: .88em; }
        .flussi-h-validator .options input { margin-top: 4px; accent-color: var(--charcoal); }
        .flussi-h-validator .summary-card { padding: 18px; border: 1px solid #e1e8f0; border-radius: 12px; background: #fff; }
        .flussi-h-validator .summary-title { margin: 0 0 14px; color: var(--ink); font-size: 1em; font-weight: 700; }
        .flussi-h-validator .summary-files { display: flex; flex-direction: column; gap: 12px; }
        .flussi-h-validator .summary-file { display: grid; grid-template-columns: 18px minmax(0, 1fr) auto; gap: 8px; align-items: center; color: var(--ink); font-size: .78em; }
        .flussi-h-validator .summary-file-icon { display: inline-flex; width: 16px; height: 16px; justify-content: center; align-items: center; border: 1.5px solid #b8c3d1; border-radius: 50%; color: transparent; }
        .flussi-h-validator .summary-file-icon svg { display: none; width: 11px; height: 11px; }
        .flussi-h-validator .summary-file.is-ready .summary-file-icon { border-color: var(--info-ink); color: #fff; background: var(--info-ink); }
        .flussi-h-validator .summary-file.is-ready .summary-file-icon svg { display: block; }
        .flussi-h-validator .summary-file.is-ready [data-summary-state] { color: var(--info-ink); font-weight: 700; }
        .flussi-h-validator .summary-file-label { color: var(--ink); }
        .flussi-h-validator .summary-divider { height: 1px; margin: 14px 0; background: #e7ebf0; }
        .flussi-h-validator .summary-detail { display: flex; justify-content: space-between; gap: 12px; margin-top: 10px; color: var(--ink); font-size: .76em; }
        .flussi-h-validator .summary-detail strong { color: var(--ink); font-weight: 650; text-align: right; }
        .flussi-h-validator .summary-detail strong.is-error { color: var(--error); }
        .flussi-h-validator .summary-detail strong.is-warning { color: #885900; }
        .flussi-h-validator .summary-detail strong.is-success { color: #218838; }
        .flussi-h-validator .pair-warning { margin: 14px 0 0; padding: 12px; border-left: 3px solid var(--error); border-radius: 6px; color: #7e2020; background: #fff0f0; font-size: .8em; line-height: 1.5; }
        .flussi-h-validator .pair-warning strong { display: block; margin-bottom: 4px; }
        .flussi-h-validator .pair-warning[hidden] { display: none; }
        .flussi-h-validator .summary-card .actions { margin-top: 18px; }
        .flussi-h-validator .summary-card button { width: 100%; min-width: 0; min-height: 48px; padding: 12px 14px; font-size: .9em; }
        .flussi-h-validator .summary-card .button-step { display: inline-flex; width: 23px; height: 23px; flex: 0 0 auto; align-items: center; justify-content: center; border: 1px solid currentColor; border-radius: 50%; font-size: .8em; font-weight: 700; line-height: 1; }
        .flussi-h-validator .summary-hint { margin: 10px 0 0; color: var(--muted); font-size: .73em; text-align: center; }
        .flussi-h-validator .download-status { margin: 12px 0 0; padding: 10px 12px; border-radius: 8px; color: var(--info-ink); background: var(--info-soft); font-size: .78em; line-height: 1.45; }
        .flussi-h-validator .download-status.is-success { color: #236b3d; background: #eef9f1; }
        .flussi-h-validator .download-status.is-warning { color: #885900; background: #fff8e6; }
        .flussi-h-validator .download-status.is-error { color: #7e2020; background: #fff0f0; }
        .flussi-h-validator .download-status[hidden] { display: none; }
        .flussi-h-validator .aside-note { display: flex; align-items: flex-start; gap: 10px; margin: 0; padding: 12px 13px; border: 1px solid #eaddec; border-radius: 10px; color: var(--muted); background: #faf7fb; font-size: .78em; line-height: 1.5; }
        .flussi-h-validator .aside-note-icon { width: 21px; height: 21px; flex: 0 0 auto; margin-top: 1px; color: var(--charcoal); }
        .flussi-h-validator .aside-note-copy { min-width: 0; }
        .flussi-h-validator .aside-note-title { display: block; margin-bottom: 4px; color: var(--charcoal); font-size: 1em; }
        .flussi-h-validator .support-note { margin-top: 16px; }
        .flussi-h-validator button { display: inline-flex; min-width: 250px; min-height: 56px; box-sizing: border-box; flex: 0 0 auto; justify-content: center; align-items: center; gap: 10px; padding: 15px 26px; border: 0; border-radius: 8px; color: #fff; background: var(--charcoal); box-shadow: 0 5px 14px rgba(76, 24, 78, .22); font-size: 1.05em; font-weight: 750; cursor: pointer; transition: box-shadow .15s ease, transform .15s ease; }
        .flussi-h-validator button:hover { box-shadow: 0 7px 18px rgba(76, 24, 78, .28); transform: translateY(-1px); }
        .flussi-h-validator button:active { box-shadow: 0 3px 8px rgba(76, 24, 78, .2); transform: translateY(0); }
        .flussi-h-validator button:focus-visible { outline: 3px solid var(--charcoal); outline-offset: 3px; }
        .flussi-h-validator button:disabled { color: #5e6570; background: #e2e5e9; box-shadow: none; cursor: not-allowed; transform: none; }
        .flussi-h-validator .summary-card button[aria-busy="true"]::before { content: ''; width: 16px; height: 16px; flex: 0 0 auto; border: 2px solid #b5bbc4; border-top-color: var(--charcoal); border-radius: 50%; animation: validator-spin .8s linear infinite; }
        .flussi-h-validator .summary-card button[aria-busy="true"] svg { display: none; }
        .flussi-h-validator .summary-card button[aria-busy="true"] .button-step { display: none; }
        @keyframes validator-spin { to { transform: rotate(360deg); } }
        .flussi-h-validator button svg { width: 18px; height: 18px; flex: 0 0 auto; }
        .flussi-h-validator .summary-card button.is-ready { box-shadow: 0 5px 14px rgba(76, 24, 78, .28); }
        @media (prefers-reduced-motion: reduce) {
            .flussi-h-validator .summary-card button[aria-busy="true"]::before { animation: none; }
        }
        .flussi-h-validator footer { display: flex; justify-content: center; align-items: center; gap: 9px; margin-top: 24px; color: #718074; font-size: .75em; }
        .flussi-h-validator .footer-logo img { display: block; width: 125px; height: auto; }
        .flussi-h-validator--embedded { margin-top: 0; }
        .flussi-h-validator--embedded { font-size: 15px; }
        .flussi-h-validator--embedded .card-head h2 { font-size: 1.8em; }
        .flussi-h-validator--embedded main { width: 100%; margin: 0; padding: 32px; }
        .flussi-h-validator--embedded form { padding: 24px; }
        .flussi-h-validator--embedded .card-head { padding: 14px 24px; }
        .flussi-h-validator--embedded .upload { min-height: 240px; padding: 18px; }
        .flussi-h-validator--embedded .upload-step { margin-bottom: 16px; }
        .flussi-h-validator--embedded .upload-content { padding-top: 14px; }
        .flussi-h-validator--embedded .options-section { padding: 15px 18px 18px; }
        .flussi-h-validator--embedded .options { padding: 11px 13px; }
        .flussi-h-validator--embedded .support-note { margin-top: 12px; padding: 10px 12px; }
        .flussi-h-validator--embedded .page-intro { width: min(1400px, calc(100% - 32px)); margin-right: auto; margin-left: auto; }
        .flussi-h-validator--embedded .card { width: min(1400px, calc(100% - 32px)); margin: 0 auto; box-sizing: border-box; }
        @media (max-width:980px) { .flussi-h-validator .validator-layout { grid-template-columns: 1fr; } .flussi-h-validator .validator-aside { margin-top: 0; } .flussi-h-validator .options-section { margin-top: 24px; } }
        @media (max-width:680px) { .flussi-h-validator main { margin: 26px auto; padding: 20px; } .flussi-h-validator--embedded main { margin: 0; padding: 20px; } .flussi-h-validator--embedded .page-intro, .flussi-h-validator--embedded .card { width: 100%; } .flussi-h-validator .page-intro h1 { font-size: 1.85em; } .flussi-h-validator .card-head h2 { font-size: 1.85em; } .flussi-h-validator .validator-aside, .flussi-h-validator .grid { grid-template-columns: 1fr; } .flussi-h-validator .upload { min-height: 220px; } .flussi-h-validator .upload-step { align-items: flex-start; } .flussi-h-validator .upload-step-title { gap: 10px; font-size: 1em; } .flussi-h-validator .step-number { width: 36px; height: 36px; } .flussi-h-validator .file-count { padding: 7px 10px; font-size: .76em; } .flussi-h-validator .actions { align-items: stretch; flex-direction: column; } .flussi-h-validator .actions button { width: 100%; min-width: 0; } .flussi-h-validator form, .flussi-h-validator .card-head { padding: 22px; } .flussi-h-validator .card-head { align-items: flex-start; flex-direction: column; gap: 5px; } .flussi-h-validator .errors { margin: 0 22px; } }
        @media (max-width:430px) { .flussi-h-validator .upload-step { flex-wrap: wrap; } .flussi-h-validator .file-count { margin-left: 46px; } .flussi-h-validator .upload { padding: 17px; } }
        @media (max-width:680px) { .flussi-h-validator--embedded form { padding: 18px; } .flussi-h-validator--embedded .card-head { padding: 14px 18px; } .flussi-h-validator--embedded .upload { min-height: 220px; padding: 16px; } }
    </style>
@endpush

@section('content')
    <div class="flussi-h-validator {{ $embedded ? 'flussi-h-validator--embedded' : '' }}">
    <main>
        <section class="card">
            <div class="card-head">
                <div>
                    <h2>Validazione Flussi H</h2>
                    <p>Verifica preliminare dei tracciati H1 (anagrafici) e H2 (sanitari).</p>
                </div>
            </div>


            @if ($errors->any())
                <div class="errors" role="alert"><strong>Controlla i file selezionati:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="post" action="{{ route('flussi-h.validate') }}" enctype="multipart/form-data">
                @csrf
                <div class="validator-layout">
                <div class="validator-main">
                <div class="upload-step">
                    <div class="upload-step-title"><span class="step-number" aria-hidden="true">1</span><span>Carica entrambi i file del flusso</span></div>
                    <span class="file-count" data-upload-count role="status" aria-live="polite">0 di 2 caricati</span>
                </div>
                <div class="grid">
                    <div class="upload-field">
                    <label class="upload" data-drop-zone>
                        <input type="file" name="h1" accept=".h1,.txt" aria-describedby="h1-upload-error" aria-label="Seleziona o trascina il file H1 / ANA" required>
                        <span class="upload-head">
                            <span class="upload-icon-wrap"><svg class="upload-icon" viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4h11l8 8v22a2 2 0 0 1-2 2H12a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"/><path d="M23 4v9h8"/><circle cx="20" cy="22" r="3.2"/><path d="M14.5 31c.7-3.2 2.5-4.8 5.5-4.8s4.8 1.6 5.5 4.8"/></svg></span>
                            <span class="upload-title"><strong>H1 · ANA</strong><small>Dati anagrafici</small></span>
                            <span class="extension-badge">.h1</span>
                        </span>
                        <span class="upload-content">
                            <svg class="cloud-icon" viewBox="0 0 40 40" fill="currentColor" aria-hidden="true"><path d="M12.4 31.5h16.2a7.4 7.4 0 0 0 1.1-14.7A10.1 10.1 0 0 0 10.6 15a8.4 8.4 0 0 0 1.8 16.5Z"/><path d="M20 28V17m0 0-4.2 4.2M20 17l4.2 4.2" fill="none" stroke="#fff" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            <span class="drop-prompt">Trascina qui il file oppure</span>
                            <span class="browse-button">Sfoglia file H1</span>
                        </span>
                        <span class="file-selected" aria-live="polite"><span class="file-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4.5 4.5L19 7"/></svg></span><span class="file-selected-copy"><span class="file-name"></span><small>File selezionato</small></span></span>
                        <span class="upload-hint"><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13.5 7.5a5.5 5.5 0 0 0-9.3-3.9L2.5 5.3"/><path d="M2.5 2.8v2.5H5M2.5 8.5a5.5 5.5 0 0 0 9.3 3.9l1.7-1.7"/><path d="M13.5 13.2v-2.5H11"/></svg>Clicca o trascina per sostituire il file</span>
                    </label>
                    <p class="file-format"><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><circle cx="8" cy="8" r="6.25"/><path d="M8 7v4M8 4.8h.01" stroke-linecap="round"/></svg><span>Formato richiesto: <strong>.h1</strong></span></p>
                    </div>
                    <div class="upload-field">
                    <label class="upload" data-drop-zone>
                        <input type="file" name="h2" accept=".h2,.txt" aria-describedby="h2-upload-error" aria-label="Seleziona o trascina il file H2 / SAN" required>
                        <span class="upload-head">
                            <span class="upload-icon-wrap"><svg class="upload-icon" viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4h11l8 8v22a2 2 0 0 1-2 2H12a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"/><path d="M23 4v9h8"/><path d="M20 18v10M15 23h10"/></svg></span>
                            <span class="upload-title"><strong>H2 · SAN</strong><small>Dati sanitari</small></span>
                            <span class="extension-badge">.h2</span>
                        </span>
                        <span class="upload-content">
                            <svg class="cloud-icon" viewBox="0 0 40 40" fill="currentColor" aria-hidden="true"><path d="M12.4 31.5h16.2a7.4 7.4 0 0 0 1.1-14.7A10.1 10.1 0 0 0 10.6 15a8.4 8.4 0 0 0 1.8 16.5Z"/><path d="M20 28V17m0 0-4.2 4.2M20 17l4.2 4.2" fill="none" stroke="#fff" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            <span class="drop-prompt">Trascina qui il file oppure</span>
                            <span class="browse-button">Sfoglia file H2</span>
                        </span>
                        <span class="file-selected" aria-live="polite"><span class="file-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4.5 4.5L19 7"/></svg></span><span class="file-selected-copy"><span class="file-name"></span><small>File selezionato</small></span></span>
                        <span class="upload-hint"><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13.5 7.5a5.5 5.5 0 0 0-9.3-3.9L2.5 5.3"/><path d="M2.5 2.8v2.5H5M2.5 8.5a5.5 5.5 0 0 0 9.3 3.9l1.7-1.7"/><path d="M13.5 13.2v-2.5H11"/></svg>Clicca o trascina per sostituire il file</span>
                    </label>
                    <p class="file-format"><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><circle cx="8" cy="8" r="6.25"/><path d="M8 7v4M8 4.8h.01" stroke-linecap="round"/></svg><span>Formato richiesto: <strong>.h2</strong></span></p>
                    </div>
                </div>
                <section class="options-section" aria-labelledby="options-title">
                    <h3 class="options-title" id="options-title"><span class="step-number" aria-hidden="true">2</span><span>Parametri di analisi</span></h3>
                    <label class="options">
                        <input type="checkbox" name="include_warnings" value="1">
                        <span><strong>Includi gli avvertimenti non bloccanti</strong><br>Lascia deselezionato per ottenere un report con i soli errori gravi.</span>
                    </label>
                </section>
                <div class="aside-note support-note" role="note">
                    <svg class="aside-note-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="10" cy="10" r="8"/><path d="M10 5.8v5"/><path d="M10 14.5h.01"/></svg>
                    <span class="aside-note-copy"><strong class="aside-note-title">Controllo di supporto</strong>Potrebbe non intercettare tutte le anomalie o gli aggiornamenti delle specifiche regionali. L'esito non sostituisce la validazione ufficiale del flusso.</span>
                </div>
                </div>
                <aside class="validator-aside" aria-label="Riepilogo e informazioni">
                    <section class="summary-card" aria-labelledby="summary-title">
                        <h3 class="summary-title" id="summary-title">Riepilogo</h3>
                        <div class="summary-files">
                            <div class="summary-file" data-summary-file="h1">
                                <span class="summary-file-icon"><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 8 3 3 7-7"/></svg></span>
                                <span class="summary-file-label">File H1 · ANA</span>
                                <span data-summary-state>In attesa</span>
                            </div>
                            <div class="summary-file" data-summary-file="h2">
                                <span class="summary-file-icon"><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 8 3 3 7-7"/></svg></span>
                                <span class="summary-file-label">File H2 · SAN</span>
                                <span data-summary-state>In attesa</span>
                            </div>
                        </div>
                        <div class="summary-divider"></div>
                        <div class="summary-detail"><span>Report</span><strong data-report-option>Solo errori gravi</strong></div>
                        <div role="status" aria-live="polite" aria-atomic="true">
                            <div class="summary-detail"><span>Esito</span><strong data-validation-outcome>Da validare</strong></div>
                            <div data-validation-counts hidden>
                                <div class="summary-detail"><span>Errori gravi</span><strong data-validation-errors></strong></div>
                                <div class="summary-detail"><span>Avvertimenti non gravi</span><strong data-validation-warnings></strong></div>
                            </div>
                        </div>
                        <div class="pair-warning" data-pair-warning role="alert" hidden>
                            <strong>H1 e H2 non sono allineati.</strong>
                            Alcuni record non corrispondono. Verifica di aver selezionato i file della stessa coppia. Puoi sostituire i file oppure esportare il report per vedere il dettaglio.
                        </div>
                        <div class="actions">
                            <button type="submit" disabled>
                                <span class="button-step" data-action-step aria-hidden="true">3</span>
                                <span data-action-label>Avvia validazione</span>
                                <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path data-action-icon d="M3.5 10h12M10 4.5l5.5 5.5-5.5 5.5"/></svg>
                            </button>
                        </div>
                        <p class="summary-hint" data-summary-hint>Carica entrambi i file per avviare la validazione.</p>
                        <p class="download-status" data-download-status role="status" aria-live="polite" hidden></p>
                    </section>
                    <div class="aside-note" role="note">
                        <svg class="aside-note-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 2.2 16 4.4v4.4c0 4-2.5 7.1-6 9-3.5-1.9-6-5-6-9V4.4l6-2.2Z"/></svg>
                        <span class="aside-note-copy">I file vengono elaborati durante la richiesta e non vengono archiviati dal software.</span>
                    </div>
                </aside>
                </div>
            </form>
        </section>
    </main>
    <dialog class="upload-dialog" data-upload-dialog aria-labelledby="upload-dialog-title" aria-describedby="upload-dialog-message">
        <h3 id="upload-dialog-title">File non ammesso</h3>
        <p id="upload-dialog-message" data-upload-dialog-message></p>
        <button type="button" data-upload-dialog-close autofocus>Ho capito</button>
    </dialog>
    </div>
    <script>
        var validator = document.querySelector('.flussi-h-validator');
        var fileCount = validator && validator.querySelector('[data-upload-count]');
        var reportCheckbox = validator && validator.querySelector('input[name="include_warnings"]');
        var validationForm = validator && validator.querySelector('form');
        var downloadStatus = validator && validator.querySelector('[data-download-status]');
        var uploadDialog = validator && validator.querySelector('[data-upload-dialog]');
        var uploadErrorInput = null;
        var validationRevision = 0;
        var preparedReport = null;
        var validationInProgress = false;

        // I conteggi appartengono alla coppia appena validata: vengono cancellati
        // quando cambia un file, evitando di mostrare un esito relativo ai file precedenti.
        function resetValidationSummary() {
            validationRevision++;
            preparedReport = null;
            validationInProgress = false;
            if (downloadStatus) downloadStatus.hidden = true;
            var button = validationForm && validationForm.querySelector('.summary-card button');
            if (button) {
                button.removeAttribute('aria-busy');
                button.querySelector('[data-action-label]').textContent = 'Avvia validazione';
                button.querySelector('[data-action-step]').textContent = '3';
            }
            var outcome = validator && validator.querySelector('[data-validation-outcome]');
            var counts = validator && validator.querySelector('[data-validation-counts]');
            if (outcome) {
                outcome.textContent = 'Da validare';
                outcome.classList.remove('is-error', 'is-warning', 'is-success');
            }
            if (counts) counts.hidden = true;
            var pairWarning = validator && validator.querySelector('[data-pair-warning]');
            if (pairWarning) pairWarning.hidden = true;
        }

        function showValidationSummary(errors, warnings) {
            var outcome = validator && validator.querySelector('[data-validation-outcome]');
            var counts = validator && validator.querySelector('[data-validation-counts]');
            if (!outcome || !counts) return;
            outcome.textContent = errors > 0 ? 'Non valido' : (warnings > 0 ? 'Valido con avvertimenti' : 'Valido: nessun errore');
            outcome.classList.remove('is-error', 'is-warning', 'is-success');
            outcome.classList.add(errors > 0 ? 'is-error' : (warnings > 0 ? 'is-warning' : 'is-success'));
            validator.querySelector('[data-validation-errors]').textContent = String(errors);
            validator.querySelector('[data-validation-warnings]').textContent = String(warnings);
            counts.hidden = false;
            // Il messaggio comunica l'esito dei controlli, non soltanto la fine della richiesta.
            if (downloadStatus) {
                downloadStatus.hidden = false;
                downloadStatus.classList.remove('is-error', 'is-warning', 'is-success');
                downloadStatus.classList.add(errors > 0 ? 'is-error' : (warnings > 0 ? 'is-warning' : 'is-success'));
                downloadStatus.textContent = errors > 0
                    ? (errors === 1 ? 'Trovato 1 errore grave.' : 'Trovati ' + errors + ' errori gravi.') + ' Scarica il report per individuare i dati da correggere.'
                    : (warnings > 0
                        ? 'Nessun errore grave. ' + (warnings === 1 ? 'È presente 1 avvertimento.' : 'Sono presenti ' + warnings + ' avvertimenti.')
                        : 'Nessun errore o avvertimento rilevato.');
            }
        }

        // Il dialog nativo gestisce il focus nel modale e la chiusura con Esc.
        // Lo stesso messaggio viene mostrato per gli errori locali e del server.
        function showUploadError(message, input) {
            uploadErrorInput = input || null;
            if (uploadDialog && typeof uploadDialog.showModal === 'function') {
                uploadDialog.querySelector('[data-upload-dialog-message]').textContent = message;
                if (!uploadDialog.open) uploadDialog.showModal();
            } else {
                window.alert(message);
            }
        }

        if (uploadDialog) {
            uploadDialog.querySelector('[data-upload-dialog-close]').addEventListener('click', function () {
                uploadDialog.close();
            });
            uploadDialog.addEventListener('close', function () {
                if (uploadErrorInput) uploadErrorInput.focus();
                uploadErrorInput = null;
            });
        }

        function updateFileCount() {
            if (!validator || !fileCount) return;
            var inputs = validator.querySelectorAll('input[type="file"]');
            var selected = 0;
            inputs.forEach(function (input) {
                if (input.files && input.files.length) selected++;
            });
            fileCount.textContent = selected + ' di 2 caricati';
            var validateButton = validator.querySelector('.summary-card button');
            if (validateButton) {
                validateButton.disabled = selected !== 2 || validationInProgress;
                validateButton.classList.toggle('is-ready', selected === 2 && !validationInProgress);
                validateButton.querySelector('[data-action-label]').textContent = validationInProgress
                    ? 'Elaborazione…' : (preparedReport ? 'Esporta report Excel' : 'Avvia validazione');
                validateButton.querySelector('[data-action-step]').textContent = preparedReport ? '4' : '3';
                var actionIcon = validateButton.querySelector('[data-action-icon]');
                if (actionIcon) actionIcon.setAttribute('d', preparedReport && !validationInProgress
                    ? 'M10 2.5v10m-4-4 4 4 4-4M3.5 13v4h13v-4'
                    : 'M3.5 10h12M10 4.5l5.5 5.5-5.5 5.5');
            }

            ['h1', 'h2'].forEach(function (key) {
                var input = validator.querySelector('input[name="' + key + '"]');
                var row = validator.querySelector('[data-summary-file="' + key + '"]');
                if (!input || !row) return;
                var hasFile = Boolean(input.files && input.files.length);
                row.classList.toggle('is-ready', hasFile);
                row.querySelector('[data-summary-state]').textContent = hasFile ? 'Caricato' : 'In attesa';
            });

            var summaryHint = validator.querySelector('[data-summary-hint]');
            if (summaryHint) summaryHint.textContent = selected === 2
                ? (validationInProgress ? 'Validazione in corso…' : (preparedReport ? 'Report pronto per l’esportazione.' : 'Controlla i file selezionati e avvia la validazione.'))
                : 'Carica entrambi i file per avviare la validazione.';
        }

        function updateReportOption() {
            if (!validator || !reportCheckbox) return;
            var reportOption = validator.querySelector('[data-report-option]');
            if (reportOption) reportOption.textContent = reportCheckbox.checked ? 'Tutti gli errori' : 'Solo errori gravi';
        }

        // Il controllo parte solo su richiesta, dopo la scelta di entrambi i file.
        // Il report rimane in memoria fino al successivo clic su Esporta report Excel.
        async function validateSelectedFiles() {
            if (!validationForm || !window.fetch) return;
            var h1Input = validationForm.querySelector('input[name="h1"]');
            var h2Input = validationForm.querySelector('input[name="h2"]');
            if (!h1Input.files.length || !h2Input.files.length || !h1Input.checkValidity() || !h2Input.checkValidity()) return;
            resetValidationSummary();
            validationInProgress = true;
            var requestRevision = validationRevision;
            var button = validationForm.querySelector('.summary-card button');
            var buttonLabel = button && button.querySelector('[data-action-label]');

            if (downloadStatus) {
                downloadStatus.hidden = false;
                downloadStatus.classList.remove('is-error', 'is-warning', 'is-success');
                downloadStatus.textContent = 'Elaborazione in corso…';
            }
            var outcome = validator.querySelector('[data-validation-outcome]');
            if (outcome) outcome.textContent = 'Validazione in corso…';
            if (button) {
                button.disabled = true;
                button.classList.remove('is-ready');
                button.setAttribute('aria-busy', 'true');
            }
            if (buttonLabel) buttonLabel.textContent = 'Elaborazione…';
            updateFileCount();

            try {
                var response = await fetch(validationForm.action, {
                    method: 'POST',
                    body: new FormData(validationForm),
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                if (requestRevision !== validationRevision) return;

                if (!response.ok) {
                    var errorPayload = await response.json().catch(function () { return {}; });
                    if (requestRevision !== validationRevision) return;
                    var messages = [];
                    if (errorPayload.errors) {
                        Object.keys(errorPayload.errors).forEach(function (key) {
                            messages = messages.concat(errorPayload.errors[key]);
                        });
                        if (errorPayload.errors.h1 || errorPayload.errors.h2) {
                            var field = errorPayload.errors.h1 ? 'h1' : 'h2';
                            showUploadError(messages.join(' '), validationForm.querySelector('input[name="' + field + '"]'));
                        }
                    }
                    throw new Error(messages.length ? messages.join(' ') : 'Non è stato possibile completare la validazione. Riprova.');
                }

                var contentType = response.headers.get('Content-Type') || '';
                if (contentType.indexOf('spreadsheet') === -1) {
                    throw new Error('La risposta ricevuta non contiene il report Excel. Riprova.');
                }

                var report = await response.blob();
                if (requestRevision !== validationRevision) return;
                // I totali arrivano con lo stesso download, senza rielaborare i file.
                // Una risposta non deve aggiornare l'esito se nel frattempo i file cambiano.
                var errorsHeader = response.headers.get('X-Flussi-H-Errors');
                var warningsHeader = response.headers.get('X-Flussi-H-Warnings');
                var pairErrorsHeader = response.headers.get('X-Flussi-H-Pair-Errors');
                if (requestRevision === validationRevision && /^\d+$/.test(errorsHeader || '') && /^\d+$/.test(warningsHeader || '')) {
                    showValidationSummary(Number(errorsHeader), Number(warningsHeader));
                }
                // L'avviso riguarda le corrispondenze nei record, non il nome del file.
                // Rimane visibile prima dell'export e si azzera sostituendo un file.
                var pairWarning = validator.querySelector('[data-pair-warning]');
                var hasPairErrors = /^\d+$/.test(pairErrorsHeader || '') && Number(pairErrorsHeader) > 0;
                if (pairWarning) pairWarning.hidden = !hasPairErrors;
                // L'avviso specifico sostituisce il messaggio generico sugli errori.
                if (hasPairErrors && downloadStatus) downloadStatus.hidden = true;
                var disposition = response.headers.get('Content-Disposition') || '';
                var filenameMatch = disposition.match(/filename\*?=(?:UTF-8''|\")?([^;\"]+)/i);
                var filename = filenameMatch ? decodeURIComponent(filenameMatch[1].replace(/"/g, '').trim()) : 'report-errori-flusso-h.xlsx';
                preparedReport = { blob: report, filename: filename };
                if (downloadStatus && !/^\d+$/.test(errorsHeader || '')) downloadStatus.textContent = 'Validazione completata. Puoi esportare il report Excel.';
            } catch (error) {
                if (requestRevision !== validationRevision) return;
                if (downloadStatus) {
                    downloadStatus.classList.remove('is-warning', 'is-success');
                    downloadStatus.classList.add('is-error');
                    downloadStatus.textContent = error.message || 'Errore durante la validazione. Riprova.';
                }
                var outcome = validator.querySelector('[data-validation-outcome]');
                if (outcome) outcome.textContent = 'Validazione non completata';
            } finally {
                // Una richiesta precedente non deve cambiare lo stato di quella nuova.
                if (requestRevision === validationRevision) {
                    validationInProgress = false;
                    if (button) button.removeAttribute('aria-busy');
                    if (buttonLabel) buttonLabel.textContent = 'Avvia validazione';
                    updateFileCount();
                }
            }
        }

        if (validationForm) {
            validationForm.addEventListener('submit', function (event) {
                event.preventDefault();
                if (validationInProgress) return;
                if (!preparedReport) {
                    validateSelectedFiles();
                    return;
                }
                // L'export scarica il risultato già pronto: non invia nuovamente i file.
                var downloadUrl = URL.createObjectURL(preparedReport.blob);
                var downloadLink = document.createElement('a');
                downloadLink.href = downloadUrl;
                downloadLink.download = preparedReport.filename;
                downloadLink.style.display = 'none';
                document.body.appendChild(downloadLink);
                downloadLink.click();
                downloadLink.remove();
                window.setTimeout(function () { URL.revokeObjectURL(downloadUrl); }, 60000);
                if (downloadStatus) {
                    downloadStatus.classList.remove('is-error', 'is-warning', 'is-success');
                    downloadStatus.textContent = 'Download avviato.';
                }
            });
        }

        document.querySelectorAll('.flussi-h-validator [data-drop-zone]').forEach(function (zone) {
            var input = zone.querySelector('input[type="file"]');
            var name = zone.querySelector('.file-name');
            var fileError = document.createElement('p');
            fileError.id = input.name + '-upload-error';
            fileError.className = 'upload-error';
            fileError.setAttribute('role', 'alert');
            fileError.hidden = true;
            zone.parentNode.insertBefore(fileError, zone.nextSibling);

            function showFile(file) {
                name.textContent = file ? file.name : '';
                zone.classList.toggle('has-file', Boolean(file));
            }

            input.addEventListener('change', function () {
                resetValidationSummary();
                // change viene eseguito sia da Sfoglia sia dopo il drop: accept
                // da solo non impedisce di trascinare un archivio nell'input.
                var file = input.files && input.files[0];
                var extension = file ? file.name.split('.').pop().toLowerCase() : '';
                var invalid = Boolean(file && extension !== input.name && extension !== 'txt');
                var message = invalid
                    ? 'Seleziona un file di testo .' + input.name + '\nGli archivi ZIP non sono ammessi.'
                    : '';
                if (invalid) input.value = '';
                input.setCustomValidity(message);
                input.setAttribute('aria-invalid', invalid ? 'true' : 'false');
                fileError.textContent = message;
                fileError.hidden = !invalid;
                showFile(input.files && input.files[0]);
                updateFileCount();
                if (invalid) showUploadError(message, input);
            });
            zone.addEventListener('dragover', function (event) {
                event.preventDefault();
                zone.classList.add('is-dragging');
            });
            zone.addEventListener('dragleave', function (event) {
                if (!zone.contains(event.relatedTarget)) zone.classList.remove('is-dragging');
            });
            zone.addEventListener('drop', function (event) {
                event.preventDefault();
                zone.classList.remove('is-dragging');
                var file = event.dataTransfer.files && event.dataTransfer.files[0];
                if (!file) return;

                var transfer = new DataTransfer();
                transfer.items.add(file);
                input.files = transfer.files;
                input.dispatchEvent(new Event('change', { bubbles: true }));
            });
        });

        if (reportCheckbox) reportCheckbox.addEventListener('change', function () {
            updateReportOption();
            resetValidationSummary();
            updateFileCount();
        });
    </script>
@endsection
