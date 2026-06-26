#include <iostream>
#include <string>
#include <vector>
#include <sstream>
#include <algorithm>

struct Product
{
    std::string id;
    std::string name;
    std::string brand;
    std::string category;
    double price;
    double rating;
};

int main(int argc, char *argv[])
{
    if (argc < 4)
    {
        std::cout << "ERROR: Invalid argument layout structure.";
        return 1;
    }

    std::string sortBy = argv[1];
    double maxPrice = std::stod(argv[2]);
    std::string catFilter = argv[3];

    // Master Enterprise Dataset covering all requested categories
    std::vector<Product> dataset = {
        // Laptops
        {"lap-1", "ProBook Carbon X1", "Aero", "laptops", 1299.0, 4.8},
        {"lap-2", "Zenith Creator 16", "Nexus", "laptops", 1899.0, 4.9},
        // Smartphones
        {"phone-1", "Phobos Ultra 5G", "Titan", "smartphones", 999.0, 4.7},
        {"phone-2", "Quantum Flip Play", "Vertex", "smartphones", 799.0, 4.4},
        // Wearables
        {"wear-1", "Chronos Active Smartwatch", "Pulse", "wearables", 249.0, 4.5},
        // Audio
        {"aud-1", "SonicBuds Pro Isolation", "Acoustics", "audio", 199.0, 4.6},
        // Gaming
        {"game-1", "Aegis Console X-Edition", "Overdrive", "gaming", 499.0, 4.8},
        // TVs
        {"tv-1", "Spectra 65-Inch OLED 4K", "Vue", "tvs", 1499.0, 4.7},
        // Cameras
        {"cam-1", "CineMax Mirrorless Mirror 8K", "Optix", "cameras", 2199.0, 4.9},
        // Monitors
        {"mon-1", "Horizon UltraWide 34-Inch", "Apex", "monitors", 549.0, 4.6},
        // Accessories
        {"acc-1", "Tactile Mechanical Keyboard", "Click", "accessories", 129.0, 4.3},
        // Storage
        {"store-1", "TeraVault 2TB NVMe SSD", "Core", "storage", 179.0, 4.8},
        // Networking
        {"net-1", "OmniMesh WiFi 7 Router", "Link", "networking", 299.0, 4.5},
        // Smart Home
        {"home-1", "Aura Hub Smart Thermostat", "Nestle", "smarthome", 149.0, 4.2},
        // Power
        {"pow-1", "VoltMax 200W Solar Power Bank", "Juice", "power", 89.0, 4.4},
        // Drones
        {"drone-1", "Stratus Scout 4K Drone", "Skyline", "drones", 749.0, 4.6},
        // Creator Gear
        {"create-1", "StreamMaster XLR Cardioid Mic", "Vocal", "creatorgear", 159.0, 4.7},
        // Office
        {"off-1", "ErgoSit Task Chair Pro", "Comfort", "office", 349.0, 4.5},
        // Other Products
        {"oth-1", "Universal Cable Management Rail", "Tidy", "other", 29.0, 4.1}};

    std::vector<Product> filtered;

    for (const auto &prod : dataset)
    {
        if (prod.price <= maxPrice)
        {
            if (catFilter == "all" || prod.category == catFilter)
            {
                filtered.push_back(prod);
            }
        }
    }

    if (sortBy == "price-low")
    {
        std::sort(filtered.begin(), filtered.end(), [](const Product &a, const Product &b)
                  { return a.price < b.price; });
    }
    else if (sortBy == "price-high")
    {
        std::sort(filtered.begin(), filtered.end(), [](const Product &a, const Product &b)
                  { return a.price > b.price; });
    }
    else if (sortBy == "rating")
    {
        std::sort(filtered.begin(), filtered.end(), [](const Product &a, const Product &b)
                  { return a.rating > b.rating; });
    }

    for (size_t i = 0; i < filtered.size(); ++i)
    {
        std::cout << filtered[i].id;
        if (i < filtered.size() - 1)
            std::cout << ",";
    }

    return 0;
}