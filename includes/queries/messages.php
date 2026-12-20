<?php
// Contact messages from the Help page (CONTRACT section 6, queries/messages.php).

// Returns the new message's id. $userId is null for guests.
function save_message(?int $userId, string $name, string $email, string $topic, string $message): int
{
    $statement = db()->prepare(
        'INSERT INTO contact_messages (user_id, name, email, topic, message) VALUES (?, ?, ?, ?, ?)'
    );
    $statement->execute([$userId, $name, $email, $topic, $message]);
    return (int) db()->lastInsertId();
}
