<?php include 'header.php'; ?>
<div class="main-container" style="max-width: 600px; margin: 0 auto;">
    <div class="glassmorphism" style="padding: 40px; border-radius: 24px;">
        <h1 style="font-size: 24px; font-weight: 800; margin-bottom: 8px; text-align: center;">Secure Cryptographic Gateway</h1>
        <p style="font-size: 11px; color: var(--text-muted); text-align: center; margin-bottom: 32px;">Verify identity allocation and map data to destination protocols.</p>
        
        <form onsubmit="event.preventDefault(); alert('Vault validation complete. Signal synchronized.'); window.location.href='index.php';" style="display: flex; flex-direction: column; gap: 16px;">
            <input required type="text" placeholder="Identity Anchor (Full Legal Name)" style="width: 100%; background: #090f24; border: 1px solid var(--border-glass); padding: 14px; border-radius: 12px; color: white; font-size: 12px;">
            <input required type="text" placeholder="Physical Delivery Terminal Address Coordinates" style="width: 100%; background: #090f24; border: 1px solid var(--border-glass); padding: 14px; border-radius: 12px; color: white; font-size: 12px;">
            <input required type="text" placeholder="Vault Extraction Access Identifier (Card Number)" style="width: 100%; background: #090f24; border: 1px solid var(--border-glass); padding: 14px; border-radius: 12px; color: white; font-size: 12px;">
            <button type="submit" class="btn-premium" style="width: 100%; padding: 16px; margin-top: 12px;">Authorize Telemetry Extraction</button>
        </form>
    </div>
</div>
<?php include 'footer.php'; ?>