<?php

  //Load in db, session and login function
  require_once 'loaddb.php';
  require_once 'session.php';
  require_once 'loginUser.php';

  //Retrieve user fields from previous form 
  $memberName = trim($_POST['memberName']);
  $email = trim($_POST['email']);
  $plainPassword = $_POST['password'];
  $accountType = $_POST['accountType'];

  //Hash plaintext password for protection
  $passwordHash = password_hash($plainPassword, PASSWORD_DEFAULT);

  //Setup sql query vars
  $table = "Members";
  $id = "memberId";
  $name = "memberName";
  if ($accountType == "Organization") {
      $table = "Organizations";
      $id = "orgId";
      $name = "orgName";
  }

  //Pull entry from db with same email
  $sql = "SELECT $id FROM $table WHERE email = ?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("s", $email);
  $stmt->execute();

  //If the email is already registered, display that and kick back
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

  //Pull entry from db with same name
  $sql = "SELECT $id FROM $table WHERE $name = ?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("s", $memberName);
  $stmt->execute();

  //If name is already registered, display that and kick back 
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

  //Insert new user into the db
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

  //Pull most recent entry from db and log user in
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
