// Metronome — sample-accurate scheduling via Web Audio API.
// Pattern based on Chris Wilson's "A Tale of Two Clocks" (2013):
// a setInterval scheduler that looks ~100 ms ahead and queues notes
// onto AudioContext's own clock. The setInterval drift never reaches
// the audio because the audio engine reads its own timeline.

(function () {
    'use strict';

    const bpmInput     = document.getElementById('bpm');
    const bpmDisplay   = document.getElementById('bpm-display');
    const startBtn     = document.getElementById('metronome-start');
    const stopBtn      = document.getElementById('metronome-stop');
    const indicator    = document.getElementById('beat-indicator');
    const fallbackNote = document.getElementById('metronome-fallback');

    // Nothing to do on pages that don't have the metronome.
    if (!bpmInput || !startBtn || !stopBtn || !indicator) {
        return;
    }

    const AudioCtx = window.AudioContext || window.webkitAudioContext;
    if (!AudioCtx) {
        if (fallbackNote) fallbackNote.classList.remove('d-none');
        startBtn.disabled = true;
        return;
    }

    let audioContext       = null;
    let nextNoteTime       = 0;     // when (in audio time) the next click plays
    let schedulerTimer     = null;  // setInterval handle
    let scheduledNoteQueue = [];    // notes waiting for the visual draw loop
    const lookaheadMs      = 25;    // how often the scheduler wakes up
    const scheduleAhead    = 0.1;   // seconds: how far in advance we queue notes

    function getBpm() {
        const v = parseInt(bpmInput.value, 10);
        if (!Number.isFinite(v)) return 100;
        return Math.min(240, Math.max(40, v));
    }

    function updateBpmDisplay() {
        if (bpmDisplay) bpmDisplay.textContent = String(getBpm());
    }

    // Generate a short percussive click directly from an oscillator + envelope.
    // No audio file needed — keeps the project self-contained.
    function playClickAt(time) {
        const osc = audioContext.createOscillator();
        const env = audioContext.createGain();

        osc.type            = 'sine';
        osc.frequency.value = 1000;          // bright "tick"

        // Quick attack/decay envelope makes it sound percussive, not tonal.
        env.gain.setValueAtTime(0, time);
        env.gain.linearRampToValueAtTime(0.6, time + 0.002);
        env.gain.exponentialRampToValueAtTime(0.0001, time + 0.05);

        osc.connect(env);
        env.connect(audioContext.destination);

        osc.start(time);
        osc.stop(time + 0.06);
    }

    function advanceNote() {
        const secondsPerBeat = 60.0 / getBpm();
        nextNoteTime += secondsPerBeat;
    }

    function scheduler() {
        // Schedule every beat whose start time falls into the look-ahead window.
        while (nextNoteTime < audioContext.currentTime + scheduleAhead) {
            playClickAt(nextNoteTime);
            scheduledNoteQueue.push(nextNoteTime);
            advanceNote();
        }
    }

    // requestAnimationFrame loop syncs the visual pulse to the audio clock.
    function drawLoop() {
        if (!audioContext) return;
        const now = audioContext.currentTime;

        while (scheduledNoteQueue.length && scheduledNoteQueue[0] <= now) {
            scheduledNoteQueue.shift();
            // Retrigger CSS animation by removing the class, forcing reflow,
            // then re-adding it.
            indicator.classList.remove('pulse');
            void indicator.offsetWidth;
            indicator.classList.add('pulse');
        }

        if (schedulerTimer !== null) {
            requestAnimationFrame(drawLoop);
        }
    }

    function start() {
        if (!audioContext) {
            audioContext = new AudioCtx();
        }
        // Browsers may keep the context suspended until a user gesture.
        if (audioContext.state === 'suspended') {
            audioContext.resume();
        }

        nextNoteTime       = audioContext.currentTime + 0.05;
        scheduledNoteQueue = [];
        schedulerTimer     = setInterval(scheduler, lookaheadMs);
        requestAnimationFrame(drawLoop);

        startBtn.disabled = true;
        stopBtn.disabled  = false;
    }

    function stop() {
        if (schedulerTimer !== null) {
            clearInterval(schedulerTimer);
            schedulerTimer = null;
        }
        scheduledNoteQueue = [];
        indicator.classList.remove('pulse');
        startBtn.disabled = false;
        stopBtn.disabled  = true;
    }

    // ---- Wire up controls ----
    startBtn.addEventListener('click', start);
    stopBtn.addEventListener('click', stop);

    bpmInput.addEventListener('input', updateBpmDisplay);

    // Nudge buttons (− / +)
    document.querySelectorAll('[data-bpm-delta]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const delta = parseInt(btn.dataset.bpmDelta, 10) || 0;
            bpmInput.value = String(Math.min(240, Math.max(40, getBpm() + delta)));
            updateBpmDisplay();
        });
    });

    // Italian tempo presets
    document.querySelectorAll('[data-bpm-preset]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const preset = parseInt(btn.dataset.bpmPreset, 10);
            if (Number.isFinite(preset)) {
                bpmInput.value = String(preset);
                updateBpmDisplay();
            }
        });
    });

    // Spacebar toggles start/stop while focus is anywhere on the page.
    document.addEventListener('keydown', function (e) {
        if (e.code !== 'Space') return;
        const tag = (e.target && e.target.tagName) || '';
        if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT') return;
        e.preventDefault();
        if (schedulerTimer === null) start(); else stop();
    });

    updateBpmDisplay();
})();
