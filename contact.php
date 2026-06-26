<?php include 'header.php'; ?>
<div class="main-container" style="display: flex; gap: 64px;">
    <div style="flex: 1; display: flex; flex-direction: column; justify-content: center;">
        <h1 style="font-size: 42px; font-weight: 800; margin-bottom: 16px;">Signal Interface</h1>
        <p style="color: var(--text-muted); font-size: 14px; line-height: 1.6; margin-bottom: 32px;">Route your transmission parameters directly through our automated ingestion queues for instantaneous matrix balancing.</p>
        <div class="glassmorphism" style="padding: 24px; border-radius: 20px; font-size: 12px; display: flex; flex-direction: column; gap: 16px;">
            <div><span style="color: var(--text-muted); display: block; margin-bottom: 4px;">Telemetry Coordinates (Phone)</span><strong style="color: var(--accent); font-size: 14px;">+1 (888) 420-AETH</strong></div>
            <div><span style="color: var(--text-muted); display: block; margin-bottom: 4px;">Secure Email Loop</span><strong style="color: var(--primary); font-size: 14px;">nodes@aetheris-systems.io</strong></div>
        </div>
    </div>
    <div style="flex: 1;">
        <form onsubmit="event.preventDefault(); alert('Transmission broadcasted successfully.');" class="glassmorphism" style="padding: 40px; border-radius: 24px; display: flex; flex-direction: column; gap: 16px;">
            <input required type="text" placeholder="Node Name Identity" style="width: 100%; background: #090f24; border: 1px solid var(--border-glass); padding: 14px; border-radius: 12px; color: white; font-size: 12px;">
            <input required type="email" placeholder="Routing Matrix Address" style="width: 100%; background: #090f24; border: 1px solid var(--border-glass); padding: 14px; border-radius: 12px; color: white; font-size: 12px;">
            <textarea required placeholder="Transmission Message Package..." rows="5" style="width: 100%; background: #090f24; border: 1px solid var(--border-glass); padding: 14px; border-radius: 12px; color: white; font-size: 12px; resize: none;"></textarea>
            <button type="submit" class="btn-premium" style="width: 100%; padding: 14px;">Broadcast Signal Package</button>
        </form>
    </div>
</div>
<?php include 'footer.php'; ?>