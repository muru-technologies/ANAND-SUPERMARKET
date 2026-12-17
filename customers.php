
<?php
$customers = [
    ["CUS001", "John Mwangi", "0712345678", "Voi Town", 5, 12500],
    ["CUS002", "Mary Akinyi", "0723456789", "Mbuyuni", 3, 8400],
    ["CUS003", "Peter Kimani", "0734567890", "Mwatate", 7, 18700],
    ["CUS004", "Grace Wanjiku", "0745678901", "Taveta", 2, 6500],
    ["CUS005", "David Otieno", "0756789012", "Wundanyi", 4, 9200],
    ["CUS006", "Faith Njeri", "0767890123", "Voi Town", 6, 15300],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ANAND | Customers Management</title>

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

.customers-card {
    background: white;
    padding: 25px;
    border-radius: 13px;
    overflow-x: auto;
}

.customers-top {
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
    min-width: 750px;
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

.customer-name {
    font-weight: bold;
    color: #102b50;
}

.view-btn {
    background: #102b50;
    color: white;
    padding: 8px 13px;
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
    <a href="customers.php" class="active">👥 Customers</a>
    <a href="#">🚚 Deliveries</a>
    <a href="#">💳 Payments</a>
    <a href="index.php">🏠 View Website</a>
</aside>

<main class="main">

    <div class="header">
        <h1>Customers Management</h1>
    </div>

    <section class="stats">
        <div class="stat">
            <p>Total Customers</p>
            <h2><?php echo count($customers); ?></h2>
        </div>

        <div class="stat">
            <p>Total Customer Orders</p>
            <h2>27</h2>
        </div>

        <div class="stat">
            <p>Total Customer Spending</p>
            <h2>KSh 70,600</h2>
        </div>
    </section>

    <section class="customers-card">

        <div class="customers-top">
            <h2>Registered Customers</h2>

            <input
                type="text"
                id="searchInput"
                class="search"
                placeholder="Search customers..."
                onkeyup="searchCustomers()"
            >
        </div>

        <table id="customersTable">
            <thead>
                <tr>
                    <th>Customer ID</th>
                    <th>Customer Name</th>
                    <th>Phone Number</th>
                    <th>Location</th>
                    <th>Total Orders</th>
                    <th>Total Spending</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
            <?php foreach ($customers as $customer): ?>
                <tr>
                    <td><?php echo htmlspecialchars($customer[0]); ?></td>
                    <td class="customer-name"><?php echo htmlspecialchars($customer[1]); ?></td>
                    <td><?php echo htmlspecialchars($customer[2]); ?></td>
                    <td><?php echo htmlspecialchars($customer[3]); ?></td>
                    <td><?php echo $customer[4]; ?></td>
                    <td>KSh <?php echo number_format($customer[5]); ?></td>
                    <td>
                        <button class="view-btn"
                            onclick="viewCustomer('<?php echo htmlspecialchars($customer[0]); ?>')">
                            View
                        </button>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <p class="demo-note">
            Sample customer records for frontend demonstration only.
            Live customer information will be connected by the backend developer.
        </p>

    </section>

</main>

<script>
function searchCustomers() {
    const filter = document.getElementById("searchInput").value.toLowerCase();
    const rows = document.querySelectorAll("#customersTable tbody tr");

    rows.forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(filter)
            ? ""
            : "none";
    });
}

function viewCustomer(customerId) {
    alert("Customer profile: " + customerId +
          "\nFull customer details will be connected by the backend developer.");
}
</script>

</body>
</html>
