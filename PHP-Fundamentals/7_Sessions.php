<?php
session_start();

if (!isset($_SESSION['names'])) {
    $_SESSION['names'] = [];
}

if (isset($_POST['user_btn'])) {
    $user = trim($_POST['user']);
    if ($user !== "") {
        $_SESSION['names'][] = $user;
    }
}

if (isset($_POST['clear'])) {
    $_SESSION['names'] = [];
}
?>
<form method="POST">
  <h3>Enter The Name</h3>
  <input type="text" name="user" minlength="3" required autofocus >
  
  <input type="submit" name="user_btn" value="Send">
  <input type="submit" name="clear" value="Delete All" formnovalidate>
</form>

<hr>

<?php
if (!empty($_SESSION['names'])) {
    echo "<h3>All Names:</h3>";
    echo implode("<br>", $_SESSION['names']);
} else {
    echo "No names yet.";
}
?>