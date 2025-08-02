<?php
session_start();
include("../common/dbcon.php");

if (isset($_POST['signup'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $address = $_POST['address'];

    $user = $conn->prepare("INSERT INTO `users`
(`id`, `username`, `email`, `password`, `address`) 
VALUES (NULL, '$username', '$email', '$password', '$address');
");

    $result = $user->execute();
    $user->insert_id;

    if ($result) {
        $_SESSION["user"] = ["username" => $username, "email" => $email, "user_id" => $user->insert_id];
        header("location: /discuss");
    } else {
        echo "New User registration failed";
    }
} else if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $username = "";
    $user_id = 0;

    $query = "SELECT * FROM users WHERE email='$email' AND password ='$password'";
    $result = $conn->query($query);
    if ($result->num_rows == 1) {

        foreach ($result as $row) {
            $username = $row['username'];
            $user_id = $row['id'];
        }
        echo $username;
        $_SESSION["user"] = ["username" => $username, "email" => $email, "user_id" => $user_id];
        header("location: /discuss");
    } else {
        echo "Login Failed";
    }
} elseif (isset($_GET['logout'])) {
    session_unset();
    header("location: /discuss");

} elseif (isset($_POST['ask'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $category_id = $_POST['category'];
    $user_id = $_SESSION['user']['user_id'];

    $question = $conn->prepare("INSERT INTO `questions`
(`id`, `title`, `description`, `category_id`, `user_id`) 
VALUES (NULL, '$title', '$description', '$category_id', '$user_id');
");

    $result = $question->execute();
    $question->insert_id;

    if ($result) {
        header("location: /discuss");
    } else {
        echo "Question Not Added";
    }

} elseif (isset($_POST['answer'])) {
    if (!isset($_SESSION['user'])) {
        // Redirect to login page if user is not logged in
       echo "Error: User Not Logged in!";
       exit();
    }
    $answer = $_POST['answer'];
    $question_id = $_POST['question_id'];
    $user_id = $_SESSION['user']['user_id'];

    $query = $conn->prepare("INSERT INTO `answers`
(`id`, `answer`, `question_id`, `user_id`) 
VALUES (NULL, '$answer','$question_id', '$user_id');
");
    $result = $query->execute();
    if ($result) {
        header("location: /discuss?q-id=$question_id");
    } else {
        echo "Answer Not Added";
    } 
}elseif (isset($_GET["delete"])) {
    if (!isset($_SESSION['user'])) {
        // Redirect to login page if user is not logged in
       echo "Error: User Not Logged in!";
       exit();
    }
    echo $qid = $_GET["delete"];
    $query=$conn->prepare("DELETE FROM questions WHERE id=$qid");
    $result = $query->execute();
    if($result){
        header("location: /discuss");
    } else {
        echo "Question Not Deleted";
    } 
}
?>