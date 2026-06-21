<?php
require_once "header.php";
require "articleDB.php";

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $query = "SELECT * FROM articles WHERE id='$id'";
    $result = mysqli_query($connection, $query);

    if(!$result){
        die("Query Failed: " . mysqli_error($connection));
    }

    $row = mysqli_fetch_assoc($result);

}else{
    die("ID not provided.");
}


if(isset($_POST['update_article'])){

    $id = $_GET['id'];

    $title= $_POST['title'];
    $description = $_POST['description'];
    

    $query = "UPDATE articles
              SET title='$title',
                  description='$description'
              WHERE id='$id'";

    $result = mysqli_query($connection, $query);

    if(!$result){
        die("Query Failed: " . mysqli_error($connection));
    }

    header("Location: index.php?update_msg=successfully updated");
    exit();
}
?>

<form action="update.php?id=<?php echo $id; ?>" method="POST">
      
<div class="form-group">
            <label for="title">TITLE</label>
            <input type="text" name="title" class="form-control" id="title" placeholder="Enter title name" value="<?php echo $row['title']; ?>">
          </div>
          <div class="form-group">
            <label for="lastName">DESCRIPTION</label>
            <input type="text" name="description" class="form-control" id="description" placeholder="Enter description" value="<?php echo $row['description']; ?>">
          </div>
          </div>
      <input type="submit" class="btn btn-primary" name="update_article" value="UPDATE">
</form>

<?php require_once "footer.php"; ?>