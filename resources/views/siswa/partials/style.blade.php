{{-- resources/views/siswa/partials/style.blade.php --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700&family=Figtree:wght@400;500;600&display=swap" rel="stylesheet">
<style>
:root{
    --sk-paper:#edf0f3;
    --sk-surface:#ffffff;
    --sk-ink:#0f2a43;
    --sk-muted:#5b6b7b;
    --sk-line:#d3dae2;
    --sk-mark:#f5d547;
    --sk-mark-ink:#3d3200;
    --sk-male-bg:#dbe9f7;  --sk-male:#1f5a96;
    --sk-female-bg:#f6dde7; --sk-female:#9a2f5d;
    --sk-danger:#b3261e;
    --sk-focus:#2f6fb5;
    --sk-display:'Bricolage Grotesque','Figtree',system-ui,sans-serif;
}
body.sk{background:var(--sk-paper);color:var(--sk-ink);font-family:'Figtree',system-ui,-apple-system,'Segoe UI',sans-serif;font-size:.95rem;line-height:1.55;-webkit-font-smoothing:antialiased}
.sk h1,.sk h2{font-family:var(--sk-display);letter-spacing:-.015em;line-height:1.15}

/* Navbar */
.sk-bar{background:var(--sk-ink);padding:.6rem 0}
.sk-brand{display:inline-flex;align-items:center;gap:.65rem;color:#fff;text-decoration:none;font-family:var(--sk-display);font-weight:700;font-size:1.1rem}
.sk-brand:hover{color:#fff}
.sk-brand-dark,.sk-brand-dark:hover{color:var(--sk-ink)}
.sk-brand-mark{display:grid;place-items:center;width:30px;height:30px;border-radius:6px;background:var(--sk-mark);color:var(--sk-ink);font-weight:700}
.sk-toggler{border-color:rgba(255,255,255,.35)}
.sk-navlink{color:rgba(255,255,255,.75);text-decoration:none;padding:.5rem .9rem;border-bottom:3px solid transparent;font-weight:500}
.sk-navlink:hover{color:#fff}
.sk-navlink.is-active{color:#fff;border-bottom-color:var(--sk-mark)}

/* Layout */
.sk-main{padding:2rem 0 3rem}
.sk-head{display:flex;flex-wrap:wrap;align-items:flex-end;justify-content:space-between;gap:1rem;margin-bottom:1.5rem}
.sk-title{font-size:1.9rem;font-weight:700;margin:0}
.sk-title-sm{font-size:1.5rem}
.sk-sub{color:var(--sk-muted);margin:.25rem 0 0}
.sk-tools{display:flex;flex-wrap:wrap;gap:.6rem;align-items:center}
.sk-search{display:flex;gap:.5rem}
.sk-narrow{max-width:760px;margin:0 auto}

/* Inputs & buttons */
.sk-input{width:100%;padding:.6rem .8rem;background:#fff;border:1px solid #b9c3ce;border-radius:8px;color:var(--sk-ink);font:inherit}
.sk-input::placeholder{color:#8795a3}
.sk-input:focus{border-color:var(--sk-focus);outline:2px solid var(--sk-focus);outline-offset:0}
.sk-search .sk-input{min-width:220px}
.sk-btn{display:inline-flex;align-items:center;justify-content:center;gap:.4rem;padding:.55rem 1.05rem;border-radius:8px;border:1px solid transparent;font:inherit;font-weight:600;line-height:1.2;text-decoration:none;cursor:pointer;transition:background-color .15s,border-color .15s}
.sk-btn-primary{background:var(--sk-ink);color:#fff}
.sk-btn-primary:hover{background:#1b3f61;color:#fff}
.sk-btn-mark{background:var(--sk-mark);color:var(--sk-mark-ink)}
.sk-btn-mark:hover{background:#efc92c;color:var(--sk-mark-ink)}
.sk-btn-ghost{background:var(--sk-surface);border-color:var(--sk-line);color:var(--sk-ink)}
.sk-btn-ghost:hover{border-color:var(--sk-ink);color:var(--sk-ink)}
.sk a:focus-visible,.sk button:focus-visible{outline:2px solid var(--sk-focus);outline-offset:2px}

/* Student cards */
.sk-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:1rem}
.sk-card{display:flex;flex-direction:column;background:var(--sk-surface);border:1px solid var(--sk-line);border-radius:10px}
.sk-card-body{display:flex;gap:.8rem;align-items:flex-start;padding:1rem 1rem .6rem}
.sk-card-text{flex:1;min-width:0}
.sk .sk-card-name{font-family:'Figtree',system-ui,sans-serif;font-size:1rem;font-weight:600;letter-spacing:0;margin:0;line-height:1.3;word-break:break-word}
.sk-card-id{font-variant-numeric:tabular-nums;color:var(--sk-muted);font-size:.85rem}
.sk-card-meta{padding:0 1rem 1rem;color:var(--sk-muted);font-size:.85rem}
.sk-card-actions{display:flex;align-items:center;gap:1rem;margin-top:auto;padding:.65rem 1rem;border-top:1px solid var(--sk-line)}
.sk-act{background:none;border:0;padding:0;font:inherit;font-size:.85rem;font-weight:600;color:var(--sk-ink);text-decoration:none;cursor:pointer}
.sk-act:hover{text-decoration:underline;color:var(--sk-ink)}
.sk-act-danger,.sk-act-danger:hover{color:var(--sk-danger)}
.sk-push{margin-left:auto}
.sk-avatar{flex:none;display:grid;place-items:center;width:44px;height:44px;border-radius:6px;background:var(--sk-mark);color:var(--sk-mark-ink);font-family:var(--sk-display);font-weight:700;font-size:1.2rem}
.sk-avatar-lg{width:64px;height:64px;border-radius:8px;font-size:1.8rem}
.sk-badge{display:inline-grid;place-items:center;min-width:26px;height:26px;padding:0 .4rem;border-radius:999px;font-weight:700;font-size:.78rem}
.sk-badge-l{background:var(--sk-male-bg);color:var(--sk-male)}
.sk-badge-p{background:var(--sk-female-bg);color:var(--sk-female)}
.sk-empty{background:var(--sk-surface);border:1px dashed #b9c3ce;border-radius:10px;padding:2.5rem 1.5rem;text-align:center;color:var(--sk-muted)}
.sk-empty strong{display:block;color:var(--sk-ink);font-size:1.05rem;margin-bottom:.25rem}
.sk-empty .sk-btn{margin-top:1rem}

/* Panels: detail + forms */
.sk-panel{background:var(--sk-surface);border:1px solid var(--sk-line);border-radius:12px;overflow:hidden}
.sk-panel-head{display:flex;gap:1rem;align-items:center;padding:1.25rem 1.5rem;border-bottom:1px solid var(--sk-line)}
.sk-panel-foot{display:flex;flex-wrap:wrap;gap:.6rem;justify-content:flex-end;padding:1rem 1.5rem;background:#f7f9fb;border-top:1px solid var(--sk-line)}
.sk-dl{margin:0;padding:.4rem 1.5rem}
.sk-dl-row{display:grid;grid-template-columns:170px 1fr;gap:1rem;padding:.8rem 0;border-bottom:1px solid var(--sk-line)}
.sk-dl-row:last-child{border-bottom:0}
.sk-dl dt{color:var(--sk-muted);font-weight:500}
.sk-dl dd{margin:0;word-break:break-word}
.sk-form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:1rem 1.25rem;padding:1.5rem}
.sk-field{display:flex;flex-direction:column;gap:.35rem;min-width:0}
.sk-field-wide{grid-column:1/-1}
.sk-label{font-weight:600;font-size:.88rem}

/* Welcome */
.sk-hero{min-height:100vh;display:flex;flex-direction:column}
.sk-hero-top{display:flex;justify-content:space-between;align-items:center;gap:1rem;padding:1.25rem 0}
.sk-hero-links{display:flex;gap:.5rem}
.sk-hero-body{flex:1;display:grid;grid-template-columns:1.1fr .9fr;gap:3rem;align-items:center;padding:2rem 0 4rem}
.sk-hero h1{font-size:clamp(2.6rem,6vw,4.4rem);font-weight:700;margin:0 0 1rem}
.sk-hero-lead{font-size:1.1rem;color:var(--sk-muted);max-width:36ch;margin:0 0 1.75rem}
.sk-idcard{background:var(--sk-surface);border:1px solid var(--sk-line);border-radius:14px;overflow:hidden;max-width:380px;justify-self:center;width:100%;box-shadow:0 12px 32px rgba(15,42,67,.1)}
.sk-idcard-band{background:var(--sk-mark);color:var(--sk-mark-ink);font-family:var(--sk-display);font-weight:700;padding:.7rem 1.25rem}
.sk-idcard-body{display:flex;gap:1rem;align-items:center;padding:1.25rem 1.25rem .5rem}
.sk-idcard-name{font-family:var(--sk-display);font-weight:700;font-size:1.2rem}
.sk-idcard-meta{padding:0 1.25rem 1.25rem;color:var(--sk-muted)}

@media (max-width:767.98px){.sk-hero-body{grid-template-columns:1fr;gap:2rem}}
@media (max-width:575.98px){
    .sk-form-grid{grid-template-columns:1fr}
    .sk-dl-row{grid-template-columns:1fr;gap:.1rem}
    .sk-search{width:100%}
    .sk-search .sk-input{min-width:0;flex:1}
}
@media (prefers-reduced-motion:reduce){.sk *{transition:none!important}}
</style>
