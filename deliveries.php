
<?php
$deliveries = [
    ["AN001", "John Mwangi", "0712345678", "Voi Town", 100, "Pending", "Not Assigned"],
    ["AN002", "Mary Akinyi", "0723456789", "Mbuyuni", 150, "On the Way", "James"],
    ["AN003", "Peter Kimani", "0734567890", "Mwatate", 250, "Delivered", "Brian"],
    ["AN004", "Grace Wanjiku", "0745678901", "Taveta", 350, "Pending", "Not Assigned"],
    ["AN005", "David Otieno", "0756789012", "Wundanyi", 300, "On the Way", "Kevin"],
    ["AN006", "Faith Njeri", "0767890123", "Voi Town", 100, "Delivered", "James"]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ANAND | Delivery Management</title>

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
    margin-bottom: 30px;
}

.header h1 {
    font-size: 27px;
}

.header p {
    color: #788397;
    margin-top: 8px;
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

.delivery-card {
    background: white;
    padding: 25px;
    border-radius: 13px;
    overflow-x: auto;
}

.delivery-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 22px;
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
    min-width: 950px;
    border-collapse: collapse;
}

th, td {
    padding: 15px;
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

.onway {
    background: #e0edff;
    color: #1763a5;
}

.delivered {
    background: #e1f7e9;
    color: #188344;
}

.assign-btn {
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
    <a href="orders.php">📦 Orders</a>
    <a href="customers.php">👥 Customers</a>
    <a href="deliveries.php" class="active">🚚 Deliveries</a>
    <a href="#">💳 Payments</a>
    <a href="index.php">🏠 View Website</a>
</aside>

<main class="main">

    <div class="header">
        <h1>Delivery Management</h1>
        <p>Monitor supermarket orders and delivery operations.</p>
    </div>

    <section class="stats">

        <div class="stat">
            <p>Total Deliveries</p>
            <h2><?php echo count($deliveries); ?></h2>
        </div>

        <div class="stat">
            <p>Pending Deliveries</p>
            <h2>2</h2>
        </div>

        <div class="stat">
            <p>Completed Deliveries</p>
            <h2>2</h2>
        </div>

    </section>

    <section class="delivery-card">

        <div class="delivery-top">
            <h2>Delivery Records</h2>

            <input
                type="text"
                id="searchInput"
                class="search"
                placeholder="Search deliveries..."
                onkeyup="searchDeliveries()"
            >
        </div>

        <table id="deliveryTable">

            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Phone</th>
                    <th>Location</th>
                    <th>Fee</th>
                    <th>Status</th>
                    <th>Delivery Person</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

            <?php foreach ($deliveries as $delivery): ?>

                <tr>
                    <td><?php echo htmlspecialchars($delivery[0]); ?></td>
                    <td><?php echo htmlspecialchars($delivery[1]); ?></td>
                    <td><?php echo htmlspecialchars($delivery[2]); ?></td>
                    <td><?php echo htmlspecialchars($delivery[3]); ?></td>
                    <td>KSh <?php echo number_format($delivery[4]); ?></td>

                    <td>
                        <?php
                        $statusClass = [
                            "Pending" => "pending",
                            "On the Way" => "onway",
                            "Delivered" => "delivered"
                        ][$delivery[5]];
                        ?>

                        <span class="status <?php echo $statusClass; ?>">
                            <?php echo htmlspecialchars($delivery[5]); ?>
                        </span>
                    </td>

                    <td><?php echo htmlspecialchars($delivery[6]); ?></td>

                    <td>
                        <button class="assign-btn"
                            onclick="assignDelivery('<?php echo htmlspecialchars($delivery[0]); ?>')">
                            Assign
                        </button>
                    </td>
                </tr>

            <?php endforeach; ?>

            </tbody>
        </table>

        <p class="demo-note">
            Sample delivery records for frontend demonstration.
            Live delivery assignments and tracking will be connected by the backend developer.
        </p>

    </section>

</main>

<script>
function searchDeliveries() {
    const filter = document.getElementById("searchInput").value.toLowerCase();
    const rows = document.querySelectorAll("#deliveryTable tbody tr");

    rows.forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(filter)
            ? ""
            : "none";
    });
}

function assignDelivery(orderId) {
    alert("Delivery assignment for " + orderId +
          "\nThe assignment feature will be connected to the backend.");
}
</script>

</body>
</html>
