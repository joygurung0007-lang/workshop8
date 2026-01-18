<?php
require_once __DIR__ . "/../models/studentModel.php";

$action = $_GET['action'] ?? 'index';

if ($action === 'create') {
    require __DIR__ . "/../views/students/create.php";

} elseif ($action === 'store' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    insertStudent($_POST['name'], $_POST['email'], $_POST['course']);
    header("Location: index.php");
    exit;

} elseif ($action === 'edit' && isset($_GET['id'])) {
    $student = getStudentById($_GET['id']);
    require __DIR__ . "/../views/students/edit.php";

} elseif ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    updateStudent($_POST['id'], $_POST['name'], $_POST['email'], $_POST['course']);
    header("Location: index.php");
    exit;

} elseif ($action === 'delete' && isset($_GET['id'])) {
    deleteStudent($_GET['id']);
    header("Location: index.php");
    exit;

} else {
    $students = getAllStudents();
    require __DIR__ . "/../views/students/index.php";
}