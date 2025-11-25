<?php
// Database Helper Functions

require_once __DIR__ . '/../config/database.php';

/**
 * Execute a query and return result
 */
function dbQuery($sql, $params = []) {
    $conn = getDBConnection();
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        throw new Exception("Query preparation failed: " . $conn->error);
    }
    
    if (!empty($params)) {
        $types = '';
        $values = [];
        
        foreach ($params as $param) {
            if (is_int($param)) {
                $types .= 'i';
            } elseif (is_float($param)) {
                $types .= 'd';
            } else {
                $types .= 's';
            }
            $values[] = $param;
        }
        
        $stmt->bind_param($types, ...$values);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
    
    return $result;
}

/**
 * Execute a query and return single row
 */
function dbFetchOne($sql, $params = []) {
    $result = dbQuery($sql, $params);
    return $result->fetch_assoc();
}

/**
 * Execute a query and return all rows
 */
function dbFetchAll($sql, $params = []) {
    $result = dbQuery($sql, $params);
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    return $rows;
}

/**
 * Execute an insert query and return last insert ID
 */
function dbInsert($sql, $params = []) {
    $conn = getDBConnection();
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        throw new Exception("Query preparation failed: " . $conn->error);
    }
    
    if (!empty($params)) {
        $types = '';
        $values = [];
        
        foreach ($params as $param) {
            if (is_int($param)) {
                $types .= 'i';
            } elseif (is_float($param)) {
                $types .= 'd';
            } else {
                $types .= 's';
            }
            $values[] = $param;
        }
        
        $stmt->bind_param($types, ...$values);
    }
    
    $stmt->execute();
    $insertId = $conn->insert_id;
    $stmt->close();
    
    return $insertId;
}

/**
 * Execute an update/delete query and return affected rows
 */
function dbExecute($sql, $params = []) {
    $conn = getDBConnection();
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        throw new Exception("Query preparation failed: " . $conn->error);
    }
    
    if (!empty($params)) {
        $types = '';
        $values = [];
        
        foreach ($params as $param) {
            if (is_int($param)) {
                $types .= 'i';
            } elseif (is_float($param)) {
                $types .= 'd';
            } else {
                $types .= 's';
            }
            $values[] = $param;
        }
        
        $stmt->bind_param($types, ...$values);
    }
    
    $stmt->execute();
    $affectedRows = $stmt->affected_rows;
    $stmt->close();
    
    return $affectedRows;
}

/**
 * Begin transaction
 */
function dbBeginTransaction() {
    $conn = getDBConnection();
    $conn->begin_transaction();
}

/**
 * Commit transaction
 */
function dbCommit() {
    $conn = getDBConnection();
    $conn->commit();
}

/**
 * Rollback transaction
 */
function dbRollback() {
    $conn = getDBConnection();
    $conn->rollback();
}

