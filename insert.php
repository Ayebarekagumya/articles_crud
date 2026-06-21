<?php
include "articleDB.php";

if (isset($_POST['add_article'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    
$query = "INSERT INTO articles (title, description) 
              VALUES ('$title', '$description')";   
    $result = mysqli_query($connection, $query);

    if ($result) {
        header("Location: index.php?insert_msg=successfully inserted");
        exit();
    } else {
        echo "Error: " . mysqli_error($connection);
    }
}
?>