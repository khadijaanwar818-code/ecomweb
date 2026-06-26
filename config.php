<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$categories = [
    "laptops" => "💻 Laptops",
    "smartphones" => "📱 Smartphones",
    "wearables" => "⌚ Wearables",
    "audio" => "🎧 Audio",
    "gaming" => "🎮 Gaming",
    "tvs" => "📺 TVs",
    "cameras" => "📷 Cameras",
    "monitors" => "🖥️ Monitors",
    "accessories" => "⌨️ Accessories",
    "storage" => "💾 Storage",
    "networking" => "🌐 Networking",
    "smarthome" => "🏠 Smart Home",
    "power" => "🔋 Power",
    "drones" => "🚁 Drones",
    "creatorgear" => "🎙️ Creator Gear",
    "office" => "🖨️ Office",
    "other" => "📦 Other Products"
];

$products = [
    "lap-1" => ["id" => "lap-1", "name" => "ProBook Carbon X1", "brand" => "Aero", "category" => "laptops", "price" => 1299, "oldPrice" => 1499, "rating" => 4.8, "badge" => "Best Seller", "image" => "https://images.unsplash.com/photo-1603302576837-37561b2e2302?auto=format&fit=crop&w=500&q=80", "description" => "Ultra-thin high-performance professional production machine.", "specs" => ["Processor" => "Intel Core Ultra 7", "RAM" => "32GB DDR5"]],
    "lap-2" => ["id" => "lap-2", "name" => "Zenith Creator 16", "brand" => "Nexus", "category" => "laptops", "price" => 1899, "oldPrice" => 2099, "rating" => 4.9, "badge" => "Premium", "image" => "https://images.unsplash.com/photo-1593642632823-8f785ba67e45?auto=format&fit=crop&w=500&q=80", "description" => "4K OLED display laptop optimized for deep neural training routines.", "specs" => ["GPU" => "RTX 4080 Mobile", "Storage" => "2TB NVMe"]],
    "phone-1" => ["id" => "phone-1", "name" => "Phobos Ultra 5G", "brand" => "Titan", "category" => "smartphones", "price" => 999, "oldPrice" => 1099, "rating" => 4.7, "badge" => "New", "image" => "https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=500&q=80", "description" => "Flagship smartphone with raw machine vision processing optimization.", "specs" => ["Display" => "6.8 inch 120Hz", "Camera" => "200MP Triple"]],
    "phone-2" => ["id" => "phone-2", "name" => "Quantum Flip Play", "brand" => "Vertex", "category" => "smartphones", "price" => 799, "oldPrice" => 899, "rating" => 4.4, "badge" => null, "image" => "https://images.unsplash.com/photo-1565630916779-e303be97b6f5?auto=format&fit=crop&w=500&q=80", "description" => "Next-generation folding design matrix shell configuration.", "specs" => ["Form" => "Vertical Clamshell", "Battery" => "4500mAh"]],
    "wear-1" => ["id" => "wear-1", "name" => "Chronos Active Smartwatch", "brand" => "Pulse", "category" => "wearables", "price" => 249, "oldPrice" => 299, "rating" => 4.5, "badge" => null, "image" => "https://images.unsplash.com/photo-1508685096489-7aacd43bd3b1?auto=format&fit=crop&w=500&q=80", "description" => "Biometric structural vitals parsing monitor ecosystem.", "specs" => ["Sensors" => "ECG + SpO2 tracking", "Waterproof" => "5ATM Entry"]],
    "aud-1" => ["id" => "aud-1", "name" => "SonicBuds Pro Isolation", "brand" => "Acoustics", "category" => "audio", "price" => 199, "oldPrice" => 249, "rating" => 4.6, "badge" => "Sale", "image" => "https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=500&q=80", "description" => "Active noise canceling true spatial acoustics modules.", "specs" => ["Drivers" => "11mm Custom Dynamic", "Battery" => "40 Hours Total"]],
    "game-1" => ["id" => "game-1", "name" => "Aegis Console X-Edition", "brand" => "Overdrive", "category" => "gaming", "price" => 499, "oldPrice" => 549, "rating" => 4.8, "badge" => "Hot", "image" => "https://images.unsplash.com/photo-1486401899868-0e435ed85128?auto=format&fit=crop&w=500&q=80", "description" => "Next-generation computational processing entertainment node.", "specs" => ["Output" => "True 4K 120Hz Output", "Architecture" => "Custom RDNA3 Custom Engine"]],
    "tv-1" => ["id" => "tv-1", "name" => "Spectra 65-Inch OLED 4K", "brand" => "Vue", "category" => "tvs", "price" => 1499, "oldPrice" => 1799, "rating" => 4.7, "badge" => null, "image" => "https://images.unsplash.com/photo-1593305841991-05c297ba4575?auto=format&fit=crop&w=500&q=80", "description" => "Infinite contrast display panel array surface layer.", "specs" => ["Panel" => "OLED Self-lit Pixels", "Smart Tech" => "AI AI Hub Ingestion"]],
    "cam-1" => ["id" => "cam-1", "name" => "CineMax Mirrorless Mirror 8K", "brand" => "Optix", "category" => "cameras", "price" => 2199, "oldPrice" => 2499, "rating" => 4.9, "badge" => "Pro Choice", "image" => "https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=500&q=80", "description" => "Cinema-grade optics processing tracking pipeline mechanics.", "specs" => ["Sensor" => "Full Frame CMOS", "Video" => "8K Uncompressed 30fps"]],
    "mon-1" => ["id" => "mon-1", "name" => "Horizon UltraWide 34-Inch", "brand" => "Apex", "category" => "monitors", "price" => 549, "oldPrice" => 649, "rating" => 4.6, "badge" => "Productivity", "image" => "https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?auto=format&fit=crop&w=500&q=80", "description" => "Curved immersion panel expanding visualization operational space.", "specs" => ["Curvature" => "1500R Curve Index", "Refresh" => "165Hz Dynamic Pipeline"]],
    "acc-1" => ["id" => "acc-1", "name" => "Tactile Mechanical Keyboard", "brand" => "Click", "category" => "accessories", "price" => 129, "oldPrice" => 159, "rating" => 4.3, "badge" => null, "image" => "https://images.unsplash.com/photo-1587829741301-dc798b83add3?auto=format&fit=crop&w=500&q=80", "description" => "Gasket mounted physical actuation typing peripheral interface.", "specs" => ["Switches" => "Linear Mechanical Pre-lubed", "Connectivity" => "Tri-Mode Wireless Link"]],
    "store-1" => ["id" => "store-1", "name" => "TeraVault 2TB NVMe SSD", "brand" => "Core", "category" => "storage", "price" => 179, "oldPrice" => 199, "rating" => 4.8, "badge" => null, "image" => "https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?auto=format&fit=crop&w=500&q=80", "description" => "High velocity physical block access memory engine chip.", "specs" => ["Read Speed" => "7400 MB/s Matrix", "Interface" => "PCIe Gen 4 x4 System"]],
    "net-1" => ["id" => "net-1", "name" => "OmniMesh WiFi 7 Router", "brand" => "Link", "category" => "networking", "price" => 299, "oldPrice" => 349, "rating" => 4.5, "badge" => "Future Proof", "image" => "https://images.unsplash.com/photo-1544197150-b99a580bb7a8?auto=format&fit=crop&w=500&q=80", "description" => "Multi-band low latency wireless local distribution grid system.", "specs" => ["Standard" => "WiFi 7 Protocol Ultra", "Bands" => "2.4GHz + 5GHz + 6GHz Channels"]],
    "home-1" => ["id" => "home-1", "name" => "Aura Hub Smart Thermostat", "brand" => "Nestle", "category" => "smarthome", "price" => 149, "oldPrice" => 179, "rating" => 4.2, "badge" => null, "image" => "https://images.unsplash.com/photo-1558002038-1055907df827?auto=format&fit=crop&w=500&q=80", "description" => "Environment mapping heating/cooling regulator engine loop.", "specs" => ["Integration" => "Home Assistant Compliant", "Display" => "Circular Touch Panel"]],
    "pow-1" => ["id" => "pow-1", "name" => "VoltMax 200W Solar Power Bank", "brand" => "Juice", "category" => "power", "price" => 89, "oldPrice" => 109, "rating" => 4.4, "badge" => null, "image" => "https://images.unsplash.com/photo-1620288627223-53302f4e8c74?auto=format&fit=crop&w=500&q=80", "description" => "High density emergency power buffer battery pack system.", "specs" => ["Capacity" => "50,000mAh Node Capacity", "Outputs" => "Dual 100W Power Delivery USB-C"]],
    "drone-1" => ["id" => "drone-1", "name" => "Stratus Scout 4K Drone", "brand" => "Skyline", "category" => "drones", "price" => 749, "oldPrice" => 849, "rating" => 4.6, "badge" => "Trending", "image" => "https://images.unsplash.com/photo-1527977966376-1c8408f9f108?auto=format&fit=crop&w=500&q=80", "description" => "Autonomous spatial imaging drone with tracking software framework.", "specs" => ["Flight Time" => "45 mins Line-of-sight", "Gimbal" => "3-Axis Active Physical Mechanical"]],
    "create-1" => ["id" => "create-1", "name" => "StreamMaster XLR Cardioid Mic", "brand" => "Vocal", "category" => "creatorgear", "price" => 159, "oldPrice" => 199, "rating" => 4.7, "badge" => "Clear Sound", "image" => "https://images.unsplash.com/photo-1590602847861-f357a9332bbc?auto=format&fit=crop&w=500&q=80", "description" => "Broadcast standard audio signal capture condenser capsule setup.", "specs" => ["Pattern" => "Strict Cardioid Polar", "Connection" => "3-Pin Gold Plated XLR Output"]],
    "off-1" => ["id" => "off-1", "name" => "ErgoSit Task Chair Pro", "brand" => "Comfort", "category" => "office", "price" => 349, "oldPrice" => 429, "rating" => 4.5, "badge" => null, "image" => "https://images.unsplash.com/photo-1505797149-43b0069ec26b?auto=format&fit=crop&w=500&q=80", "description" => "Lumbar support alignment interface for extended execution times.", "specs" => ["Mesh" => "Breathable ElastoMesh Vector", "Adjustments" => "4D Directional Arms Layout"]],
    "oth-1" => ["id" => "oth-1", "name" => "Universal Cable Management Rail", "brand" => "Tidy", "category" => "other", "price" => 29, "oldPrice" => 39, "rating" => 4.1, "badge" => "Utility", "image" => "https://images.unsplash.com/photo-1558346490-a72e53ae2d4f?auto=format&fit=crop&w=500&q=80", "description" => "Under-desk physical organizational framework routing pathways.", "specs" => ["Material" => "Powder Coated Steel Strip", "Length" => "24 Inch Segment"]]
];

if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

if (isset($_GET['action'])) {
    $action = $_GET['action'];
    $pid = $_GET['id'] ?? '';

    if ($action == 'add_to_cart' && isset($products[$pid])) {
        if (isset($_SESSION['cart'][$pid])) {
            $_SESSION['cart'][$pid]['qty']++;
        } else {
            $_SESSION['cart'][$pid] = ['id' => $pid, 'qty' => 1];
        }
        header("Location: cart.php");
        exit();
    }

    if ($action == 'remove_from_cart') {
        unset($_SESSION['cart'][$pid]);
        header("Location: cart.php");
        exit();
    }
}

function computeFilteredCatalog($sortBy, $maxPrice, $category) {
    $sort = escapeshellarg($sortBy);
    $price = escapeshellarg($maxPrice);
    $cat = escapeshellarg($category);

    $output = shell_exec(__DIR__ . "/core-engine.exe $sort $price $cat");
    
    if (empty(trim($output))) {
        return [];
    }
    return explode(',', trim($output));
}
?>