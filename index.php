<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require "header.php";
require "articleDB.php";
?>
 <div class="box1">
      <h2>All Articles</h2>
      <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#exampleModal">Add Article</button>
      </div>
      <?php
if(isset($_GET['update_msg'])){
    echo "<div class=\"alert alert-success alert-dismissible fade show\" role=\"alert\">";
    echo "<strong>" . $_GET['update_msg'] . "</strong>";
    echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
    echo "</div>";
  }

if(isset($_GET['insert_msg'])){
    echo "<div class=\"alert alert-success alert-dismissible fade show\" role=\"alert\">";
    echo "<strong>" . $_GET['insert_msg'] . "</strong>";
    echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
    echo "</div>";
  }
if(isset($_GET['delete_msg'])){
    echo "<div class=\"alert alert-danger alert-dismissible fade show\" role=\"alert\">";
    echo "<strong>" . $_GET['delete_msg'] . "</strong>";
    echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
    echo "</div>";
  }
if(isset($_GET['login_msg'])){
    echo "<div class=\"alert alert-success alert-dismissible fade show\" role=\"alert\">";
    echo "<strong>" . $_GET['login_msg'] . "</strong>"; 
    echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
    echo "</div>";
    }
?>
      <table class="table table-hover table-bordered table-striped">
  <thead>
    <tr>
      <th scope="col">ID</th>
      <th scope="col">TITLE</th>
      <th scope="col">DESCRIPTION</th>
      <th scope="col">CREATED ON</th>
      
      <th>Action</th>
      
    </tr>
  </thead>
  <tbody>
<?php

$query="SELECT * FROM articles";
    
  $result=mysqli_query($connection,$query);   

  if (!$result) {
    die("Query failed: " . mysqli_error($connection));
}
    else{
    while($row=mysqli_fetch_assoc($result)){
      ?>
      <tr>
      <td><?php echo $row['id']; ?></td>
      <td><?php echo $row['title']; ?></td>
      <td><?php echo $row['description']; ?></td>
      <td><?php echo $row['created_on']; ?></td>
    
      
    <td>
        <a href="update.php?id=<?php echo $row['id']; ?>" class="btn btn-success">Update</a>&nbsp;
        <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger">Delete</a>
      </td>

    </tr>
         <?php
        }
     }
      ?>
    </tbody>
</table>

     <!-- Modal -->
<form action="insert.php" method="POST">
  <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Add Article</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        
          <div class="form-group">
            <label for="firstName">TITLE</label>
            <input type="text" name="title" class="form-control" id="TITLE" placeholder="Enter title name">
          </div>
          <div class="form-group">
            <label for="lastName">DESCRIPTION</label>
            <input type="text" name="description" class="form-control" id="DESCRIPTION" placeholder="Enter description">
          </div>
          </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <input type="submit" class="btn btn-primary" name="add_article" value="ADD"></button> 
      </div>
    </div>
  </div>
</div>   
 </form>
<?php
    include "footer.php";
?>