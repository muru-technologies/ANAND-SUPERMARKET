
<?php
$orders = [
    ["AN001", "John Mwangi", "0712345678", "Voi Town", 2500, "Pending"],
    ["AN002", "Mary Akinyi", "0723456789", "Mbuyuni", 1800, "Processing"],
    ["AN003", "Peter Kimani", "0734567890", "Mwatate", 3200, "Delivered"],
    ["AN004", "Grace Wanjiku", "0745678901", "Taveta", 4500, "Pending"],
    ["AN005", "David Otieno", "0756789012", "Wundanyi", 1200, "Processing"],
    ["AN006", "Faith Njeri", "0767890123", "Voi Town", 2800, "Delivered"]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ANAND | Orders Management</title>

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
    flex-wrap: wrap;
    gap: 15px;
}

.header h1 {
    font-size: 27px;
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
    color: #102b50;
    font-size: 27px;
}

.orders-card {
    background: white;
    padding: 25px;
    border-radius: 13px;
    overflow-x: auto;
}

.orders-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 22px;
    flex-wrap: wrap;
    gap: 15px;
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
    min-width: 850px;
    border-collapse: collapse;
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

.pending {
    background: #fff0d6;
    color: #a66b00;
}

.processing {
    background: #e0edff;
    color: #1763a5;
}

.delivered {
    background: #e1f7e9;
    color: #188344;
}

.view-btn {
    background: #102b50;
    color: white;
    padding: 8px 12px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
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
    <a href="inventory.php">🛒 Inventory</a>
    <a href="orders.php" class="active">📦 Orders</a>
    <a href="#">👥 Customers</a>
    <a href="#">🚚 Deliveries</a>
    <a href="#">💳 Payments</a>
    <a href="index.php">🏠 View Website</a>
</aside>

<main class="main">

    <div class="header">
        <h1>Orders Management</h1>
    </div>

    <section class="stats">
        <div class="stat">
            <p>Total Orders</p>
            <h2><?php echo count($orders); ?></h2>
        </div>

        <div class="stat">
            <p>Pending Orders</p>
            <h2>2</h2>
        </div>

        <div class="stat">
            <p>Delivered Orders</p>
            <h2>2</h2>
        </div>
    </section>

    <section class="orders-card">

        <div class="orders-top">
            <h2>Recent Orders</h2>

            <input
                type="text"
                class="search"
                id="searchInput"
                placeholder="Search customer or order..."
                onkeyup="searchOrders()"
            >
        </div>

        <table id="ordersTable">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Phone</th>
                    <th>Location</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td><?php echo htmlspecialchars($order[0]); ?></td>
                    <td><?php echo htmlspecialchars($order[1]); ?></td>
                    <td><?php echo htmlspecialchars($order[2]); ?></td>
                    <td><?php echo htmlspecialchars($order[3]); ?></td>
                    <td>KSh <?php echo number_format($order[4]); ?></td>
                    <td>
                        <?php
                        $class = strtolower($order[5]);
                        ?>
                        <span class="status <?php echo $class; ?>">
                            <?php echo htmlspecialchars($order[5]); ?>
                        </span>
                    </td>
                    <td>
                        <button class="view-btn"
                            onclick="viewOrder('<?php echo htmlspecialchars($order[0]); ?>')">
                            View
                        </button>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <p class="demo-note">
            Sample orders for frontend demonstration. Live order records will be connected by the backend developer.
        </p>

    </section>

</main>

<script>
function searchOrders() {
    const filter = document.getElementById("searchInput").value.toLowerCase();
    const rows = document.querySelectorAll("#ordersTable tbody tr");

    rows.forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(filter)
            ? ""
            : "none";
    });
}

function viewOrder(orderId) {
    alert("Order details for " + orderId +
          "\nLive order details will be connected by the backend developer.");
}
</script>

</body>
</html>
