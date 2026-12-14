<?php

    ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);
  require_once 'loaddb.php';
  require_once 'session.php';
  require_once 'loginUser.php';

  

  $memberName = trim($_POST['memberName']);
  $email = trim($_POST['email']);
  $plainPassword = $_POST['password'];
  $passwordHash = password_hash($plainPassword, PASSWORD_DEFAULT);
  $accountType = $_POST['accountType'];
    $table = "Members";
    $id = "memberId";
    $name = "memberName";
    if ($accountType == "Organization") {
        $table = "Organizations";
        $id = "orgId";
        $name = "orgName";
    }

  $sql = "SELECT $id FROM $table WHERE email = ?";

  $stmt = $conn->prepare($sql);
  $stmt->bind_param("s", $email);
  $stmt->execute();

  if ($stmt->get_result()->num_rows > 0) {

      echo "
      <script>
          alert('An account already exists with that email.');
          window.location.href='login.php';
      </script>";
      $stmt->close();
      $conn->close();
      exit();
  }

  $stmt->close();

  $sql = "SELECT $id FROM $table WHERE $name = ?";

  $stmt = $conn->prepare($sql);
  $stmt->bind_param("s", $memberName);
  $stmt->execute();

  if ($stmt->get_result()->num_rows > 0) {

      echo "
      <script>
          alert('An account already exists with that username.');
          window.location.href='login.php';
      </script>";
      $stmt->close();
      $conn->close();
      exit();

  }

  $stmt->close();

  $sql = "
  INSERT INTO $table
  ($name, email, password, joinDate)
  VALUES (?, ?, ?, NOW())
  ";

  $stmt = $conn->prepare($sql);

  if (!$stmt) {
      die("Prepare failed: " . $conn->error);
  }

  $stmt->bind_param(
      "sss",
      $memberName,
      $email,
      $passwordHash
  );

  if (!$stmt->execute()) {
      die("Failed to create account: " . $stmt->error);
  }

  $userId = $conn->insert_id;

  $sql = "SELECT * FROM $table WHERE $id = ?";

  $stmt = $conn->prepare($sql);
  $stmt->bind_param("i", $userId);
  $stmt->execute();

  $user = $stmt->get_result()->fetch_assoc();

  loginUser($user, $accountType);
  $stmt->close();
  $conn->close();

  header("Location: index.php");
  exit();

?>