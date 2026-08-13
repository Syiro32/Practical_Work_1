<?php
session_start();

// Security Gate: Redirect unauthorized users to login.php
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

require_once 'functions.php';
require_once 'includes/header.php';

// Fetch book inventory from functions.php
$books = getBooksData();
?>

<div class="row mb-4">
    <div class="col">
        <h2 class="fw-bold">Smart E-Library Dashboard</h2>
        <p class="text-muted">Manage inventory records and check borrowing statuses.</p>
    </div>
</div>

<?php 
// Include table rendering component
require_once 'views/book_list.php'; 
?>

<?php require_once 'includes/footer.php'; ?>