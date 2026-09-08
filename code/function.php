<?php

function connections() {
    $dns = "mysql:host=localhost;dbname=project";
    $username = "root";
    $password = "";

    try {
        $conn = new PDO($dns, $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conn;
    } catch (PDOException $e) {
        error_log("DB Connection Error: " . $e->getMessage());
        return null;
    }
}

function insertData($table, $data) {
    $conn = connections();

    if (!$conn) {
        return false;
    }

    $columns = implode(", ", array_keys($data));
    $placeholders = ":" . implode(", :", array_keys($data));

    $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";

    try {
        $stmt = $conn->prepare($sql);
        return $stmt->execute($data);
    } catch (PDOException $e) {
        error_log("Insert Error: " . $e->getMessage());
        return false;
    }
}

function updateData($table, $data, $whereCondition, $whereParams) {
    $conn = connections();

    if (!$conn) {
        return false;
    }

    $updateFields = "";
    foreach ($data as $key => $value) {
        $updateFields .= "$key = :$key, ";
    }
    $updateFields = rtrim($updateFields, ", ");

    $sql = "UPDATE $table SET $updateFields WHERE $whereCondition";

    try {
        $stmt = $conn->prepare($sql);
        $executeParams = array_merge($data, $whereParams);
        return $stmt->execute($executeParams);
    } catch (PDOException $e) {
        error_log("Update Error: " . $e->getMessage());
        return false;
    }
}

function deleteData($table, $whereCondition, $whereParams) {
    $conn = connections();

    if (!$conn) {
        return false;
    }

    $sql = "DELETE FROM $table WHERE $whereCondition";

    try {
        $stmt = $conn->prepare($sql);
        return $stmt->execute($whereParams);
    } catch (PDOException $e) {
        error_log("Delete Error: " . $e->getMessage());
        return false;
    }
}