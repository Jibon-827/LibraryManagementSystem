<?php 
session_start();
include('stocks/header.php');
include('conn/conn.php');

if(!isset($_SESSION["admin_log"])){
    header("Location: admin_login.php");
    exit();
}
?>

<div class="content" style="padding: 20px; max-width: 1000px; margin: 0 auto;">
    <h2 class="center" style="text-align: center; font-size: 28px; color: #333; margin-bottom: 20px;">Issued Books</h2>
    
    <table style="width: 100%; border-collapse: collapse; font-family: Arial, sans-serif;">
      <thead>
        <tr style="background-color: #002E5D; color: #fff;">
          <th style="padding: 12px; text-align: left; border-bottom: 2px solid #ddd;">Book Name</th>
          <th style="padding: 12px; text-align: left; border-bottom: 2px solid #ddd;">Issued To</th>
          <th style="padding: 12px; text-align: left; border-bottom: 2px solid #ddd;">Issued Date</th>
          <th style="padding: 12px; text-align: left; border-bottom: 2px solid #ddd;">Return Date</th>
          <th style="padding: 12px; text-align: left; border-bottom: 2px solid #ddd;">Status</th>
        </tr>
      </thead>
      <tbody>

      <?php
      $sql = "SELECT issued_books.book_id, book.book_name, issued_books.issued_to, issued_books.issued_date, issued_books.return_date, issued_books.status 
              FROM issued_books 
              JOIN book ON issued_books.book_id = book.id";
      $result = $conn->query($sql);

      if($result->num_rows > 0) {
          while($row = $result->fetch_assoc()) {
            $status_label = ($row['status'] == 1) ? "<span style='color: #f39c12;'>Issued</span>" : "<span style='color: #27ae60;'>Returned</span>";
      ?>
      <tr style="background-color: #f9f9f9; border-bottom: 1px solid #ddd;">
        <td style="padding: 12px; border-bottom: 1px solid #ddd;"><?php echo $row['book_name']; ?></td>
        <td style="padding: 12px; border-bottom: 1px solid #ddd;"><?php echo $row['issued_to']; ?></td>
        <td style="padding: 12px; border-bottom: 1px solid #ddd;"><?php echo $row['issued_date']; ?></td>
        <td style="padding: 12px; border-bottom: 1px solid #ddd;"><?php echo $row['return_date']; ?></td>
        <td style="padding: 12px; border-bottom: 1px solid #ddd;"><?php echo $status_label; ?></td>
      </tr>
      <?php
          }
      } else {
          echo "<tr><td colspan='5' style='padding: 12px; text-align: center;'>No books have been issued.</td></tr>";
      }
      ?>
      </tbody>
    </table>
</div>

<?php include('stocks/footer.php'); ?>
