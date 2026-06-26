<?php 
include 'header.php'; 

$sortBy = $_GET['sort'] ?? 'default';
$maxPrice = $_GET['price'] ?? 2500;
$category = $_GET['category'] ?? 'all';

$matchedIds = computeFilteredCatalog($sortBy, $maxPrice, $category);
?>

<div class="main-container" style="display: flex; gap: 40px;">
    <aside class="glassmorphism" style="width: 320px; padding: 24px; border-radius: 24px; height: fit-content; position: sticky; top: 120px;">
        <h3 style="font-size: 16px; font-weight:700; margin-bottom: 20px;">Filter Options</h3>
        
        <form method="GET" action="products.php" style="display: flex; flex-direction: column; gap: 24px;">
            <div>
                <label style="display: block; font-size: 12px; font-weight: 600; color: var(--text-muted); margin-bottom: 8px;">Product Category</label>
                <select name="category" onchange="this.form.submit()" style="width: 100%; background: #090f24; border: 1px solid var(--border-glass); padding: 12px; border-radius: 8px; color: white; font-size: 13px;">
                    <option value="all">📁 Show All Categories</option>
                    <?php foreach($categories as $slug => $name): ?>
                        <option value="<?= $slug ?>" <?= $category == $slug ? 'selected' : '' ?>><?= $name ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label style="display: block; font-size: 12px; font-weight: 600; color: var(--text-muted); margin-bottom: 8px;">Sort Order</label>
                <select name="sort" onchange="this.form.submit()" style="width: 100%; background: #090f24; border: 1px solid var(--border-glass); padding: 12px; border-radius: 8px; color: white; font-size: 13px;">
                    <option value="default" <?= $sortBy == 'default' ? 'selected' : '' ?>>Standard Sorting</option>
                    <option value="price-low" <?= $sortBy == 'price-low' ? 'selected' : '' ?>>Price: Low to High</option>
                    <option value="price-high" <?= $sortBy == 'price-high' ? 'selected' : '' ?>>Price: High to Low</option>
                    <option value="rating" <?= $sortBy == 'rating' ? 'selected' : '' ?>>Customer Rating</option>
                </select>
            </div>
            <div>
                <label style="display: flex; justify-content: space-between; font-size: 12px; font-weight:600; color: var(--text-muted); margin-bottom: 8px;">
                    <span>Maximum Price</span>
                    <span style="color: var(--accent); font-weight:700;">$<?= $maxPrice ?></span>
                </label>
                <input type="range" name="price" min="20" max="2500" value="<?= $maxPrice ?>" onchange="this.form.submit()" style="width: 100%; accent-color: var(--accent);">
            </div>
        </form>
    </aside>

    <main style="flex: 1;">
        <div class="grid-layout">
            <?php 
            $rendered = false;
            foreach($matchedIds as $id) {
                if(isset($products[$id])) {
                    $prod = $products[$id];
                    $rendered = true;
                    ?>
                    <div class="glassmorphism product-card">
                        <div class="img-container">
                            <img src="<?= $prod['image'] ?>" alt="<?= $prod['name'] ?>">
                        </div>
                        <span style="font-size: 11px; color: var(--text-muted); text-transform: uppercase; margin-top: 16px; font-weight:600;"><?= $prod['brand'] ?></span>
                        <h3 style="font-size: 16px; margin: 4px 0 12px 0; font-weight: 700;"><?= $prod['name'] ?></h3>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: auto;">
                            <span style="font-size: 18px; font-weight: 800; color: var(--text-primary);">$<?= $prod['price'] ?></span>
                            <a href="product-details.php?id=<?= $prod['id'] ?>" class="btn-premium" style="padding: 10px 18px; font-size: 12px;">View Product</a>
                        </div>
                    </div>
                    <?php
                }
            }
            if(!$rendered) {
                echo "<div class='glassmorphism' style='padding: 80px; text-align: center; border-radius: 24px; color: var(--text-muted); grid-column: 1/-1;'>No matching products found within this filter range loop.</div>";
            }
            ?>
        </div>
    </main>
</div>
<?php include 'footer.php'; ?>