
<?php
// ANAND SUPERMARKET - Frontend Admin Dashboard
?>
<!DOCTYPE html>
<html lang="en">
<head>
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

        .stat-card p {
            color: #788397;
            margin-bottom: 12px;
        }

        .stat-card h2 {
            font-size: 27px;
            color: #102b50;
        }

        .stat-card .icon {
            font-size: 25px;
            margin-bottom: 12px;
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

</body>
</html>
