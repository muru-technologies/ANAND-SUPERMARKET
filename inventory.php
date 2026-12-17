
<?php
// ANAND SUPERMARKET - Inventory Frontend
$products = [
    ["AN001", "Unga Ugali 2KG", "Flour", 180, 45],
    ["AN002", "Wheat Flour 2KG", "Flour", 170, 12],
    ["AN003", "Pishori Rice 2KG", "Rice", 350, 30],
    ["AN004", "Cooking Oil 1L", "Cooking Oil", 280, 8],
    ["AN005", "Sugar 2KG", "Sugar", 320, 55],
    ["AN006", "Tea Leaves 500G", "Beverages", 250, 0],
    ["AN007", "Maize Flour 1KG", "Flour", 100, 25],
    ["AN008", "Bar Soap", "Household", 120, 18],
    ["AN009", "Milk 500ML", "Dairy", 65, 40],
    ["AN010", "Bread", "Bakery", 70, 6]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ANAND | Inventory Management</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f3f5f9;
    color: #202b3c;
}

.sidebar {
    width: 250px;
    height: 100vh;
    position: fixed;
    background: #102b50;
    color: white;
    padding: 28px 20px;
}

.brand {
    font-size: 25px;
    font-weight: bold;
    margin-bottom: 40px;
}

.brand span {
    color: #ff4545;
}

.sidebar a {
    display: block;
    color: #dce6f3;
    text-decoration: none;
    padding: 15px;
    margin: 8px 0;
    border-radius: 8px;
}

.sidebar a:hover,
.sidebar a.active {
    background: #244b7b;
}

.main {
    margin-left: 250px;
    padding: 30px;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    gap: 15px;
    flex-wrap: wrap;
}

.header h1 {
    font-size: 27px;
}

.add-btn {
    background: #ff4545;
    color: white;
    padding: 13px 20px;
    border: none;
    border-radius: 7px;
    cursor: pointer;
    font-weight: bold;
}

.stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 25px;
}

.stat {
    background: white;
    padding: 23px;
    border-radius: 12px;
    box-shadow: 0 4px 15px #00000008;
}

.stat p {
    color: #788397;
    margin-bottom: 12px;
}

.stat h2 {
    font-size: 27px;
    color: #102b50;
}

.inventory {
    background: white;
    padding: 25px;
    border-radius: 13px;
    overflow-x: auto;
}

.inventory-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 22px;
    gap: 15px;
    flex-wrap: wrap;
}

.search {
    padding: 12px;
    border: 1px solid #dce1e9;
    border-radius: 7px;
    width: 260px;
    max-width: 100%;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
}

th, td {
    padding: 16px;
    text-align: left;
    border-bottom: 1px solid #edf0f5;
}

th {
    background: #f7f8fb;
    color: #68758a;
}

.status {
    padding: 7px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.good {
    background: #e1f7e9;
    color: #188344;
}

.low {
    background: #fff0d6;
    color: #a66b00;
}

.out {
    background: #ffe3e3;
    color: #d52c2c;
}

.demo-note {
    color: #788397;
    font-size: 13px;
    margin-top: 18px;
}

@media(max-width: 900px) {
    .stats {
        grid-template-columns: 1fr 1fr;
    }
}

@media(max-width: 650px) {
    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
    }

    .main {
        margin-left: 0;
        padding: 18px;
    }

    .stats {
        grid-template-columns: 1fr;
    }
}
</style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">ANAND<span>.</span></div>
    <a href="admin-dashboard.php">📊 Dashboard</a>
    <a href="inventory.php" class="active">🛒 Inventory</a>
    <a href="#">📦 Orders</a>
    <a href="#">👥 Customers</a>
    <a href="#">🚚 Deliveries</a>
    <a href="#">💳 Payments</a>
    <a href="index.php">🏠 View Website</a>
</aside>

<main class="main">

    <div class="header">
        <h1>Inventory Management</h1>
        <button class="add-btn" onclick="alert('Product management will be connected by the backend developer.')">
            + Add New Product
        </button>
    </div>

    <section class="stats">
        <div class="stat">
            <p>Total Products</p>
            <h2><?php echo count($products); ?></h2>
        </div>

        <div class="stat">
            <p>Low Stock Products</p>
            <h2>3</h2>
        </div>

        <div class="stat">
            <p>Out of Stock</p>
            <h2>1</h2>
        </div>
    </section>

    <section class="inventory">

        <div class="inventory-top">
            <h2>Product Inventory</h2>
            <input
                type="text"
                id="searchInput"
                class="search"
                placeholder="Search products..."
                onkeyup="searchProducts()"
            >
        </div>

        <table id="inventoryTable">
            <thead>
                <tr>
                    <th>Product ID</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><?php echo htmlspecialchars($product[0]); ?></td>
                    <td><?php echo htmlspecialchars($product[1]); ?></td>
                    <td><?php echo htmlspecialchars($product[2]); ?></td>
                    <td>KSh <?php echo number_format($product[3]); ?></td>
                    <td><?php echo $product[4]; ?></td>
                    <td>
                        <?php if ($product[4] == 0): ?>
                            <span class="status out">Out of Stock</span>
                        <?php elseif ($product[4] <= 10): ?>
                            <span class="status low">Low Stock</span>
                        <?php else: ?>
                            <span class="status good">In Stock</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <p class="demo-note">
            Demonstration inventory data only. Database integration and live stock updates will be handled by the backend developer.
        </p>

    </section>

</main>

<script>
function searchProducts() {
    const input = document.getElementById("searchInput");
    const filter = input.value.toLowerCase();
    const rows = document.querySelectorAll("#inventoryTable tbody tr");

    rows.forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(filter)
            ? ""
            : "none";
    });
}
</script>

</body>
</html>
