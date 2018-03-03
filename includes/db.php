<?php
/**
 * Thin helpers around mysqli prepared statements.
 *
 * Every query receives its values as bound parameters, so callers never have
 * to build SQL strings from user input.
 */
function db_run_statement(mysqli $db, $sql, array $params = array())
{
    $stmt = $db->prepare($sql);
    if (!$stmt) {
        error_log('Database prepare failed: ' . $db->error);
        return false;
    }
    if (!empty($params)) {
        $types = '';
        foreach ($params as $param) {
            if (is_int($param)) {
                $types .= 'i';
            } elseif (is_float($param)) {
                $types .= 'd';
            } else {
                $types .= 's';
            }
        }
        $args = array($types);
        foreach ($params as $key => $value) {
            $args[] = &$params[$key];
        }
        call_user_func_array(array($stmt, 'bind_param'), $args);
    }
    if (!$stmt->execute()) {
        error_log('Database query failed: ' . $stmt->error);
        $stmt->close();
        return false;
    }
    return $stmt;
}

/**
 * Run a SELECT and return all rows as associative arrays.
 */
function db_all(mysqli $db, $sql, array $params = array())
{
    $stmt = db_run_statement($db, $sql, $params);
    if (!$stmt) {
        return false;
    }
    $result = $stmt->get_result();
    $rows = array();
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        $result->free();
    }
    $stmt->close();
    return $rows;
}

/**
 * Run a SELECT and return the first row, or null when there are no rows.
 */
function db_one(mysqli $db, $sql, array $params = array())
{
    $rows = db_all($db, $sql, $params);
    if ($rows === false || empty($rows)) {
        return null;
    }
    return $rows[0];
}

/**
 * Run INSERT, UPDATE or DELETE and return true on success.
 */
function db_exec(mysqli $db, $sql, array $params = array())
{
    $stmt = db_run_statement($db, $sql, $params);
    if (!$stmt) {
        return false;
    }
    $stmt->close();
    return true;
}
