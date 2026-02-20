<?php
/**
 * Book Tickets
 * 
 * Processes ticket booking: validates input, reduces available seats,
 * generates booking reference, and stores booking in DB.
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

// Require login
requireLogin();

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

// Validate CSRF token
if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
    setFlashMessage('Invalid form submission. Please try again.', 'error');
    redirect('index.php');
}

// Get and validate inputs
$eventId = (int)($_POST['event_id'] ?? 0);
$numTickets = (int)($_POST['num_tickets'] ?? 0);
$userId = $_SESSION['user_id'];

// Validate event ID
if ($eventId <= 0) {
    setFlashMessage('Invalid event selected.', 'error');
    redirect('index.php');
}

// Validate number of tickets
if ($numTickets < 1 || $numTickets > 10) {
    setFlashMessage('Please select between 1 and 10 tickets.', 'error');
    redirect("event.php?id={$eventId}");
}

// Fetch event and check availability (using FOR UPDATE to prevent race conditions)
$conn->begin_transaction();

try {
    // Lock the event row to prevent concurrent overbooking
    $stmt = $conn->prepare("SELECT id, title, price, available_seats, event_date FROM events WHERE id = ? FOR UPDATE");
    $stmt->bind_param('i', $eventId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        throw new Exception('Event not found.');
    }

    $event = $result->fetch_assoc();
    $stmt->close();

    // Check if event is in the past
    if (strtotime($event['event_date']) < time()) {
        throw new Exception('This event has already taken place.');
    }

    // Check seat availability
    if ($event['available_seats'] < $numTickets) {
        throw new Exception("Only {$event['available_seats']} seats are available.");
    }

    // Calculate total price
    $totalPrice = $event['price'] * $numTickets;

    // Generate unique booking reference
    $bookingRef = generateBookingRef();

    // Ensure booking reference is unique
    $checkRef = $conn->prepare("SELECT id FROM bookings WHERE booking_ref = ?");
    $checkRef->bind_param('s', $bookingRef);
    $checkRef->execute();
    while ($checkRef->get_result()->num_rows > 0) {
        $bookingRef = generateBookingRef();
        $checkRef->bind_param('s', $bookingRef);
        $checkRef->execute();
    }
    $checkRef->close();

    // Insert booking record
    $stmt = $conn->prepare("INSERT INTO bookings (user_id, event_id, num_tickets, total_price, booking_ref) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param('iiids', $userId, $eventId, $numTickets, $totalPrice, $bookingRef);

    if (!$stmt->execute()) {
        throw new Exception('Failed to create booking.');
    }
    $bookingId = $stmt->insert_id;
    $stmt->close();

    // Reduce available seats
    $stmt = $conn->prepare("UPDATE events SET available_seats = available_seats - ? WHERE id = ?");
    $stmt->bind_param('ii', $numTickets, $eventId);

    if (!$stmt->execute()) {
        throw new Exception('Failed to update seat availability.');
    }
    $stmt->close();

    // Commit transaction
    $conn->commit();

    // Redirect to confirmation page
    setFlashMessage('Booking confirmed! Your reference is: ' . $bookingRef, 'success');
    redirect("booking-confirmation.php?ref={$bookingRef}");


}
catch (Exception $e) {
    // Rollback on any error
    $conn->rollback();
    setFlashMessage($e->getMessage(), 'error');
    redirect("event.php?id={$eventId}");
}
