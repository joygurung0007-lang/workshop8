<?php
require_once __DIR__ . "/../../config/db.php";

function getAllStudents() {
    global $pdo;
    $stmt = $pdo->query("SELECT id, name, email, course FROM students ORDER BY id DESC");
    return $stmt->fetchAll();
}

function getStudentById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT id, name, email, course FROM students WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function insertStudent($name, $email, $course) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO students (name, email, course) VALUES (?, ?, ?)");
    $stmt->execute([$name, $email, $course]);
}

function updateStudent($id, $name, $email, $course) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE students SET name = ?, email = ?, course = ? WHERE id = ?");
    $stmt->execute([$name, $email, $course, $id]);
}

function deleteStudent($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute([$id]);
}