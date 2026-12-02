<?php /** Gold divider: line · diamond · line. Props: light (opt bool). */ ?>
<span class="ornament<?= !empty($light) ? ' ornament--light' : '' ?>" aria-hidden="true">
    <svg viewBox="0 0 120 12" focusable="false"><path d="M0 6h50M70 6h50" stroke="currentColor" stroke-width=".8"/><path d="M60 1l5 5-5 5-5-5z" fill="none" stroke="currentColor" stroke-width=".8"/><circle cx="60" cy="6" r="1.2" fill="currentColor"/></svg>
</span>
