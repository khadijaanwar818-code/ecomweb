<?php include 'header.php'; ?>
<div class="main-container" style="max-width: 450px; margin: 0 auto;">
    <div class="glassmorphism" style="padding: 40px; border-radius: 24px;">
        <h2 style="font-size: 24px; font-weight: 800; text-align: center; margin-bottom: 8px;">Access Portal Matrix</h2>
        <p style="font-size: 11px; color: var(--text-muted); text-align: center; margin-bottom: 32px;">Secure distributed identity authentication protocol</p>
        <form onsubmit="event.preventDefault(); window.location.href='index.php';" style="display: flex; flex-direction: column; gap: 16px;">
            <input required type="email" placeholder="Node Email Routing Address" style="width: 100%; background: #090f24; border: 1px solid var(--border-glass); padding: 14px; border-radius: 12px; color: white; font-size: 12px;">
            <input required type="password" placeholder="Cryptographic Access Phrase" style="width: 100%; background: #090f24; border: 1px solid var(--border-glass); padding: 14px; border-radius: 12px; color: white; font-size: 12px;">
            <button type="submit" class="btn-premium" style="width: 100%; padding: 14px;">Execute Phase Sequence</button>
        </form>
    </div>
</div>
<?php include 'footer.php'; ?>