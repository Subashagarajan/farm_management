<?php
require_once '../includes/header.php';
if ($_SESSION["role"] !== 'admin') { header("location: ../farmer/index.php"); exit; }
require_once '../config/db.php';
?>
<h2>Admin Dashboard</h2>

<div class="card">
    <h3>Pending Feed Collection Requests</h3>
    <?php if(!empty($_GET['msg'])) echo '<p class="success-msg">'.htmlspecialchars($_GET['msg']).'</p>'; ?>
    <?php if(!empty($_GET['error'])) echo '<p class="error-msg">'.htmlspecialchars($_GET['error']).'</p>'; ?>

    <table>
        <thead><tr><th>Farmer Name</th><th>Feed Type</th><th>Quantity (kg)</th><th>Request Time</th><th>Enter OTP & Verify</th></tr></thead>
        <tbody>
            <?php
            $sql = "SELECT fr.request_id, u.full_name, f.feed_type, fr.quantity_requested_kg, fr.request_date
                    FROM feed_requests fr
                    JOIN users u ON fr.farmer_id = u.user_id
                    JOIN feeds f ON fr.feed_id = f.feed_id
                    WHERE fr.request_status = 'pending' AND fr.otp_expiry > NOW()
                    ORDER BY fr.request_date ASC";
            
            $result = mysqli_query($link, $sql);
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['full_name']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['feed_type']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['quantity_requested_kg']) . "</td>";
                    echo "<td>" . $row['request_date'] . "</td>";
                    echo "<td>
                            <form action='../process/process_verify_otp.php' method='post' class='otp-form'>
                                <input type='hidden' name='request_id' value='{$row['request_id']}'>
                                <input type='text' name='otp' placeholder='Enter OTP' required autocomplete='off'>
                                <button type='submit'>Verify</button>
                            </form>
                          </td>";
                    echo "</tr>";
                }
            } else { echo "<tr><td colspan='5'>No pending requests found.</td></tr>"; }
            ?>
        </tbody>
    </table>
</div>
<?php require_once '../includes/footer.php'; ?>