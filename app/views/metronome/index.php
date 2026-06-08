<?php
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
?>

<div class="row justify-content-center">
    <div class="col-md-9 col-lg-7">
        <h1 class="h3 mb-1">Metronom</h1>
        <p class="text-muted mb-4">Vyber tempo a spusť přehrávání. BPM můžeš měnit i během běhu.</p>

        <div class="card">
            <div class="card-body p-4">

                <!-- Visual beat indicator -->
                <div class="metronome-stage text-center mb-4">
                    <div id="beat-indicator" class="beat-indicator mx-auto" aria-hidden="true"></div>
                </div>

                <!-- BPM display -->
                <div class="text-center mb-3">
                    <span id="bpm-display" class="display-3 fw-bold">100</span>
                    <span class="bpm-unit text-muted ms-2">BPM</span>
                </div>

                <!-- BPM slider + nudge buttons -->
                <div class="d-flex align-items-center gap-2 mb-3">
                    <button type="button" class="btn btn-outline-secondary"
                            data-bpm-delta="-1" aria-label="O 1 BPM méně">−</button>
                    <input type="range" class="form-range flex-grow-1"
                           id="bpm" min="40" max="240" value="100" step="1"
                           aria-label="Tempo v BPM">
                    <button type="button" class="btn btn-outline-secondary"
                            data-bpm-delta="1" aria-label="O 1 BPM více">+</button>
                </div>

                <!-- Italian tempo presets -->
                <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bpm-preset="50">Largo · 50</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bpm-preset="76">Andante · 76</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bpm-preset="100">Moderato · 100</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bpm-preset="120">Allegretto · 120</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bpm-preset="144">Allegro · 144</button>
                </div>

                <!-- Start / Stop -->
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" id="metronome-start" class="btn btn-primary btn-lg px-4">Spustit</button>
                    <button type="button" id="metronome-stop"  class="btn btn-outline-secondary btn-lg px-4" disabled>Zastavit</button>
                </div>

                <!-- Fallback for browsers without Web Audio API -->
                <p id="metronome-fallback" class="alert alert-warning mt-4 d-none small mb-0">
                    Tvůj prohlížeč nepodporuje Web Audio API a metronom nebude zvučet.
                    Zkus aktuální verzi Chrome, Firefox nebo Edge.
                </p>

            </div>
        </div>

        <p class="text-muted small mt-3 text-center mb-0">
            Tip: italská tempová označení vycházejí z klasické hudby — od pomalého
            <em>Larga</em> po svižné <em>Allegro</em>.
        </p>
    </div>
</div>

<script src="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/js/metronome.js" defer></script>
