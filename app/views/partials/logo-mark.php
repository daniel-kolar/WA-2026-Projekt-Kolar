<?php
// Inline guitar-in-circle mark. Inherits text color via currentColor so it
// adapts to the surrounding component (navbar brand, hero, dark/light theme).
// Override by passing $size and/or $class before include.
$size  = isset($size)  ? (int)$size : 32;
$class = isset($class) ? (string)$class : '';
?>
<svg class="<?= htmlspecialchars($class, ENT_QUOTES, 'UTF-8') ?>"
     width="<?= $size ?>" height="<?= $size ?>"
     viewBox="0 0 64 64" fill="none"
     stroke="currentColor" stroke-width="2.5"
     stroke-linejoin="round" stroke-linecap="round"
     aria-hidden="true" focusable="false">
    <circle cx="32" cy="32" r="29"/>
    <rect x="29" y="9.5" width="6" height="4" rx="0.5" fill="currentColor" stroke="none"/>
    <line x1="32" y1="14" x2="32" y2="32" stroke-width="3"/>
    <line x1="30" y1="18" x2="34" y2="18" stroke-width="0.8"/>
    <line x1="30" y1="22" x2="34" y2="22" stroke-width="0.8"/>
    <line x1="30" y1="26" x2="34" y2="26" stroke-width="0.8"/>
    <line x1="30" y1="30" x2="34" y2="30" stroke-width="0.8"/>
    <path d="M32 32.5 C 22 32.5 18.5 40 18.5 47 C 18.5 53 24 56.5 32 56.5 C 40 56.5 45.5 53 45.5 47 C 45.5 40 42 32.5 32 32.5 Z"/>
    <circle cx="32" cy="45" r="3" stroke-width="1.5"/>
</svg>
