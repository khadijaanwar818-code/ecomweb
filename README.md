# Hybrid PHP & C++ Storefront

A high-performance hybrid eCommerce storefront that combines the dynamic routing of PHP with a compiled, machine-code C++ analytical backend engine.

## 🏗️ Architecture Layout
*   **Frontend & UI Layer (`products.php`, `checkout.php`, `styles.css`):** Handles user interaction, product grid layouts, checkout forms, and modern visual styling.
*   **Configuration & State Layer (`config.php`):** Manages global application settings and coordinates data mapping.
*   **Computational Core Engine (`core-engine.cpp`):** A compiled C++ file built for blazing-fast algorithmic sorting, data manipulation, or filtering calculations.

---

## 🛠️ Installation & Local Setup

### 1. Environment Placement
1. Download and install a local PHP environment tracker like **XAMPP**, **WAMP**, or **Laragon**.
2. Move this entire project folder into your server's root web directory (e.g., `C:\xampp\htdocs\your-project-folder\`).

### 2. Compiling the C++ Backend Engine
The PHP frontend executes the compiled C++ binary natively to process heavy data requests. You need to compile `core-engine.cpp` into an executable before launching.

Open your terminal, navigate to your project directory, and execute the compilation command:

```bash
# For Windows environments
g++ -static core-engine.cpp -o core-engine.exe

# For Linux / macOS environments
g++ core-engine.cpp -o core-engine
