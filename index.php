<?php include 'header.php'; ?>
<div class="aurora-orb" style="top: -100px; left: -100px;"></div>

<div class="main-container">
    <section style="display: flex; align-items: center; min-height: 70vh; margin-bottom: 100px;">
        <div style="flex: 1; padding-right: 40px;">
            <h1 style="font-size: 64px; font-weight: 800; line-height: 1.1; margin-bottom: 24px; tracking-tight">
                Synthesized <br><span style="background: linear-gradient(90deg, var(--accent), var(--secondary)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Cyber-Luxe</span> Array
            </h1>
            <p style="color: var(--text-muted); font-size: 16px; line-height: 1.6; max-width: 480px; margin-bottom: 40px;">
                Experience high-fidelity structural nodes engineered for absolute physical integration with end-user node terminals.
            </p>
            <a href="products.php" class="btn-premium">Initialize Core Catalog</a>
        </div>
        <div style="flex: 1; display: flex; justify-content: center; position: relative;">
            <div style="position: absolute; width: 350px; height: 350px; background: var(--primary); filter: blur(120px); opacity: 0.2;"></div>
            <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=700&q=80" alt="Core Unit asset node" style="width: 80%; transform: rotate(-10deg); filter: drop-shadow(0 30px 50px rgba(0,212,255,0.25));">
        </div>
    </section>

    <h2 style="font-size: 28px; font-weight: 700; margin-bottom: 40px;">High-Tier Deployments / <span style="color: var(--accent);">Hot Units</span></h2>
    <div class="grid-layout">
        <?php foreach(array_slice($products, 0, 4) as $prod): ?>
            <div class="glassmorphism product-card">
                <div class="img-container">
                    <img src="<?= $prod['image'] ?>" alt="<?= $prod['name'] ?>">
                </div>
                <span style="font-size: 10px; color: var(--accent); font-weight: 700; text-transform: uppercase; letter-spacing: 2px; margin-top: 16px;"><?= $prod['brand'] ?></span>
                <h3 style="font-size: 16px; margin: 6px 0 12px 0;"><?= $prod['name'] ?></h3>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: auto; pt-12;">
                    <span style="font-size: 18px; font-weight: 800; color: var(--text-primary);">$<?= $prod['price'] ?></span>
                    <a href="product-details.php?id=<?= $prod['id'] ?>" class="btn-premium" style="padding: 8px 16px; font-size: 10px;">Load Parameters</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php include 'footer.php'; ?>