
<?php
// ANAND SUPERMARKET - Frontend Admin Dashboard
?>
<!DOCTYPE html>
<html lang="en">
  <head> 
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<style>
/* ANAND Dashboard Upgrade */
.dashboard-upgrades {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 22px;
    margin: 28px 0;
}

.upgrade-panel {
    background: #fff;
    padding: 24px;
    border-radius: 16px;
    box-shadow: 0 5px 20px rgba(16,43,80,.07);
    border: 1px solid #e8edf5;
}

.upgrade-panel h3 {
    color: #102b50;
    margin: 0 0 20px;
    font-size: 19px;
}

.quick-actions {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 13px;
}

.quick-action {
    text-decoration: none;
    padding: 17px;
    border-radius: 12px;
    background: #f1f6ff;
    color: #102b50;
    font-weight: 700;
    transition: .3s;
}

.quick-action:hover {
    background: #dceaff;
    transform: translateY(-3px);
}

.quick-action span {
    display: block;
    font-size: 25px;
    margin-bottom: 8px;
}

.notification-item {
    display: flex;
    gap: 12px;
    align-items: flex-start;
    padding: 13px 0;
    border-bottom: 1px solid #edf0f5;
}

.notification-item:last-child {
    border-bottom: none;
}

.notification-icon {
    background: #eaf1ff;
    padding: 10px;
    border-radius: 10px;
    font-size: 20px;
}

.notification-item p {
    margin: 0;
    color: #26364d;
    font-size: 14px;
}

.notification-item small {
    color: #8994a5;
}

.stock-alert {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    padding: 13px;
    margin-bottom: 10px;
    border-radius: 10px;
    background: #fff5e9;
    color: #704512;
}

.stock-alert strong {
    color: #d97706;
}

.stock-alert.critical {
    background: #fff0f0;
    color: #8d2626;
}

.stock-alert.critical strong {
    color: #dc2626;
}

.dismiss-btn {
    border: none;
    background: #edf2fa;
    color: #102b50;
    padding: 7px 12px;
    border-radius: 7px;
    cursor: pointer;
}

@media(max-width: 750px) {
    .dashboard-upgrades {
        grid-template-columns: 1fr;
    }
}
</style>
</head>

 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ANAND | Admin Dashboard</title>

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
            background: #102b50;
            color: white;
            position: fixed;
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
            color: white;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .topbar h1 {
            font-size: 27px;
        }

        .admin {
            background: white;
            padding: 12px 18px;
            border-radius: 10px;
            box-shadow: 0 3px 12px #0000000d;
        }

        .welcome {
            background: linear-gradient(120deg, #102b50, #2766a5);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 28px;
        }

        .welcome h2 {
            margin-bottom: 10px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 23px;
            border-radius: 13px;
            box-shadow: 0 4px 15px #00000008;
        }

      
.stat-card {
    background: linear-gradient(135deg, #ffffff, #f0f5ff);
    padding: 25px;
    border-radius: 16px;
    border: 1px solid #e4ebf5;
    box-shadow: 0 8px 25px rgba(16, 43, 80, 0.08);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    position: relative;
    overflow: hidden;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 14px 30px rgba(16, 43, 80, 0.14);
}

.stat-card p {
    color: #788397;
    margin-bottom: 12px;
    font-size: 14px;
    font-weight: 600;
}

.stat-card h2 {
    font-size: 29px;
    color: #102b50;
    margin: 0;
    font-weight: 800;
}

.stat-card .icon {
    font-size: 27px;
    margin-bottom: 14px;
    background: #e8f0ff;
    width: 52px;
    height: 52px;
    border-radius: 13px;
    display: flex;
    align-items: center;
    justify-content: center;
}


        .content-card {
            background: white;
            padding: 25px;
            border-radius: 13px;
            margin-bottom: 25px;
        }

        .content-card h2 {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #edf0f5;
        }

        th {
            color: #68758a;
            background: #f8f9fc;
        }

        .status {
            background: #fff0d6;
            color: #a66b00;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        .demo-note {
            color: #7b8493;
            font-size: 13px;
            margin-top: 15px;
        }

.sales-chart {
    background: white;
    padding: 25px;
    border-radius: 13px;
    margin-bottom: 25px;
    box-shadow: 0 4px 15px #00000008;
}

.chart-bars {
    display: flex;
    align-items: end;
    justify-content: space-around;
    height: 220px;
    border-bottom: 1px solid #ddd;
    margin-top: 25px;
    gap: 15px;
}

.bar-item {
    flex: 1;
    text-align: center;
}

.bar {
    background: linear-gradient(180deg, #ff4545, #102b50);
    border-radius: 7px 7px 0 0;
    min-height: 10px;
    max-width: 55px;
    margin: auto;
}

.bar-item p {
    margin-top: 10px;
    color: #68758a;
    font-size: 13px;
}

        @media(max-width: 900px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 650px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main {
                margin-left: 0;
                padding: 18px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .topbar {
                gap: 15px;
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">ANAND<span>.</span></div>

    <a href="#" class="active">📊 Dashboard</a>
    <a href="#">🛒 Products</a>
    <a href="#">📦 Orders</a>
    <a href="#">👥 Customers</a>
    <a href="#">🚚 Deliveries</a>
    <a href="#">💳 Payments</a>
    <a href="#">⚙️ Settings</a>
    <a href="index.php">🏠 View Website</a>
</aside>

<main class="main">

    <div class="topbar">
        <h1>Admin Dashboard</h1>
        <div class="admin">👤 Administrator</div>
    </div>

    <section class="welcome">
        <h2>Welcome to ANAND SUPERMARKET!</h2>
        <p>Manage your supermarket operations from one place.</p>
    </section>

    <section class="stats">
        <div class="stat-card">
            <div class="icon">🛍️</div>
            <p>Total Products</p>
            <h2>245</h2>
        </div>

        <div class="stat-card">
            <div class="icon">📦</div>
            <p>Total Orders</p>
            <h2>128</h2>
        </div>

        <div class="stat-card">
            <div class="icon">👥</div>
            <p>Customers</p>
            <h2>86</h2>
        </div>

        <div class="stat-card">
            <div class="icon">💰</div>
            <p>Sales Overview</p>
            <h2>KSh 45,800</h2>
        </div>
    </section>

<section class="sales-chart">
    <h2>Weekly Sales Performance</h2>
    <p style="color:#788397;">Sample sales figures (KSh)</p>

    <div class="chart-bars">

        <div class="bar-item">
            <div class="bar" style="height:80px;"></div>
            <p>Mon</p>
        </div>

        <div class="bar-item">
            <div class="bar" style="height:120px;"></div>
            <p>Tue</p>
        </div>

        <div class="bar-item">
            <div class="bar" style="height:95px;"></div>
            <p>Wed</p>
        </div>

        <div class="bar-item">
            <div class="bar" style="height:160px;"></div>
            <p>Thu</p>
        </div>

        <div class="bar-item">
            <div class="bar" style="height:135px;"></div>
            <p>Fri</p>
        </div>

        <div class="bar-item">
            <div class="bar" style="height:190px;"></div>
            <p>Sat</p>
        </div>

        <div class="bar-item">
            <div class="bar" style="height:150px;"></div>
            <p>Sun</p>
        </div>

    </div>
</section>

<section class="content-card">
    <h2>Top-Selling Products</h2>

    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Category</th>
                <th>Units Sold</th>
                <th>Performance</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>Unga Ugali 2KG</td>
                <td>Flour</td>
                <td>85</td>
                <td>⭐⭐⭐⭐⭐</td>
            </tr>

            <tr>
                <td>Pishori Rice 2KG</td>
                <td>Rice</td>
                <td>64</td>
                <td>⭐⭐⭐⭐</td>
            </tr>

            <tr>
                <td>Cooking Oil 1L</td>
                <td>Cooking Essentials</td>
                <td>52</td>
                <td>⭐⭐⭐⭐</td>
            </tr>

            <tr>
                <td>Wheat Flour 2KG</td>
                <td>Flour</td>
                <td>43</td>
                <td>⭐⭐⭐</td>
            </tr>
        </tbody>
    </table>

    <p class="demo-note">Sample product performance data for frontend demonstration.</p>
</section>


    <section class="content-card">
        <h2>Recent Orders</h2>

        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Amount</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>#AN001</td>
                    <td>John Mwangi</td>
                    <td>KSh 2,500</td>
                    <td><span class="status">Pending</span></td>
                </tr>

                <tr>
                    <td>#AN002</td>
                    <td>Mary Akinyi</td>
                    <td>KSh 1,800</td>
                    <td><span class="status">Processing</span></td>
                </tr>

                <tr>
                    <td>#AN003</td>
                    <td>Peter Kimani</td>
                    <td>KSh 3,200</td>
                    <td><span class="status">Pending</span></td>
                </tr>
            </tbody>
        </table>

        <p class="demo-note">Sample figures and orders for frontend demonstration only.</p>
    </section>

</main>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:22px;margin:30px 0;">

    <div style="background:white;padding:25px;border-radius:15px;box-shadow:0 4px 15px #00000010;">
        <h3 style="color:#102b50;margin-bottom:20px;">Monthly Sales Performance</h3>
        <canvas id="salesChart"></canvas>
    </div>

    <div style="background:white;padding:25px;border-radius:15px;box-shadow:0 4px 15px #00000010;">
        <h3 style="color:#102b50;margin-bottom:20px;">Order Status</h3>
        <canvas id="ordersChart"></canvas>
    </div>

</div>

<script>
new Chart(document.getElementById('salesChart'), {
    type: 'bar',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        datasets: [{
            label: 'Sales (KSh)',
            data: [45000, 62000, 55000, 80000, 95000, 110000],
            backgroundColor: '#2875d7',
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: true } },
        scales: { y: { beginAtZero: true } }
    }
});

new Chart(document.getElementById('ordersChart'), {
    type: 'doughnut',
    data: {
        labels: ['Completed', 'Pending', 'Cancelled'],
        datasets: [{
            data: [65, 25, 10],
            backgroundColor: ['#16a36a', '#f2ae35', '#e64c4c']
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } }
    }
});
</script>

<div style="background:white;padding:25px;border-radius:15px;margin:25px 0;box-shadow:0 4px 15px #00000010;">
    <h3 style="color:#102b50;margin-bottom:20px;">Revenue Growth Trend</h3>
    <canvas id="revenueChart"></canvas>
</div>

<script>
new Chart(document.getElementById('revenueChart'), {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
                 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        datasets: [{
            label: 'Revenue (KSh)',
            data: [30000, 42000, 38000, 55000, 67000, 72000,
                   85000, 79000, 95000, 105000, 115000, 130000],
            borderColor: '#2875d7',
            backgroundColor: 'rgba(40,117,215,0.15)',
            fill: true,
            tension: 0.4,
            pointRadius: 5
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: true } },
        scales: { y: { beginAtZero: true } }
    }
});
</script>

<div style="background:white;padding:25px;border-radius:15px;margin:25px 0;box-shadow:0 4px 15px #00000010;">
    <h3 style="color:#102b50;margin-bottom:20px;">Revenue Growth Trend</h3>
    <canvas id="revenueChart"></canvas>
</div>

<script>
new Chart(document.getElementById('revenueChart'), {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
                 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        datasets: [{
            label: 'Revenue (KSh)',
            data: [30000, 42000, 38000, 55000, 67000, 72000,
                   85000, 79000, 95000, 105000, 115000, 130000],
            borderColor: '#2875d7',
            backgroundColor: 'rgba(40,117,215,0.15)',
            fill: true,
            tension: 0.4,
            pointRadius: 5
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: true } },
        scales: { y: { beginAtZero: true } }
    }
});
</script>

<div style="background:white;padding:25px;border-radius:15px;margin:25px 0;box-shadow:0 4px 15px #00000010;">
    <h3 style="color:#102b50;margin-bottom:20px;">Revenue Growth Trend</h3>
    <canvas id="revenueChart"></canvas>
</div>

<script>
new Chart(document.getElementById('revenueChart'), {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
                 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        datasets: [{
            label: 'Revenue (KSh)',
            data: [30000, 42000, 38000, 55000, 67000, 72000,
                   85000, 79000, 95000, 105000, 115000, 130000],
            borderColor: '#2875d7',
            backgroundColor: 'rgba(40,117,215,0.15)',
            fill: true,
            tension: 0.4,
            pointRadius: 5
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: true } },
        scales: { y: { beginAtZero: true } }
    }
});
</script>

<div style="background:white;padding:25px;border-radius:15px;margin:25px 0;box-shadow:0 4px 15px #00000010;">
    <h3 style="color:#102b50;margin-bottom:20px;">Revenue Growth Trend</h3>
    <canvas id="revenueChart"></canvas>
</div>

<script>
new Chart(document.getElementById('revenueChart'), {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
                 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        datasets: [{
            label: 'Revenue (KSh)',
            data: [30000, 42000, 38000, 55000, 67000, 72000,
                   85000, 79000, 95000, 105000, 115000, 130000],
            borderColor: '#2875d7',
            backgroundColor: 'rgba(40,117,215,0.15)',
            fill: true,
            tension: 0.4,
            pointRadius: 5
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: true } },
        scales: { y: { beginAtZero: true } }
    }
});
</script>

<div style="background:white;padding:25px;border-radius:15px;margin:25px 0;box-shadow:0 4px 15px #00000010;">
    <h3 style="color:#102b50;margin-bottom:20px;">Revenue Growth Trend</h3>
    <canvas id="revenueChart"></canvas>
</div>

<script>
new Chart(document.getElementById('revenueChart'), {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
                 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        datasets: [{
            label: 'Revenue (KSh)',
            data: [30000, 42000, 38000, 55000, 67000, 72000,
                   85000, 79000, 95000, 105000, 115000, 130000],
            borderColor: '#2875d7',
            backgroundColor: 'rgba(40,117,215,0.15)',
            fill: true,
            tension: 0.4,
            pointRadius: 5
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: true } },
        scales: { y: { beginAtZero: true } }
    }
});
</script>

<div style="background:white;padding:25px;border-radius:15px;margin:25px 0;box-shadow:0 4px 15px #00000010;">
    <h3 style="color:#102b50;margin-bottom:20px;">Revenue Growth Trend</h3>
    <canvas id="revenueChart"></canvas>
</div>

<script>
new Chart(document.getElementById('revenueChart'), {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
                 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        datasets: [{
            label: 'Revenue (KSh)',
            data: [30000, 42000, 38000, 55000, 67000, 72000,
                   85000, 79000, 95000, 105000, 115000, 130000],
            borderColor: '#2875d7',
            backgroundColor: 'rgba(40,117,215,0.15)',
            fill: true,
            tension: 0.4,
            pointRadius: 5
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: true } },
        scales: { y: { beginAtZero: true } }
    }
});
</script>

<div class="dashboard-upgrades">

    <!-- QUICK ACTIONS -->
    <div class="upgrade-panel">
        <h3>⚡ Quick Actions</h3>

        <div class="quick-actions">
            <a href="inventory.php" class="quick-action">
                <span>📦</span>
                Manage Inventory
            </a>

            <a href="orders.php" class="quick-action">
                <span>🛒</span>
                View Orders
            </a>

            <a href="customers.php" class="quick-action">
                <span>👥</span>
                Customers
            </a>

            <a href="deliveries.php" class="quick-action">
                <span>🚚</span>
                Deliveries
            </a>

            <a href="payments.php" class="quick-action">
                <span>💳</span>
                Payments
            </a>

            <a href="index.php" class="quick-action">
                <span>🌐</span>
                View Website
            </a>
        </div>
    </div>

    <!-- NOTIFICATIONS -->
    <div class="upgrade-panel">
        <h3>🔔 Recent Notifications</h3>

        <div id="notificationList">

            <div class="notification-item">
                <span class="notification-icon">🛍️</span>
                <div>
                    <p><strong>New order received</strong></p>
                    <small>Demo notification · Today</small>
                </div>
            </div>

            <div class="notification-item">
                <span class="notification-icon">💰</span>
                <div>
                    <p><strong>Payment recorded</strong></p>
                    <small>Demo transaction · Today</small>
                </div>
            </div>

            <div class="notification-item">
                <span class="notification-icon">🚚</span>
                <div>
                    <p><strong>Delivery update</strong></p>
                    <small>Demo delivery · Today</small>
                </div>
            </div>

        </div>

        <button class="dismiss-btn" onclick="clearNotifications()">
            Clear notifications
        </button>
    </div>

    <!-- LOW STOCK ALERTS -->
    <div class="upgrade-panel">
        <h3>⚠️ Low Stock Alerts</h3>

        <div id="stockAlerts">
            <div class="stock-alert critical">
                <span>Cooking Oil 1L</span>
                <strong>3 left</strong>
            </div>

            <div class="stock-alert">
                <span>Maize Flour 2kg</span>
                <strong>8 left</strong>
            </div>

            <div class="stock-alert">
                <span>Rice 5kg</span>
                <strong>6 left</strong>
            </div>

            <div class="stock-alert critical">
                <span>Sugar 2kg</span>
                <strong>2 left</strong>
            </div>
        </div>

        <a href="inventory.php" class="quick-action"
           style="display:inline-block;margin-top:10px;">
            View All Inventory →
        </a>
    </div>

    <!-- SYSTEM SUMMARY -->
    <div class="upgrade-panel">
        <h3>📊 System Overview</h3>

        <div style="padding:12px 0;border-bottom:1px solid #edf0f5;">
            <strong>Website Status</strong>
            <span style="float:right;color:#16a36a;">● Online</span>
        </div>

        <div style="padding:12px 0;border-bottom:1px solid #edf0f5;">
            <strong>Inventory Management</strong>
            <span style="float:right;color:#16a36a;">● Active</span>
        </div>

        <div style="padding:12px 0;">
            <strong>Payment Integration</strong>
            <span style="float:right;color:#d97706;">● Pending</span>
        </div>
    </div>

</div>

<script>
function clearNotifications() {
    document.getElementById("notificationList").innerHTML =
        "<p style='color:#788397;'>No notifications to display.</p>";
}
</script>
</body>

<!-- QUICK ACTIONS -->
<div style="background:white;padding:25px;border-radius:16px;margin:25px 0;box-shadow:0 5px 20px rgba(16,43,80,.07);">

    <h3 style="color:#102b50;margin-bottom:20px;">⚡ Quick Actions</h3>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:15px;">

        <a href="inventory.php" style="text-decoration:none;background:#edf4ff;padding:20px;border-radius:12px;color:#102b50;font-weight:bold;">
            📦<br>Manage Inventory
        </a>

        <a href="orders.php" style="text-decoration:none;background:#edf4ff;padding:20px;border-radius:12px;color:#102b50;font-weight:bold;">
            🛒<br>View Orders
        </a>

        <a href="customers.php" style="text-decoration:none;background:#edf4ff;padding:20px;border-radius:12px;color:#102b50;font-weight:bold;">
            👥<br>Customers
        </a>

        <a href="deliveries.php" style="text-decoration:none;background:#edf4ff;padding:20px;border-radius:12px;color:#102b50;font-weight:bold;">
            🚚<br>Deliveries
        </a>

        <a href="payments.php" style="text-decoration:none;background:#edf4ff;padding:20px;border-radius:12px;color:#102b50;font-weight:bold;">
            💳<br>Payments
        </a>

    </div>
</div>

<!-- RECENT NOTIFICATIONS -->
<div style="background:white;padding:25px;border-radius:16px;margin:25px 0;box-shadow:0 5px 20px rgba(16,43,80,.07);">

    <h3 style="color:#102b50;margin-bottom:20px;">🔔 Recent Notifications</h3>

    <div style="display:flex;gap:15px;padding:15px 0;border-bottom:1px solid #edf0f5;">
        <span style="font-size:25px;">🛍️</span>
        <div>
            <strong>New Order Received</strong>
            <p style="color:#788397;margin:5px 0;">A new customer order has been recorded.</p>
            <small style="color:#999;">Today · Demo notification</small>
        </div>
    </div>

    <div style="display:flex;gap:15px;padding:15px 0;border-bottom:1px solid #edf0f5;">
        <span style="font-size:25px;">💰</span>
        <div>
            <strong>Payment Update</strong>
            <p style="color:#788397;margin:5px 0;">A payment transaction is awaiting confirmation.</p>
            <small style="color:#999;">Today · Demo notification</small>
        </div>
    </div>

    <div style="display:flex;gap:15px;padding:15px 0;">
        <span style="font-size:25px;">🚚</span>
        <div>
            <strong>Delivery Update</strong>
            <p style="color:#788397;margin:5px 0;">A delivery is ready for dispatch.</p>
            <small style="color:#999;">Today · Demo notification</small>
        </div>
    </div>

</div>

<!-- LOW STOCK ALERTS -->
<div style="background:white;padding:25px;border-radius:16px;margin:25px 0;box-shadow:0 5px 20px rgba(16,43,80,.07);">

    <h3 style="color:#102b50;margin-bottom:20px;">⚠️ Low Stock Alerts</h3>

    <div style="display:flex;justify-content:space-between;padding:15px;background:#fff0f0;border-radius:10px;margin-bottom:12px;">
        <span>Cooking Oil 1L</span>
        <strong style="color:#dc2626;">3 units left</strong>
    </div>

    <div style="display:flex;justify-content:space-between;padding:15px;background:#fff8e8;border-radius:10px;margin-bottom:12px;">
        <span>Maize Flour 2kg</span>
        <strong style="color:#d97706;">8 units left</strong>
    </div>

    <div style="display:flex;justify-content:space-between;padding:15px;background:#fff0f0;border-radius:10px;margin-bottom:12px;">
        <span>Sugar 2kg</span>
        <strong style="color:#dc2626;">2 units left</strong>
    </div>

    <div style="display:flex;justify-content:space-between;padding:15px;background:#fff8e8;border-radius:10px;">
        <span>Rice 5kg</span>
        <strong style="color:#d97706;">6 units left</strong>
    </div>

    <a href="inventory.php" style="display:inline-block;margin-top:20px;background:#102b50;color:white;padding:12px 20px;border-radius:8px;text-decoration:none;">
        Manage Inventory →
    </a>

</div>

<!-- SYSTEM OVERVIEW -->
<div style="background:white;padding:25px;border-radius:16px;margin:25px 0;box-shadow:0 5px 20px rgba(16,43,80,.07);">

    <h3 style="color:#102b50;margin-bottom:20px;">📊 System Overview</h3>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:15px;">

        <div style="padding:20px;background:#edf8f1;border-radius:12px;">
            <h4 style="color:#166534;">Website Status</h4>
            <p style="color:#16a34a;font-weight:bold;">● Online</p>
        </div>

        <div style="padding:20px;background:#edf4ff;border-radius:12px;">
            <h4 style="color:#102b50;">Inventory System</h4>
            <p style="color:#2875d7;font-weight:bold;">● Active</p>
        </div>

        <div style="padding:20px;background:#fff8e8;border-radius:12px;">
            <h4 style="color:#854d0e;">Payment Integration</h4>
            <p style="color:#d97706;font-weight:bold;">● Pending</p>
        </div>

        <div style="padding:20px;background:#f3efff;border-radius:12px;">
            <h4 style="color:#5b21b6;">Admin Dashboard</h4>
            <p style="color:#7c3aed;font-weight:bold;">● Available</p>
        </div>

    </div>
</div>


</body>
</html>
