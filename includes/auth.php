<?php
require_once 'database.php';
require_once 'functions.php';

// Register new user
function registerUser($username, $email, $password, $fullName, $phone = null, $role = 'customer')
{
  try {
    $db = getDB();

    // Check if username or email exists
    $query = "SELECT id FROM users WHERE username = :username OR email = :email";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    if ($stmt->fetch()) {
      return ['success' => false, 'message' => 'Username or email already exists'];
    }

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert user
    $query = "INSERT INTO users (username, email, password, role, full_name, phone) 
                  VALUES (:username, :email, :password, :role, :full_name, :phone) RETURNING id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $hashedPassword);
    $stmt->bindParam(':role', $role);
    $stmt->bindParam(':full_name', $fullName);
    $stmt->bindParam(':phone', $phone);
    $stmt->execute();

    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    return ['success' => true, 'user_id' => $result['id']];
  } catch (PDOException $e) {
    error_log("Registration error: " . $e->getMessage());
    return ['success' => false, 'message' => 'Registration failed'];
  }
}

// Login user
function loginUser($username, $password)
{
  try {
    $db = getDB();

    $query = "SELECT * FROM users WHERE username = :username OR email = :username";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':username', $username);
    $stmt->execute();

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
      $_SESSION['user_id'] = $user['id'];
      $_SESSION['username'] = $user['username'];
      $_SESSION['role'] = $user['role'];
      $_SESSION['full_name'] = $user['full_name'];

      return ['success' => true, 'user' => $user];
    }

    return ['success' => false, 'message' => 'Invalid username or password'];
  } catch (PDOException $e) {
    error_log("Login error: " . $e->getMessage());
    return ['success' => false, 'message' => 'Login failed'];
  }
}

// Check if user is logged in
function isLoggedIn()
{
  return isset($_SESSION['user_id']);
}

// Check if user is admin
function isAdmin()
{
  return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Check if user is customer
function isCustomer()
{
  return isset($_SESSION['role']) && $_SESSION['role'] === 'customer';
}

// Require login
function requireLogin()
{
  if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
  }
}

// Require admin
function requireAdmin()
{
  if (!isLoggedIn() || !isAdmin()) {
    header('Location: index.php');
    exit;
  }
}

// Logout
function logout()
{
  session_destroy();
  header('Location: login.php');
  exit;
}

// Get current user
function getCurrentUser()
{
  if (!isLoggedIn()) {
    return null;
  }

  try {
    $db = getDB();
    $query = "SELECT id, username, email, role, full_name, phone FROM users WHERE id = :user_id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':user_id', $_SESSION['user_id']);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
  } catch (PDOException $e) {
    return null;
  }
}
