<?php
// User accounts (CONTRACT section 6, queries/users.php).
// Every function below is a STUB. There is one sample user:
// demo / demo@example.com / password learnjs2026. Step 5 replaces them with SQL.

// STUB helper: the one sample user, including password_hash (it never leaves PHP).
function stub_demo_user(): array
{
    return [
        'id'            => 1,
        'username'      => 'demo',
        'email'         => 'demo@example.com',
        // password_hash('learnjs2026', PASSWORD_DEFAULT)
        'password_hash' => '$2y$12$yQFvdvX8K5lS5Sh0gpcZquo1LYGagYOOOj3r.nSs4eEnsLTbU0rwS',
        'created_at'    => '2026-11-01 10:00:00',
    ];
}

function find_user_by_email(string $email): ?array
{
    // STUB
    return $email === 'demo@example.com' ? stub_demo_user() : null;
}

function find_user_by_username(string $username): ?array
{
    // STUB
    return $username === 'demo' ? stub_demo_user() : null;
}

function find_user_by_id(int $id): ?array
{
    // STUB
    return $id === 1 ? stub_demo_user() : null;
}

function create_user(string $username, string $email, string $password): int
{
    // STUB: nothing is saved; every new account "becomes" the demo user (id 1).
    return 1;
}

function update_email(int $id, string $email): void
{
    // STUB: nothing is saved.
}

function update_password(int $id, string $password): void
{
    // STUB: nothing is saved.
}

function delete_user(int $id): void
{
    // STUB: nothing is deleted.
}
