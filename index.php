<?php
// Brute Force Password Simulator — edukasi lokal.
// Tidak terhubung ke akun, layanan, atau sistem eksternal.
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>BRUTEFORCE // LAB</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Space+Grotesk:wght@400;500;600;700&display=swap');
:root{--bg:#070b14;--panel:#0d1422;--panel2:#101b2d;--line:#1e2c43;--muted:#8493aa;--text:#e8f0ff;--cyan:#51e5ff;--blue:#628bff;--green:#55e6a5;--red:#ff647c;--amber:#ffc86b}
*{box-sizing:border-box}body{margin:0;background:radial-gradient(ellipse at 15% 0%,#102447 0,transparent 34%),radial-gradient(ellipse at 90% 15%,#14213b 0,transparent 30%),var(--bg);color:var(--text);font-family:'Space Grotesk',sans-serif;min-height:100vh}
body:before{content:"";position:fixed;inset:0;pointer-events:none;opacity:.14;background-image:linear-gradient(rgba(104,153,207,.13) 1px,transparent 1px),linear-gradient(90deg,rgba(104,153,207,.13) 1px,transparent 1px);background-size:42px 42px;mask-image:linear-gradient(to bottom,black,transparent 85%)}
.wrap{max-width:1180px;margin:auto;padding:28px 22px 50px;position:relative}
.top{display:flex;justify-content:space-between;align-items:center;gap:15px;margin-bottom:48px}
.brand{display:flex;align-items:center;gap:12px;font-weight:700;letter-spacing:2px}.mark{width:38px;height:38px;border:1px solid #2e5976;border-radius:11px;display:grid;place-items:center;color:var(--cyan);background:#10263a;box-shadow:0 0 24px #35d8ff24}
.pill{font:11px 'DM Mono';color:var(--green);border:1px solid #28684f;background:#0d2b24;padding:8px 12px;border-radius:30px;letter-spacing:1px}
.hero{text-align:center;margin-bottom:32px}.eyebrow{font:11px 'DM Mono';letter-spacing:3px;color:var(--cyan);text-transform:uppercase}.hero h1{font-size:clamp(36px,6vw,64px);line-height:1;margin:14px 0;background:linear-gradient(100deg,#fff 20%,#8deeff 58%,#8da8ff);-webkit-background-clip:text;background-clip:text;color:transparent;letter-spacing:-2px}.hero p{color:var(--muted);max-width:620px;margin:0 auto;line-height:1.7;font-size:14px}
.layout{display:grid;grid-template-columns:1.1fr .9fr;gap:18px}.panel{background:linear-gradient(145deg,#101a2bdf,#0b1220f2);border:1px solid var(--line);border-radius:18px;padding:22px;box-shadow:0 18px 55px #0005;backdrop-filter:blur(10px)}
.panel-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px}.panel h2{font-size:15px;margin:0;letter-spacing:.3px}.tag{font:10px 'DM Mono';color:var(--muted);border:1px solid var(--line);padding:6px 8px;border-radius:6px}
label{display:block;color:#aab8cc;font-size:12px;margin:0 0 8px}.field{width:100%;background:#080f1c;border:1px solid #263951;border-radius:10px;color:var(--text);padding:13px 14px;font:14px 'DM Mono';outline:none}.field:focus{border-color:var(--cyan);box-shadow:0 0 0 3px #51e5ff18}
.row2{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:15px}.hint{font-size:11px;color:var(--muted);line-height:1.5;margin-top:8px}
.actions{display:flex;gap:10px;margin-top:20px}.btn{border:0;border-radius:10px;padding:13px 17px;font:600 13px 'Space Grotesk';cursor:pointer;transition:.2s}.btn:disabled{opacity:.4;cursor:not-allowed}.primary{color:#06121a;background:linear-gradient(100deg,var(--cyan),#80a8ff);flex:1;box-shadow:0 7px 25px #51e5ff24}.primary:hover:not(:disabled){transform:translateY(-2px);box-shadow:0 10px 30px #51e5ff40}.secondary{color:#c3d1e6;background:#17243a;border:1px solid #2a3c56}
.terminal{background:#060b13;border:1px solid #1b2c40;border-radius:12px;padding:17px;min-height:152px;position:relative;overflow:hidden}.terminal:before{content:"";position:absolute;left:0;top:0;width:3px;height:100%;background:var(--cyan);box-shadow:0 0 15px var(--cyan)}.term-top{display:flex;gap:6px;margin-bottom:15px}.dot{width:7px;height:7px;border-radius:50%;background:#3a4c65}.term-label{margin-left:auto;font:10px 'DM Mono';color:#64758d}.term-line{font:12px 'DM Mono';color:#93a9c4;line-height:1.9;overflow-wrap:anywhere}.term-line .hi{color:var(--cyan)}.term-line .ok{color:var(--green)}
.metrics{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-top:14px}.metric{background:#0a1220;border:1px solid #1d2b40;border-radius:11px;padding:13px}.metric span{display:block;font-size:10px;color:var(--muted);margin-bottom:8px}.metric strong{font:18px 'DM Mono';color:#eaf4ff}
.progress-wrap{margin-top:18px}.progress-meta{display:flex;justify-content:space-between;font:11px 'DM Mono';color:var(--muted);margin-bottom:9px}.track{height:8px;border-radius:20px;background:#1a2940;overflow:hidden}.bar{height:100%;width:0;background:linear-gradient(90deg,var(--blue),var(--cyan));border-radius:20px;box-shadow:0 0 18px #51e5ff70;transition:width .12s}
.result{margin-top:17px;padding:15px;border:1px solid #28694f;border-radius:12px;background:#0b241e;display:none}.result.show{display:block}.result .caption{font:10px 'DM Mono';color:#80cfae;letter-spacing:2px}.result strong{display:block;font:24px 'DM Mono';color:var(--green);margin-top:8px;word-break:break-all}
.side-stat{display:grid;grid-template-columns:1fr 1fr;gap:10px}.side-stat .metric strong{font-size:16px}.visual{margin-top:17px;background:#080f1b;border:1px solid #1c2b40;border-radius:12px;padding:15px}.visual-title{display:flex;justify-content:space-between;color:#aebbd0;font-size:11px;margin-bottom:12px}.chars{display:flex;flex-wrap:wrap;gap:5px}.char{width:24px;height:26px;display:grid;place-items:center;background:#111e31;border:1px solid #223650;border-radius:5px;color:#7e92ad;font:10px 'DM Mono'}.char.active{background:#123b4a;border-color:#4adcf4;color:#a9f5ff;box-shadow:0 0 10px #51e5ff2c}
.note{margin-top:18px;padding:12px 14px;border-left:2px solid var(--amber);background:#211b12;border-radius:0 8px 8px 0;color:#c7b797;font-size:11px;line-height:1.6}
.footer{text-align:center;color:#53647c;font:10px 'DM Mono';letter-spacing:1px;margin-top:28px}
@media(max-width:800px){.layout{grid-template-columns:1fr}.top{margin-bottom:34px}.hero{margin-bottom:24px}}
@media(max-width:480px){.wrap{padding:20px 13px 35px}.panel{padding:17px}.row2{grid-template-columns:1fr}.metrics{grid-template-columns:1fr 1fr}.metrics .metric:last-child{grid-column:span 2}.actions{flex-direction:column}.top{align-items:flex-start}.pill{font-size:9px}}
</style>
</head>
<body>
<div class="wrap">
  <header class="top">
    <div class="brand"><div class="mark">⌘</div><span>SECURITY<span style="color:var(--cyan)">LAB</span></span></div>
    <div class="pill">● LOCAL DEMO MODE</div>
  </header>

  <section class="hero">
    <div class="eyebrow">Cybersecurity / Algorithm Playground</div>
    <h1>BRUTEFORCE LAB</h1>
    <p>Pelajari cara kerja serangan tebakan kata sandi melalui simulasi kombinasi karakter secara lokal. Amati jumlah percobaan, kecepatan, dan estimasi ruang pencarian.</p>
  </section>

  <main class="layout">
    <section class="panel">
      <div class="panel-head"><h2>01 / SIMULATION CONTROL</h2><span class="tag">CONFIGURATION</span></div>
      <label for="target">Password target simulasi</label>
      <input class="field" id="target" type="text" value="p123" maxlength="4" autocomplete="off" spellcheck="false">
      <div class="hint">Gunakan hanya kombinasi huruf kecil a–z dan angka 0–9. Maksimal 4 karakter untuk menjaga simulasi tetap ringan.</div>
      <div class="row2">
        <div><label for="charset">Character set</label><input class="field" id="charset" value="a-z, 0-9" disabled></div>
        <div><label for="maxlen">Maximum length</label><input class="field" id="maxlen" value="4 characters" disabled></div>
      </div>
      <div class="actions">
        <button class="btn primary" id="start">▶ &nbsp; START SIMULATION</button>
        <button class="btn secondary" id="reset">↻ RESET</button>
      </div>

      <div style="margin-top:22px" class="panel-head"><h2>02 / LIVE TERMINAL</h2><span class="tag" id="status">STANDBY</span></div>
      <div class="terminal">
        <div class="term-top"><i class="dot"></i><i class="dot"></i><i class="dot"></i><span class="term-label">bruteforce_process.log</span></div>
        <div class="term-line" id="log"><span class="hi">[SYSTEM]</span> Simulator siap dijalankan.<br>[INFO] Target dibatasi untuk demonstrasi lokal.<br>[WAIT] Tekan START SIMULATION untuk memulai.</div>
      </div>
      <div class="progress-wrap">
        <div class="progress-meta"><span>SEARCH PROGRESS</span><span id="percent">0.00%</span></div>
        <div class="track"><div class="bar" id="bar"></div></div>
      </div>
      <div class="metrics">
        <div class="metric"><span>ATTEMPTS</span><strong id="attempts">0</strong></div>
        <div class="metric"><span>ELAPSED</span><strong id="elapsed">0.00s</strong></div>
        <div class="metric"><span>SPEED</span><strong id="speed">0/s</strong></div>
      </div>
      <div class="result" id="result"><div class="caption">✓ MATCH FOUND — SIMULATION COMPLETE</div><strong id="found">p123</strong></div>
    </section>

    <aside class="panel">
      <div class="panel-head"><h2>03 / SEARCH ANALYTICS</h2><span class="tag">LIVE METRICS</span></div>
      <div class="side-stat">
        <div class="metric"><span>CHARACTER POOL</span><strong>36</strong></div>
        <div class="metric"><span>MAX KEY LENGTH</span><strong>4</strong></div>
        <div class="metric"><span>SEARCH SPACE</span><strong id="space">1,727,604</strong></div>
        <div class="metric"><span>KEY LENGTH NOW</span><strong id="keylen">—</strong></div>
      </div>
      <div class="visual">
        <div class="visual-title"><span>CHARACTER POOL</span><span>0–9 / a–z</span></div>
        <div class="chars" id="chars"></div>
      </div>
      <div class="visual">
        <div class="visual-title"><span>SEARCH STRATEGY</span><span>SEQUENTIAL</span></div>
        <div style="font:11px 'DM Mono';color:#9aacc5;line-height:2">
          <div><span style="color:var(--cyan)">01</span> Generate candidate</div>
          <div><span style="color:var(--cyan)">02</span> Compare with target</div>
          <div><span style="color:var(--cyan)">03</span> Increment combination</div>
          <div><span style="color:var(--green)">04</span> Stop when matched</div>
        </div>
      </div>
      <div class="note"><b>EDUCATIONAL NOTICE</b><br>Simulasi ini berjalan sepenuhnya di browser dan hanya menguji target yang Anda masukkan sendiri. Tidak ada koneksi ke akun, login, atau layanan eksternal.</div>
    </aside>
  </main>
  <div class="footer">SECURITY LAB // PASSWORD STRENGTH EDUCATION // CLIENT-SIDE ONLY</div>
</div>

<script>
(() => {
  const alphabet = "0123456789abcdefghijklmnopqrstuvwxyz";
  const maxLength = 4;
  const $ = id => document.getElementById(id);
  let running = false, cancelled = false, attempts = 0, startedAt = 0;
  let timer = null, indices = [], length = 1, target = "";

  const totalSpace = Array.from({length:maxLength},(_,i)=>Math.pow(alphabet.length,i+1)).reduce((a,b)=>a+b,0);
  $("space").textContent = totalSpace.toLocaleString("en-US");
  $("chars").innerHTML = alphabet.split("").map(c=>`<span class="char">${c}</span>`).join("");

  function candidateFrom(indices) {
    return indices.map(i=>alphabet[i]).join("");
  }
  function resetUI() {
    attempts=0; $("attempts").textContent="0"; $("elapsed").textContent="0.00s";
    $("speed").textContent="0/s"; $("percent").textContent="0.00%";
    $("bar").style.width="0%"; $("keylen").textContent="—";
    $("status").textContent="STANDBY"; $("result").classList.remove("show");
    $("log").innerHTML='<span class="hi">[SYSTEM]</span> Simulator siap dijalankan.<br>[INFO] Target dibatasi untuk demonstrasi lokal.<br>[WAIT] Tekan START SIMULATION untuk memulai.';
    $("start").disabled=false; $("start").textContent="▶  START SIMULATION";
  }
  function finish(found) {
    running=false; clearTimeout(timer);
    const elapsed=(performance.now()-startedAt)/1000;
    $("elapsed").textContent=elapsed.toFixed(2)+"s";
    $("status").textContent=found?"MATCHED":"STOPPED";
    $("start").disabled=false; $("start").textContent="▶  RUN AGAIN";
    if(found) {
      $("found").textContent=found; $("result").classList.add("show");
      $("log").innerHTML += `<br><span class="ok">[SUCCESS]</span> Candidate matched: ${found}<br><span class="ok">[DONE]</span> Simulation completed.`;
      $("bar").style.width="100%"; $("percent").textContent="100.00%";
    }
  }
  function tick() {
    if(cancelled) return finish(false);
    const batch=12000;
    let done=false, matched=null;
    for(let n=0;n<batch;n++) {
      const candidate=candidateFrom(indices);
      attempts++;
      if(candidate===target) { matched=candidate; done=true; break; }

      let pos=length-1;
      while(pos>=0) {
        indices[pos]++;
        if(indices[pos]<alphabet.length) break;
        indices[pos]=0; pos--;
      }
      if(pos<0) {
        length++;
        if(length>maxLength) { done=true; break; }
        indices=Array(length).fill(0);
      }
    }
    const elapsed=(performance.now()-startedAt)/1000;
    $("attempts").textContent=attempts.toLocaleString("en-US");
    $("elapsed").textContent=elapsed.toFixed(2)+"s";
    $("speed").textContent=Math.round(attempts/Math.max(elapsed,.001)).toLocaleString("en-US")+"/s";
    $("keylen").textContent=Math.min(length,maxLength);
    const progress=Math.min(99.9,attempts/totalSpace*100);
    $("bar").style.width=progress+"%"; $("percent").textContent=progress.toFixed(2)+"%";
    $("log").innerHTML=`<span class="hi">[RUNNING]</span> Testing candidate: <span class="hi">${candidateFrom(indices)}</span><br>[INFO] Key length: ${Math.min(length,maxLength)}<br>[INFO] Candidates checked: ${attempts.toLocaleString("en-US")}`;
    if(matched) return finish(matched);
    if(done) return finish(null);
    timer=setTimeout(tick,0);
  }

  $("start").addEventListener("click",()=>{
    if(running) return;
    target=$("target").value.trim().toLowerCase();
    if(!target || target.length>maxLength || [...target].some(c=>!alphabet.includes(c))) {
      $("log").innerHTML='<span style="color:var(--red)">[ERROR]</span> Masukkan target 1–4 karakter, hanya huruf kecil dan angka.';
      return;
    }
    cancelled=false; running=true; attempts=0; length=1; indices=[0]; startedAt=performance.now();
    $("result").classList.remove("show"); $("start").disabled=true;
    $("start").textContent="SIMULATION RUNNING…"; $("status").textContent="RUNNING";
    $("log").innerHTML='<span class="hi">[INIT]</span> Search sequence initialized.<br>[INFO] Starting local candidate generation…';
    tick();
  });
  $("reset").addEventListener("click",()=>{
    cancelled=true; running=false; clearTimeout(timer); resetUI();
  });
})();
</script>
</body>
</html>
