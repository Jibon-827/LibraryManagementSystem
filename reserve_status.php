<?php 
session_start();
include('stocks/header.php');
include('conn/conn.php');
if(!isset($_SESSION["logged"])){
    header("Location: login.php");
}
?>
<div class="content">
    <h2 class="center">Reservation Details</h2>

    <form id="addCarForm" >
    <table>
      <tr>
        <th>Requested for</th>
        <th>Book left</th>
        <th>Status</th>
      </tr>
      <?php
      $reserved_by = $_SESSION['logged'];
      $sql = "SELECT * FROM reservation WHERE reserved_by = '$reserved_by'";
      $result = $conn->query($sql);
      
      while($row = $result->fetch_assoc()) {
      ?>
      <tr>
        <td><?php echo $row["reserved_for"]?></td>
        <td><?php echo $row["quantity"]?></td>
        <td>
            <?php 
            if ($row["status"] == 2) {
                echo "Accepted";
            } elseif ($row["status"] == 3) {
                echo "Declined";
            } else {
                echo "Not reviewed";
            } 
            ?>
        </td>
      </tr>
      <?php } ?>
    </table>
    </form>
</div>

<?php include('stocks/footer.php')?>
