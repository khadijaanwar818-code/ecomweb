<?php 
include 'header.php'; 
$id = $_GET['id'] ?? 'lap-1';
$prod = $products[$id] ?? $products['lap-1'];
?>
<div class="main-container" style="display: flex; gap: 64px; align-items: center;">
    <div style="flex: 1; padding: 16px;" class="glassmorphism">
        <div class="img-container" style="border-radius: 16px;">
            <img src="<?= $prod['image'] ?>" alt="Product Capture Asset Image" style="width: 100%; height: 100%; object-fit: cover;">
        </div>
    </div>
    <div style="flex: 1;">
        <span style="font-size: 13px; font-weight: 700; text-transform: uppercase; color: var(--accent);"><?= $prod['brand'] ?></span>
        <h1 style="font-size: 42px; font-weight: 800; margin: 8px 0 16px 0;"><?= $prod['name'] ?></h1>
        <div style="font-size: 28px; font-weight: 800; color: var(--text-primary); margin-bottom: 24px;">
            $<?= $prod['price'] ?> 
            <span style="font-size: 16px; text-decoration: line-through; color: var(--text-muted); font-weight: 400; margin-left: 12px;">$<?= $prod['oldPrice'] ?></span>
        </div>
        <p style="color: var(--text-muted); font-size: 15px; line-height: 1.6; margin-bottom: 32px;"><?= $prod['description'] ?></p>
        
        <h3 style="font-size: 14px; text-transform: uppercase; margin-bottom: 16px; color: var(--text-primary);">Specifications</h3>
        <div style="margin-bottom: 40px; display: flex; flex-direction: column; gap: 12px;">
            <?php foreach($prod['specs'] as $key => $val): ?>
                <div style="display: flex; justify-content: space-between; font-size: 13px; border-bottom: 1px solid var(--border-glass); padding-bottom: 8px;">
                    <span style="color: var(--text-muted); font-weight: 500;"><?= $key ?></span>
                    <span style="color: var(--text-primary); font-weight: 700;"><?= $val ?></span>
                </div>
            <?php endforeach; ?>
        </div>

        <a href="config.php?action=add_to_cart&id=<?= $prod['id'] ?>" class="btn-premium" style="text-align: center; width: 100%; display: block;">Add to Cart</a>
    </div>
</div>
<?php include 'footer.php'; ?>