<?php include 'header.php'; ?>
<?php include 'config.php'; // DB connection ?>

<?php
$sql = "SELECT * FROM transports WHERE 1=1";

if (!empty($_GET['from_city'])) {
    $from_city = $_GET['from_city'];
    $sql .= " AND from_city = '$from_city'";
}

if (!empty($_GET['to_city'])) {
    $to_city = $_GET['to_city'];
    $sql .= " AND to_city = '$to_city'";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Transport</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="search_transport.css">
</head>
<body>

<div class="container">
   <!-- Search Transport Section Title -->
<h2 class="section-heading">Search Transport</h2>


    <form method="GET" action="" class="search-form" aria-label="Search transport form">
        <label for="from_city">From City:</label>
        <select name="from_city" id="from_city" aria-required="false">
            <option value="">-- Select City --</option>
            <option value="Mandsaur">Mandsaur</option>
            <option value="Indore">Indore</option>
            <option value="Bhopal">Bhopal</option>
            <option value="Jabalpur">Jabalpur</option>
            <option value="Gwalior">Gwalior</option>
            <option value="Ujjain">Ujjain</option>
            <option value="Sagar">Sagar</option>
            <option value="Satna">Satna</option>
            <option value="Ratlam">Ratlam</option>
            <option value="Chhindwara">Chhindwara</option>
            <option value="Mumbai">Mumbai</option>
            <option value="Delhi">Delhi</option>
            <option value="Bengaluru">Bengaluru</option>
            <option value="Kolkata">Kolkata</option>
            <option value="Chennai">Chennai</option>
            <option value="Hyderabad">Hyderabad</option>
            <option value="Pune">Pune</option>
            <option value="Jaipur">Jaipur</option>
            <option value="Ahmedabad">Ahmedabad</option>
            <option value="Varanasi">Varanasi</option>
        </select>

        <label for="to_city">To City:</label>
        <select name="to_city" id="to_city" aria-required="false">
            <option value="">-- Select City --</option>
            <option value="Mandsaur">Mandsaur</option>
            <option value="Indore">Indore</option>
            <option value="Bhopal">Bhopal</option>
            <option value="Jabalpur">Jabalpur</option>
            <option value="Gwalior">Gwalior</option>
            <option value="Ujjain">Ujjain</option>
            <option value="Sagar">Sagar</option>
            <option value="Satna">Satna</option>
            <option value="Ratlam">Ratlam</option>
            <option value="Chhindwara">Chhindwara</option>
            <option value="Mumbai">Mumbai</option>
            <option value="Delhi">Delhi</option>
            <option value="Bengaluru">Bengaluru</option>
            <option value="Kolkata">Kolkata</option>
            <option value="Chennai">Chennai</option>
            <option value="Hyderabad">Hyderabad</option>
            <option value="Pune">Pune</option>
            <option value="Jaipur">Jaipur</option>
            <option value="Ahmedabad">Ahmedabad</option>
            <option value="Varanasi">Varanasi</option>
        </select>

        <button type="submit" class="btn" aria-label="Search transports">Search</button>
    </form>

    <!-- Available Transport Section Title -->
<h3 class="section-heading">Available Transport</h3>

    <table class="transport-table" role="table" aria-label="Available transports">
        <thead>
            <tr>
                <th scope="col">From</th>
                <th scope="col">To</th>
                <th scope="col">Vehicle Type</th>
                <th scope="col">Contact</th>
                <th scope="col">Money</th>
                <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['from_city']) . "</td>";
                echo "<td>" . htmlspecialchars($row['to_city']) . "</td>";
                echo "<td>" . htmlspecialchars($row['vehicle_type']) . "</td>";
                echo "<td>" . htmlspecialchars($row['contact']) . "</td>";
                echo "<td class='money-cell'>₹" . number_format($row['money'], 2, '.', ',') . "</td>";
                echo "<td class='action-cell'>";
                if (isset($_SESSION['user_id'])) {
                    echo "<form action='book_transport.php' method='post' style='display: inline;'>
                            <input type='hidden' name='transport_id' value='" . htmlspecialchars($row['id']) . "'>
                            <input type='submit' value='Book' class='btn book-btn'>
                          </form>";
                } else {
                    echo "<a href='login.php' class='btn book-btn'>Login to Book</a>";
                }
                echo "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='6' class='no-data'>No transport found.</td></tr>";
        }
        ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>
</body>
</html>
