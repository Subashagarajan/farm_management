<?php
require_once '../includes/header.php';
if ($_SESSION["role"] !== 'farmer') { header("location: ../admin/index.php"); exit; }
require_once '../config/db.php';
?>
<h2>Your Dashboard</h2>

<div class="card">
    <h3>Request Feed Collection</h3>
    <?php if(!empty($_GET['msg'])) echo '<p class="success-msg">'.htmlspecialchars($_GET['msg']).'</p>'; ?>
    <?php if(!empty($_GET['error'])) echo '<p class="error-msg">'.htmlspecialchars($_GET['error']).'</p>'; ?>
    
    <form action="../process/process_feed_request.php" method="post">
        <label for="feed_id">Feed Type:</label>
        <select name="feed_id" id="feed_id" required>
            <option value="">--Select Feed--</option>
            <?php
            $sql_feeds = "SELECT feed_id, feed_type, current_stock_kg FROM feeds WHERE current_stock_kg > 0 ORDER BY feed_type";
            $result_feeds = mysqli_query($link, $sql_feeds);
            while($feed = mysqli_fetch_assoc($result_feeds)){
                echo "<option value='{$feed['feed_id']}'>{$feed['feed_type']} ({$feed['current_stock_kg']} kg available)</option>";
            }
            ?>
        </select>
        
        <label for="quantity_requested_kg">Quantity to Collect (kg):</label>
        <input type="number" step="0.01" name="quantity_requested_kg" required>
        
        <button type="submit">Generate OTP and Request Feed</button>
    </form>
</div>

<div class="card">
    <h3>Your Milk Collection History</h3>
    <table>
        <thead><tr><th>Date</th><th>Total Yield (L)</th></tr></thead>
        <tbody>
            <?php
            $farmer_id = $_SESSION['user_id'];
            $sql = "SELECT collection_date, total_yield FROM milk_collection WHERE farmer_id = ? ORDER BY collection_date DESC";
            if($stmt = mysqli_prepare($link, $sql)){
                mysqli_stmt_bind_param($stmt, "i", $farmer_id);
                mysqli_stmt_execute($stmt);
                $result = mysqli_stmt_get_result($stmt);
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr><td>" . $row['collection_date'] . "</td><td>" . $row['total_yield'] . "</td></tr>";
                    }
                } else { echo "<tr><td colspan='2'>No milk records found.</td></tr>"; }
                 mysqli_stmt_close($stmt);
            }
            ?>
        </tbody>
    </table>
</div>
<?php require_once '../includes/footer.php'; ?>