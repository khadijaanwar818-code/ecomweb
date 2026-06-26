<?php include 'header.php'; ?>
<div class="main-container" style="display: flex; gap: 40px;">
    <div style="flex: 2;">
        <h1 style="font-size: 28px; font-weight: 800; margin-bottom: 32px;">Manifest Infrastructure Allocation Stream</h1>
        <?php if(empty($_SESSION['cart'])): ?>
            <div class="glassmorphism" style="padding: 60px; text-align: center; border-radius: 24px; color: var(--text-muted);">No operational allocations registered.</div>
        <?php else: ?>
            <div style="display: flex; flex-direction: column; gap: 16px;">
                <?php 
                $subtotal = 0;
                foreach($_SESSION['cart'] as $item): 
                    $p = $products[$item['id']];
                    $subtotal += ($p['price'] * $item['qty']);
                ?>
                    <div class="glassmorphism" style="padding: 20px; border-radius: 20px; display: flex; align-items: center; gap: 24px;">
                        <img src="<?= $p['image'] ?>" alt="Unit representation asset matrix" style="width: 70px; height: 70px; border-radius: 12px; object-fit: cover;">
                        <div style="flex: 1;">
                            <h3 style="font-size: 15px; font-weight: 600;"><?= $p['name'] ?></h3>
                            <span style="font-size: 11px; color: var(--text-muted);">Quantity Unit Node Matrix allocation: <strong><?= $item['qty'] ?></strong></span>
                        </div>
                        <div style="font-size: 16px; font-weight: 800; color: var(--accent); text-align: right; min-w: 80px;">$<?= $p['price'] * $item['qty'] ?></div>
                        <a href="config.php?action=remove_from_cart&id=<?= $item['id'] ?>" style="color: #f87171; text-decoration: none; font-size: 12px; font-weight:700; margin-left: 12px;">De-allocate</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    <?php if(!empty($_SESSION['cart'])): ?>
        <div style="flex: 1;">
            <div class="glassmorphism" style="padding: 32px; border-radius: 24px; position: sticky; top: 120px; display: flex; flex-direction: column; gap: 24px;">
                <h3 style="font-size: 14px; text-transform: uppercase; letter-spacing: 1px; color: var(--text-muted);">Accounting Aggregations</h3>
                <div style="display: flex; justify-content: space-between; font-size: 13px;">
                    <span style="color: var(--text-muted);">Subtotal Value processing</span>
                    <span style="font-weight: 700;">$<?= $subtotal ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 13px; border-bottom: 1px solid var(--border-glass); padding-bottom: 16px;">
                    <span style="color: var(--text-muted);">Logistics Matrix routing</span>
                    <span style="color: var(--accent); font-weight: 700;">FREE CONDUIT</span>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 16px; font-weight: 800;">
                    <span>Total Cost Tally</span>
                    <span style="color: var(--accent);">$<?= $subtotal ?></span>
                </div>
                <a href="checkout.php" class="btn-premium" style="text-align: center; margin-top: 12px;">Route Secure Checkout Matrix</a>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php include 'footer.php'; ?>