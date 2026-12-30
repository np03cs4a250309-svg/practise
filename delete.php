<?php
require 'connect.php';


if (isset($_POST['deleteMovie'])) {


    $movieID = $_POST['movieID'];


    // Delete related ratings first
    $sql = "DELETE FROM ratings WHERE movieID = :movieID";


    $stmt = $pdo->prepare($sql);


    $stmt->execute([
        ':movieID' => $movieID
    ]);


    // Delete the movie
    $sql = "DELETE FROM movies WHERE movieID = :movieID";


    $stmt = $pdo->prepare($sql);


    $stmt->execute([
        ':movieID' => $movieID
    ]);


    header("Location: index.php");
    exit();
}
?>