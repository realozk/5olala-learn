<?php
// User accounts (CONTRACT section 6, queries/users.php).
// Every query is a prepared statement: the values travel separately from the
// SQL text, so nothing a user types can change what the query does.
// The find functions include password_hash, which never leaves PHP.

function find_user_by_email(string $email): ?array
{
    $statement = db()->prepare(
        'SELECT id, username, email, password_hash, created_at FROM users WHERE email = ?'
    );
    $statement->execute([$email]);
    return $statement->fetch() ?: null; // fetch() gives false when there is no row
}

function find_user_by_username(string $username): ?array
{
    $statement = db()->prepare(
        'SELECT id, username, email, password_hash, created_at FROM users WHERE username = ?'
    );
    $statement->execute([$username]);
    return $statement->fetch() ?: null;
}

function find_user_by_id(int $id): ?array
{
    $statement = db()->prepare(
        'SELECT id, username, email, password_hash, created_at FROM users WHERE id = ?'
    );
    $statement->execute([$id]);
    return $statement->fetch() ?: null;
}

// Returns the new user's id. A taken username or email makes the database
// throw a PDOException with error 1062 (register.php handles that).
function create_user(string $username, string $email, string $password): int
{
    $statement = db()->prepare(
        'INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)'
    );
    $statement->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT)]);
    return (int) db()->lastInsertId();
}

function update_email(int $id, string $email): void
{
    $statement = db()->prepare('UPDATE users SET email = ? WHERE id = ?');
    $statement->execute([$email, $id]);
}

function update_password(int $id, string $password): void
{
    $statement = db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
    $statement->execute([password_hash($password, PASSWORD_DEFAULT), $id]);
}

// The foreign keys do the rest: completions are deleted with the user, and
// contact messages keep their text with user_id set to NULL.
function delete_user(int $id): void
{
    $statement = db()->prepare('DELETE FROM users WHERE id = ?');
    $statement->execute([$id]);
}
