<?php
require 'connect.php';


$id = $_GET['id'];


if (isset($_POST['updateMovie'])) {


    $movieName = $_POST['movieName'];
    $genre = $_POST['genre'];


    $sql = "UPDATE movies
            SET movieName = :movieName,
                genre = :genre
            WHERE movieID = :id";


    $stmt = $pdo->prepare($sql);


    $stmt->execute([
        ':movieName' => $movieName,
        ':genre' => $genre,
        ':id' => $id
    ]);


    header("Location: index.php");
    exit();
}


$sql = "SELECT * FROM movies WHERE movieID = :id";


$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);


$movie = $stmt->fetch();
?>


<h2>Edit Movie</h2>


<form method="POST">


    <label>Movie Name:</label>
    <input type="text" name="movieName"
           value="<?= htmlspecialchars($movie['movieName']) ?>" required>


    <label>Genre:</label>
    <input type="text" name="genre"
           value="<?= htmlspecialchars($movie['genre']) ?>" required>


    <button type="submit" name="updateMovie">Update Movie</button>


</form>