<?php 
include('stocks/header.php');
include('conn/reserveStatusQuery.php');

// Ensure session is started
if(!isset($_SESSION["admin_log"])){
    header("Location: admin_login.php");
    exit();
}

// Handling form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['accept'])) {
        // Accept reservation
        $reservation_id = $_POST['accept'];

        $sql = "SELECT * FROM reservation WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $reservation_id);
        $stmt->execute();
        $reservation = $stmt->get_result()->fetch_assoc();

        $reserved_for = $reservation['reserved_for'];
        $reserved_by = $reservation['reserved_by'];

        // Fetch the book ID based on the reserved book name
        $book_sql = "SELECT id FROM book WHERE book_name = ?";
        $book_stmt = $conn->prepare($book_sql);
        $book_stmt->bind_param("s", $reserved_for);
        $book_stmt->execute();
        $book_result = $book_stmt->get_result()->fetch_assoc();
        $book_id = $book_result['id'];

        // Insert into the issued_books table
        $issue_sql = "INSERT INTO issued_books (book_id, issued_to, issued_date, return_date, status) 
                      VALUES (?, ?, NOW(), DATE_ADD(NOW(), INTERVAL 14 DAY), 1)";
        $issue_stmt = $conn->prepare($issue_sql);
        $issue_stmt->bind_param("is", $book_id, $reserved_by);
        $issue_stmt->execute();

        // Update the reservation status to "accepted"
        $update_sql = "UPDATE reservation SET status = 1 WHERE id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("i", $reservation_id);
        $update_stmt->execute();

        echo "<div class='success-message'>Reservation accepted and book issued successfully!</div>";

    } elseif (isset($_POST['decline'])) {
        // Decline reservation
        $reservation_id = $_POST['decline'];

        // Update reservation status to "declined"
        $update_sql = "UPDATE reservation SET status = 2 WHERE id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("i", $reservation_id);
        $update_stmt->execute();

        echo "<div class='success-message'>Reservation declined successfully!</div>";
    }
}
?>

<div class="content">
    <h2 class="center">Reservation Request Details</h2>
    <?php
    // Display reservations with status '0' (Not Reviewed)
    $sql = "SELECT * FROM reservation WHERE status = 0"; // Reservations waiting for approval
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
    ?>
        <form id="addCarForm" method="post">
            <label>Requested by:</label>
            <input readonly name="reserved_by" value="<?php echo $row["reserved_by"]?>">
            
            <label>Requested for:</label>
            <input readonly name="reserved_for" value="<?php echo $row["reserved_for"]?>">
            
            <label>Available books:</label>
            <input readonly name="availability" value="<?php echo $row["quantity"]?>">
            
            <div style="margin-top: 10px;">
                <button type="submit" name="accept" value="<?php echo $row['id']; ?>">Accept</button>
                <button type="submit" name="decline" value="<?php echo $row['id']; ?>">Decline</button>
            </div>
        </form>
        <hr>
    <?php 
        }
    } else {
        echo "<p>No reservations pending approval.</p>";
    }
    ?>
</div>

<?php include('stocks/footer.php'); ?>
