<?php
/**
 * Component: Review Card (Google-style)
 */
?>
<div class="card review-card" style="padding:1.5rem;">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.75rem;">
    <strong><?= htmlspecialchars($r['name']) ?></strong>
    <span style="color:var(--gold);font-size:0.85rem;">★★★★★</span>
  </div>
  <p style="font-size:0.9rem;color:var(--text-muted);margin:0;"><?= htmlspecialchars($r['text']) ?></p>
  <div style="margin-top:0.75rem;font-size:0.75rem;color:var(--gold-dark);">Google Review</div>
</div>
