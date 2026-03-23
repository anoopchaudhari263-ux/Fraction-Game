<?php
// ---------------------------------------------------------
// PHP BACKEND (Assignment Requirement)
// Handles score saving if running on a PHP server.
// ---------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save_score') {
    header('Content-Type: application/json');
    // In a real app, save to MySQL/PostgreSQL here.
    echo json_encode(['status' => 'success', 'message' => 'Score saved.']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Fraction Division - Cargo Loader</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@300;500;700&display=swap" rel="stylesheet">
  
  <style>
    :root {
      --bg: #030712;
      --fg: #f9fafb;
      --muted: #6b7280;
      --accent: #00f3ff;
      --accent-glow: rgba(0, 243, 255, 0.4);
      --secondary: #ff0055;
      --card: rgba(17, 24, 39, 0.8);
      --border: rgba(0, 243, 255, 0.2);
      --success: #10b981;
    }

    * { box-sizing: border-box; }
    
    body {
      font-family: 'Rajdhani', sans-serif;
      background: var(--bg);
      color: var(--fg);
      overflow-x: hidden;
      min-height: 100vh;
    }

    /* --- Atmospheric Background --- */
    #grid-bg {
      position: fixed;
      inset: 0;
      background-image: 
        linear-gradient(rgba(0, 243, 255, 0.03) 1px, transparent 1px),
        linear-gradient(90deg, rgba(0, 243, 255, 0.03) 1px, transparent 1px);
      background-size: 50px 50px;
      mask-image: radial-gradient(ellipse at center, black 20%, transparent 70%);
      z-index: -2;
    }

    #glow-orb {
      position: fixed;
      width: 600px;
      height: 600px;
      background: radial-gradient(circle, rgba(0, 243, 255, 0.08) 0%, transparent 70%);
      top: -200px;
      left: 50%;
      transform: translateX(-50%);
      z-index: -1;
      animation: pulse-glow 8s infinite alternate;
    }

    @keyframes pulse-glow {
      from { opacity: 0.3; transform: translateX(-50%) scale(1); }
      to { opacity: 0.6; transform: translateX(-50%) scale(1.1); }
    }

    /* --- Typography --- */
    h1, h2, h3, .font-display {
      font-family: 'Orbitron', sans-serif;
      letter-spacing: 2px;
      text-transform: uppercase;
    }

    /* --- Glassmorphism Panels --- */
    .glass-panel {
      background: var(--card);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      border: 1px solid var(--border);
      border-radius: 20px;
      box-shadow: 0 0 30px rgba(0, 0, 0, 0.5);
      position: relative;
      overflow: hidden;
    }
    
    .glass-panel::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 1px;
      background: linear-gradient(90deg, transparent, var(--accent), transparent);
    }

    /* --- Visual Math Elements --- */
    
    /* The Dividend (Cargo Bay) */
    .cargo-bay-wrapper {
      position: relative;
      height: 140px;
      background: rgba(0,0,0,0.3);
      border: 2px solid rgba(255,255,255,0.1);
      border-radius: 12px;
      overflow: hidden;
      margin-bottom: 1.5rem;
    }

    /* The marker showing how much space we have (The Dividend) */
    .bay-limit-marker {
      position: absolute;
      top: 0;
      left: 0;
      height: 100%;
      border-right: 3px dashed var(--secondary);
      background: rgba(255, 0, 85, 0.05);
      transition: width 0.5s ease;
      display: flex;
      align-items: center;
      justify-content: flex-end;
      padding-right: 8px;
    }
    
    .bay-limit-marker span {
      writing-mode: vertical-rl;
      color: var(--secondary);
      font-weight: bold;
      font-size: 0.8rem;
      text-shadow: 0 0 10px var(--secondary);
    }

    /* The Divisor (Cargo Container) */
    .cargo-container {
      position: absolute;
      top: 0;
      height: 100%;
      background: linear-gradient(180deg, rgba(0, 243, 255, 0.4) 0%, rgba(0, 243, 255, 0.1) 100%);
      border-right: 2px solid rgba(255,255,255,0.5);
      box-shadow: inset 0 0 20px rgba(0, 243, 255, 0.2);
      transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .cargo-container.newly-placed {
      animation: drop-in 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    @keyframes drop-in {
      0% { opacity: 0; transform: translateY(-100%); }
      100% { opacity: 1; transform: translateY(0); }
    }

    /* Fraction Display */
    .fraction-display {
      display: inline-flex;
      flex-direction: column;
      align-items: center;
      font-family: 'Orbitron', sans-serif;
      font-weight: 700;
      padding: 0 15px;
    }

    .frac-num { color: var(--accent); font-size: 2.5rem; line-height: 1; text-shadow: 0 0 15px var(--accent-glow); }
    .frac-den { color: var(--secondary); font-size: 2.5rem; line-height: 1; text-shadow: 0 0 15px rgba(255,0,85,0.4); }
    .frac-line { width: 100%; height: 4px; background: linear-gradient(90deg, var(--accent), var(--secondary)); margin: 8px 0; border-radius: 2px; }

    /* Buttons */
    .btn-neon {
      font-family: 'Orbitron', sans-serif;
      padding: 12px 32px;
      background: transparent;
      border: 2px solid var(--accent);
      color: var(--accent);
      font-weight: 700;
      text-transform: uppercase;
      border-radius: 8px;
      cursor: pointer;
      transition: all 0.2s;
      position: relative;
      overflow: hidden;
    }

    .btn-neon:hover {
      background: var(--accent);
      color: var(--bg);
      box-shadow: 0 0 30px var(--accent-glow);
      transform: translateY(-2px);
    }

    .btn-neon:active { transform: translateY(0); }

    .btn-fill {
      background: linear-gradient(45deg, var(--accent), #0099ff);
      border: none;
      color: var(--bg);
      box-shadow: 0 0 20px var(--accent-glow);
    }
    
    .btn-fill:hover {
      background: #fff;
      box-shadow: 0 0 40px var(--accent-glow);
    }

    /* Input Fields */
    .input-cyber {
      background: rgba(0,0,0,0.5);
      border: 2px solid var(--border);
      color: var(--accent);
      font-family: 'Orbitron', sans-serif;
      font-size: 1.5rem;
      width: 80px;
      text-align: center;
      padding: 8px;
      border-radius: 8px;
      outline: none;
      transition: all 0.3s;
    }

    .input-cyber:focus {
      border-color: var(--accent);
      box-shadow: 0 0 15px var(--accent-glow);
    }

    /* Celebration FX */
    .celebration-particle {
      position: fixed;
      pointer-events: none;
      border-radius: 50%;
      animation: float-up 1s ease-out forwards;
    }

    @keyframes float-up {
      0% { transform: translateY(0) scale(1); opacity: 1; }
      100% { transform: translateY(-100px) scale(0); opacity: 0; }
    }

    /* Screen Transitions */
    .screen { transition: opacity 0.5s ease, transform 0.5s ease; }
    .screen.hidden { opacity: 0; pointer-events: none; position: absolute; transform: scale(0.95); }
    .screen.active { opacity: 1; pointer-events: auto; position: relative; transform: scale(1); }

    /* Feedback Colors */
    .text-success { color: var(--success); text-shadow: 0 0 10px rgba(16, 185, 129, 0.5); }
    .text-error { color: var(--secondary); text-shadow: 0 0 10px rgba(255, 0, 85, 0.5); }

  </style>
</head>
<body class="flex flex-col items-center justify-center min-h-screen p-4">

  <!-- Atmosphere -->
  <div id="grid-bg"></div>
  <div id="glow-orb"></div>

  <div class="w-full max-w-4xl z-10">
    
    <!-- HEADER -->
    <header class="flex justify-between items-center mb-8 px-2">
      <div class="flex items-center gap-3">
        <div class="w-3 h-3 rounded-full bg-[var(--accent)] animate-pulse"></div>
        <span class="font-display text-sm text-[var(--muted)]">SYS ONLINE</span>
      </div>
      <h1 class="text-xl md:text-2xl font-display tracking-widest text-center">CARGO LOADER</h1>
      <div class="font-display text-sm text-[var(--accent)]" id="hud-score">SCORE: 0</div>
    </header>

    <!-- INTRO SCREEN -->
    <div id="intro-screen" class="glass-panel p-8 md:p-12 text-center screen active">
      <div class="w-16 h-16 mx-auto mb-6 border-2 border-[var(--accent)] rounded-full flex items-center justify-center animate-pulse">
        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-[var(--accent)]">
          <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
          <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
          <line x1="12" y1="22.08" x2="12" y2="12"></line>
        </svg>
      </div>
      <h2 class="text-3xl md:text-4xl font-bold mb-4">Mission Briefing</h2>
      <p class="text-lg text-[var(--muted)] mb-8 max-w-md mx-auto">
        Master <span class="text-[var(--fg)]">Fraction Division</span> by loading cargo containers into the bay.
        <br><br>
        The question is simple: <br>
        <span class="text-[var(--accent)] font-bold">"How many containers fit?"</span>
      </p>
      <div class="flex justify-center gap-4 flex-wrap">
        <button onclick="startGame(1)" class="btn-neon">Start Training</button>
        <button onclick="startGame(3)" class="btn-neon btn-fill">Challenge Mode</button>
      </div>
    </div>

    <!-- GAME SCREEN -->
    <div id="game-screen" class="screen hidden">
      
      <!-- Problem Display -->
      <div class="glass-panel p-6 mb-6">
        <div class="flex justify-center items-center gap-4 md:gap-8">
          <!-- Dividend -->
          <div class="text-center">
            <div class="text-xs text-[var(--muted)] mb-1 tracking-widest">BAY SIZE</div>
            <div class="fraction-display">
              <span class="frac-num" id="disp-dividend-n">1</span>
              <div class="frac-line"></div>
              <span class="frac-den" id="disp-dividend-d">2</span>
            </div>
          </div>
          
          <div class="text-3xl text-[var(--muted)]">÷</div>
          
          <!-- Divisor -->
          <div class="text-center">
            <div class="text-xs text-[var(--muted)] mb-1 tracking-widest">BOX SIZE</div>
            <div class="fraction-display">
              <span class="frac-num" id="disp-divisor-n">1</span>
              <div class="frac-line"></div>
              <span class="frac-den" id="disp-divisor-d">4</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Visual Area -->
      <div class="glass-panel p-6 mb-6">
        <div class="flex justify-between items-center mb-2 px-2">
          <span class="text-xs text-[var(--muted)]">0</span>
          <span class="text-xs text-[var(--accent)]" id="visual-status">CONTAINERS: 0</span>
          <span class="text-xs text-[var(--muted)]">1 WHOLE</span>
        </div>
        
        <div class="cargo-bay-wrapper" id="bay-visual">
          <div class="bay-limit-marker" id="bay-marker">
            <span>LIMIT</span>
          </div>
          <!-- Containers will be injected here -->
        </div>

        <div class="flex flex-col md:flex-row justify-between items-center mt-6 gap-4">
           <button id="btn-load" onclick="loadContainer()" class="btn-neon btn-fill w-full md:w-auto">
             Load Container
           </button>
           <div class="flex gap-2">
             <button onclick="clearBay()" class="btn-neon text-xs">Clear Bay</button>
             <button onclick="showHint()" class="btn-neon text-xs">Hint</button>
           </div>
        </div>
      </div>

      <!-- Input Area -->
      <div class="glass-panel p-6">
        <div class="flex flex-col md:flex-row justify-between items-center gap-6">
          <div class="flex items-center gap-3">
            <span class="text-[var(--muted)]">ANSWER:</span>
            <input type="number" id="ans-n" class="input-cyber" placeholder="N">
            <span class="text-2xl text-[var(--muted)]">/</span>
            <input type="number" id="ans-d" class="input-cyber" placeholder="D">
            
            <span class="text-[var(--muted)] ml-4 mr-2">OR</span>
            
            <input type="number" step="0.01" id="ans-dec" class="input-cyber w-24" placeholder="Dec">
          </div>
          
          <button onclick="checkAnswer()" class="btn-neon w-full md:w-auto">Submit</button>
        </div>
        <div id="feedback-area" class="text-center mt-4 h-6 font-bold"></div>
      </div>

    </div>

    <!-- COMPLETE SCREEN -->
    <div id="complete-screen" class="glass-panel p-8 text-center screen hidden">
        <h2 class="text-3xl font-bold mb-2 text-[var(--success)]">MISSION COMPLETE</h2>
        <p class="text-[var(--muted)] mb-8">Level Cleared</p>
        <div class="text-6xl font-display mb-8 text-[var(--accent)]" id="final-score">0</div>
        <button onclick="nextLevel()" class="btn-neon btn-fill">Next Mission</button>
    </div>

  </div>

  <script>
    // --- AUDIO ENGINE (No external files needed) ---
    const AudioCtx = window.AudioContext || window.webkitAudioContext;
    const audioCtx = new AudioCtx();

    function playSound(type) {
      if (audioCtx.state === 'suspended') audioCtx.resume();
      const osc = audioCtx.createOscillator();
      const gainNode = audioCtx.createGain();
      osc.connect(gainNode);
      gainNode.connect(audioCtx.destination);

      if (type === 'place') {
        osc.type = 'sine';
        osc.frequency.setValueAtTime(440, audioCtx.currentTime);
        osc.frequency.exponentialRampToValueAtTime(880, audioCtx.currentTime + 0.1);
        gainNode.gain.setValueAtTime(0.1, audioCtx.currentTime);
        gainNode.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.1);
        osc.start();
        osc.stop(audioCtx.currentTime + 0.1);
      } else if (type === 'success') {
        osc.type = 'square';
        osc.frequency.setValueAtTime(523.25, audioCtx.currentTime); // C5
        osc.frequency.setValueAtTime(659.25, audioCtx.currentTime + 0.1); // E5
        osc.frequency.setValueAtTime(783.99, audioCtx.currentTime + 0.2); // G5
        gainNode.gain.setValueAtTime(0.1, audioCtx.currentTime);
        gainNode.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.4);
        osc.start();
        osc.stop(audioCtx.currentTime + 0.4);
      } else if (type === 'error') {
        osc.type = 'sawtooth';
        osc.frequency.setValueAtTime(150, audioCtx.currentTime);
        osc.frequency.exponentialRampToValueAtTime(50, audioCtx.currentTime + 0.2);
        gainNode.gain.setValueAtTime(0.1, audioCtx.currentTime);
        gainNode.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.2);
        osc.start();
        osc.stop(audioCtx.currentTime + 0.2);
      }
    }

    // --- GAME LOGIC ---
    const state = {
      level: 1,
      score: 0,
      problemNo: 0,
      problems: [],
      current: null,
      containersLoaded: 0,
      answer: null
    };

    // Problem Bank
    const LEVELS = {
      1: [ { n: 1, d: 2, sn: 1, sd: 4 }, { n: 3, d: 4, sn: 1, sd: 4 }, { n: 2, d: 3, sn: 1, sd: 3 } ],
      2: [ { n: 1, d: 2, sn: 1, sd: 4 }, { n: 3, d: 4, sn: 1, sd: 8 }, { n: 5, d: 6, sn: 1, sd: 6 } ],
      3: [ { n: 2, d: 3, sn: 2, sd: 9 }, { n: 4, d: 5, sn: 2, sd: 15 }, { n: 3, d: 4, sn: 3, sd: 8 } ]
    };

    function startGame(lvl) {
      state.level = lvl;
      state.score = 0;
      state.problemNo = 0;
      state.problems = LEVELS[lvl] || LEVELS[1];
      
      updateScore();
      switchScreen('game-screen');
      loadProblem();
    }

    function loadProblem() {
      const p = state.problems[state.problemNo];
      state.current = p;
      state.containersLoaded = 0;
      
      // Calculate Answer: (n/d) ÷ (sn/sd) = (n*sd) / (d*sn)
      const ansN = p.n * p.sd;
      const ansD = p.d * p.sn;
      const gcd = getGCD(ansN, ansD);
      
      state.answer = {
        n: ansN / gcd,
        d: ansD / gcd,
        dec: (ansN / ansD)
      };

      // Update UI Text
      document.getElementById('disp-dividend-n').innerText = p.n;
      document.getElementById('disp-dividend-d').innerText = p.d;
      document.getElementById('disp-divisor-n').innerText = p.sn;
      document.getElementById('disp-divisor-d').innerText = p.sd;
      
      document.getElementById('ans-n').value = '';
      document.getElementById('ans-d').value = '';
      document.getElementById('ans-dec').value = '';
      document.getElementById('feedback-area').innerHTML = '';
      
      clearBay();
      
      // Set Bay Marker Width (Dividend)
      const bayMarker = document.getElementById('bay-marker');
      const bayWidth = (p.n / p.d) * 100;
      bayMarker.style.width = bayWidth + '%';
    }

    function loadContainer() {
      const p = state.current;
      
      // Check if we can fit more
      // Current coverage = containersLoaded * (sn/sd)
      // Max coverage = n/d
      if (state.containersLoaded * (p.sn / p.sd) >= (p.n / p.d) + 0.0001) {
         playSound('error');
         shakeScreen();
         return;
      }

      state.containersLoaded++;
      playSound('place');

      // Visual Logic
      const bay = document.getElementById('bay-visual');
      const container = document.createElement('div');
      container.className = 'cargo-container newly-placed';
      
      // Width relative to the FULL bar (1 whole)
      // Container size = (sn/sd)
      const widthPercent = (p.sn / p.sd) * 100;
      
      // Left position: (containersLoaded - 1) * widthPercent
      // However, we want to show them stacking.
      const leftPos = (state.containersLoaded - 1) * widthPercent;
      
      container.style.width = widthPercent + '%';
      container.style.left = leftPos + '%';
      container.innerHTML = `<span class="text-xs font-bold opacity-50">${state.containersLoaded}</span>`;
      
      bay.appendChild(container);
      document.getElementById('visual-status').innerText = `CONTAINERS: ${state.containersLoaded}`;
    }

    function clearBay() {
      const bay = document.getElementById('bay-visual');
      // Keep the marker, remove containers
      const marker = document.getElementById('bay-marker');
      bay.innerHTML = '';
      bay.appendChild(marker);
      state.containersLoaded = 0;
      document.getElementById('visual-status').innerText = `CONTAINERS: 0`;
    }

    function checkAnswer() {
      const uN = parseInt(document.getElementById('ans-n').value) || 0;
      const uD = parseInt(document.getElementById('ans-d').value) || 1;
      const uDec = parseFloat(document.getElementById('ans-dec').value);
      
      const correct = state.answer;
      let success = false;
      
      // Check Fraction
      if (uN > 0 && uD > 0) {
        const g = getGCD(uN, uD);
        if (uN/g === correct.n && uD/g === correct.d) success = true;
      }
      // Check Decimal
      if (!isNaN(uDec) && Math.abs(uDec - correct.dec) < 0.01) success = true;

      const area = document.getElementById('feedback-area');
      
      if (success) {
        playSound('success');
        state.score += 100;
        updateScore();
        area.innerHTML = `<span class="text-success">Correct! ${correct.n}/${correct.d} fits.</span>`;
        celebrate();
        
        setTimeout(() => {
          state.problemNo++;
          if (state.problemNo >= state.problems.length) {
            levelComplete();
          } else {
            loadProblem();
          }
        }, 1500);
      } else {
        playSound('error');
        shakeScreen();
        area.innerHTML = `<span class="text-error">Mismatch. Count the containers!</span>`;
      }
    }

    function updateScore() {
      document.getElementById('hud-score').innerText = `SCORE: ${state.score}`;
    }

    function levelComplete() {
      document.getElementById('final-score').innerText = state.score;
      switchScreen('complete-screen');
      
      // PHP Save Logic
      fetch('', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `action=save_score&score=${state.score}&level=${state.level}`
      });
    }

    function nextLevel() {
      const next = state.level + 1;
      if (LEVELS[next]) {
        startGame(next);
      } else {
        location.reload(); // Restart if no more levels
      }
    }

    function switchScreen(id) {
      document.querySelectorAll('.screen').forEach(s => {
        s.classList.remove('active');
        s.classList.add('hidden');
      });
      const target = document.getElementById(id);
      target.classList.remove('hidden');
      target.classList.add('active');
    }

    function showHint() {
      const p = state.current;
      alert(`Think: You have ${p.n}/${p.d} of a pizza. Each box holds ${p.sn}/${p.sd}. How many boxes can you fill?`);
    }

    // Utils
    function getGCD(a, b) { return b ? getGCD(b, a % b) : a; }
    
    function shakeScreen() {
      const screen = document.getElementById('game-screen');
      screen.style.animation = 'none';
      screen.offsetHeight; /* trigger reflow */
      screen.style.animation = 'shake 0.3s';
    }

    function celebrate() {
      for(let i=0; i<20; i++) {
        setTimeout(() => {
          const p = document.createElement('div');
          p.className = 'celebration-particle';
          p.style.left = Math.random() * 100 + 'vw';
          p.style.top = '50%';
          p.style.width = Math.random() * 10 + 5 + 'px';
          p.style.height = p.style.width;
          p.style.background = Math.random() > 0.5 ? 'var(--accent)' : 'var(--secondary)';
          document.body.appendChild(p);
          setTimeout(() => p.remove(), 1000);
        }, i * 30);
      }
    }

    // Add shake animation dynamically
    const style = document.createElement('style');
    style.innerHTML = `
      @keyframes shake {
        0% { transform: translateX(0); }
        25% { transform: translateX(-10px); }
        50% { transform: translateX(10px); }
        75% { transform: translateX(-10px); }
        100% { transform: translateX(0); }
      }
    `;
    document.head.appendChild(style);

  </script>
</body>
</html>
```