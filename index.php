<?php include 'header.php'; // Header included ?>
<?php include 'db_connect.php'; // Database connection ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="styles.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transport Services</title>
    <style>
        /* Popup styles */
        #welcome-popup {
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: #ff8800;
            color: white;
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
            z-index: 10000;
            display: none;
            max-width: 300px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        #welcome-popup button {
            background-color: white;
            color: #ff8800;
            border: none;
            padding: 8px 15px;
            font-weight: 700;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 10px;
            transition: background-color 0.3s ease;
        }
        #welcome-popup button:hover {
            background-color: #ffd54f;
        }
        .btn {
            background-color: #4CAF50;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            transition: background-color 0.3s;
        }
        .btn:hover {
            background-color: #45a049;
        }
        .action-cell {
            text-align: center;
            white-space: nowrap;
        }
    </style>
</head>
<body>
    
<div class="container">
    <h2 class="table-heading">Available Transports</h2>

    <table class="transport-table">
        <thead>
            <tr>
                <th>From</th>
                <th>To</th>
                <th>Vehicle Type</th>
                <th>Contact</th>
                <th>Money</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $sql = "SELECT * FROM transports WHERE status = 'active' ORDER BY date ASC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['from_city']) . "</td>";
                echo "<td>" . htmlspecialchars($row['to_city']) . "</td>";
                echo "<td>" . htmlspecialchars($row['vehicle_type']) . "</td>";
                echo "<td>" . htmlspecialchars($row['contact']) . "</td>";
                echo "<td>₹" . number_format($row['money'], 2, '.', ',') . "</td>";
                echo "<td class='action-cell'>";
                if (isset($_SESSION['user_id'])) {
                    echo "<form action='book_transport.php' method='post' style='display: inline;'>
                            <input type='hidden' name='transport_id' value='" . $row['id'] . "'>
                            <input type='submit' class='btn' value='Book'>
                          </form>";
                } else {
                    echo "<a href='login.php' class='btn'>Login to Book</a>";
                }
                echo "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No transport available.</td></tr>";
        }
        ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>

<?php if (isset($_SESSION['name']) && isset($_SESSION['show_welcome_popup']) && $_SESSION['show_welcome_popup'] === true): ?>
    <div id="welcome-popup">
        <div>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</div>
        <button id="close-popup">Close</button>
    </div>
    <script>
        document.getElementById('welcome-popup').style.display = 'block';
        document.getElementById('close-popup').addEventListener('click', function() {
            document.getElementById('welcome-popup').style.display = 'none';
            // Send AJAX request to unset the session variable
            fetch('unset_welcome_popup.php');
        });
    </script>
<?php endif; ?>

</body>
</html>
