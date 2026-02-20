<?php
/**
 * Delete Event (Admin)
 * 
 * Deletes an event and all associated bookings (via CASCADE).
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$eventId = (int)($_GET['id'] ?? 0);

if ($eventId <= 0) {
    setFlashMessage('Invalid event.', 'error');
    redirect('index.php');
}

// Verify event exists and get its title
$stmt = $conn->prepare("SELECT title FROM events WHERE id = ?");
$stmt->bind_param('i', $eventId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    setFlashMessage('Event not found.', 'error');
    redirect('index.php');
}

$event = $result->fetch_assoc();
$stmt->close();

// Delete the event (bookings cascade automatically)
$stmt = $conn->prepare("DELETE FROM events WHERE id = ?");
$stmt->bind_param('i', $eventId);

if ($stmt->execute()) {
    setFlashMessage('Event "' . sanitize($event['title']) . '" and all associated bookings have been deleted.', 'success');
}
else {
    setFlashMessage('Failed to delete event.', 'error');
}

$stmt->close();
redirect('index.php');
