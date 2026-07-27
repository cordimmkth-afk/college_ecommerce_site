<?php
session_start();
include 'connect.php';

// ===== TOTAL VISITS =====
$total_visits = mysqli_fetch_assoc(mysqli_query(
    $conn, "SELECT COUNT(*) AS total FROM visits"
))['total'];

// ===== UNIQUE VISITORS =====
$unique_visitors = mysqli_fetch_assoc(mysqli_query(
    $conn, "SELECT COUNT(*) AS unique_total FROM unique_visits"
))['unique_total'];

// ===== HOURLY DATA FOR GRAPH =====
$graph_data = mysqli_query($conn, "
    SELECT DATE_FORMAT(visit_time, '%Y-%m-%d %H') AS hour,
           COUNT(*) AS total_visits
    FROM visits
    GROUP BY hour
    ORDER BY hour ASC
");

$hours = [];
$counts = [];

while ($row = mysqli_fetch_assoc($graph_data)) {
    $hours[] = $row['hour'];
    $counts[] = $row['total_visits']; 
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Visitor Statistics</title>
    <link rel="stylesheet" href="admin_dashboard.css">

    <style>
        header {
            position: sticky;
            top: 0;
            z-index: 1000;
            background-color: rgba(247, 236, 234, 0.95);
            -webkit-backdrop-filter: blur(8px);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid hsl(25, 25%, 88%);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .header-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .header-content {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            height: 5rem;
        }

        nav {
            display: flex;
            gap: 2rem;
        }

        nav a {
            text-decoration: none;
            text-align: right;
            color: hsl(25, 10%, 20%);
            font-weight: 500;
            font-size: 0.875rem;
            padding: 0.5rem 0.75rem;
            border-radius: 0.375rem;
            transition: background-color 0.2s;
        }

        nav a:hover {
            background-color: rgba(0, 0, 0, 0.03);
        }

        .box {
            width: 300px;
            padding: 20px;
            background: #ffb6c1;
            border-radius: 10px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

<header>
    <div class="header-container">
        <div class="header-content">
            <nav>
                <a href="admin_dashboard.php">Dashboard</a>
                <a href="add_product.php">Add products</a>
                <a href="manage_products.php">Manage products</a>
                <a href="logout.php" class="logout-btn">Logout</a>
            </nav>
        </div>
    </div>
</header>

<h2>Visitor Analytics</h2>

<div class="box">
    <h3>Total Visits: <?php echo $total_visits; ?></h3>
    <h3>Unique Visitors: <?php echo $unique_visitors; ?></h3>
</div>

<h3>Hourly Total Visitor Growth</h3>

<div style="display: flex; align-items: flex-end; gap: 10px;">

    <!-- Y-Axis Labels -->
    <div style="display: flex; flex-direction: column-reverse; height: 200px; justify-content: space-between; margin-right: 10px;">
        <?php
        // handle empty dataset
        $max_value = (!empty($counts)) ? max($counts) : 0;

        for ($i = 0; $i <= $max_value; $i++) {
            echo "<div style='font-size: 12px;'>$i</div>";
        }
        ?>
    </div>

    <!-- Bars -->
    <div style="height:200px; display:flex; align-items:flex-end; gap:10px;">
        <?php 
        $bar_width = 60;
        foreach ($counts as $count) {
            $height = ($max_value > 0) ? ($count / $max_value) * 180 : 0;

            echo "
                <div style='
                    height: {$height}px; 
                    width: {$bar_width}px; 
                    background: #ffb6c1; 
                    border-radius: 5px;
                '></div>";
        }
        ?>
    </div>
</div>

<!-- X-Axis Labels -->
<div style="display:flex; gap:16.5px; margin-left:40px; overflow-x:auto;">
    <?php 
    $bar_width = 50; // width of bars and labels
    foreach ($hours as $hour) { 
        // split date and hour
        $parts = explode(' ', $hour); // $parts[0] = date, $parts[1] = hour
    ?>
        <div style="
            width:<?php echo $bar_width; ?>px; 
            text-align:center; 
            font-size:12px;
            white-space:nowrap;
        ">
            <?php echo $parts[0]; ?><br>
            <?php echo $parts[1]; ?>:00
        </div>
    <?php
        }
    ?>
</div>

</body>
</html>
