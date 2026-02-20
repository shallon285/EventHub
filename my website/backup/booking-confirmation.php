<?php
/**
 * Booking Confirmation Page
 * 
 * Displays booking details after a successful ticket purchase.
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

requireLogin();

$bookingRef = sanitize($_GET['ref'] ?? '');

if (empty($bookingRef)) {
    setFlashMessage('Invalid booking reference.', 'error');
    redirect('dashboard.php');
}

// Fetch booking details with event info
$stmt = $conn->prepare("
    SELECT b.*, e.title AS event_title, e.event_date, e.location, e.price
    FROM bookings b
    JOIN events e ON b.event_id = e.id
    WHERE b.booking_ref = ? AND b.user_id = ?
");
$stmt->bind_param('si', $bookingRef, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    setFlashMessage('Booking not found.', 'error');
    redirect('dashboard.php');
}

$booking = $result->fetch_assoc();
$stmt->close();

echo getHeader('Booking Confirmed');
?>

<section class="confirmation-section">
    <div class="confirmation-card">
        <div class="confirmation-header">
            <div class="success-icon">✅</div>
            <h1>Booking Confirmed!</h1>
            <p>Your tickets have been successfully booked.</p>
        </div>

        <div class="confirmation-details">
            <div class="booking-ref-display">
                <span class="label">Booking Reference</span>
                <span class="ref-code"><?php echo sanitize($booking['booking_ref']); ?></span>
            </div>

            <div class="confirmation-grid">
                <div class="detail-item">
                    <span class="detail-label">Event</span>
                    <span class="detail-value"><?php echo sanitize($booking['event_title']); ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Date & Time</span>
                    <span class="detail-value"><?php echo formatDateTime($booking['event_date']); ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Location</span>
                    <span class="detail-value"><?php echo sanitize($booking['location']); ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Tickets</span>
                    <span class="detail-value"><?php echo $booking['num_tickets']; ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Price per Ticket</span>
                    <span class="detail-value"><?php echo formatPrice($booking['price']); ?></span>
                </div>
                <div class="detail-item highlight">
                    <span class="detail-label">Total Paid</span>
                    <span class="detail-value"><?php echo formatPrice($booking['total_price']); ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Status</span>
                    <span class="detail-value status-badge confirmed"><?php echo ucfirst($booking['status']); ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Booked On</span>
                    <span class="detail-value"><?php echo formatDateTime($booking['created_at']); ?></span>
                </div>
            </div>
        </div>

        <div class="confirmation-actions">
            <a href="dashboard.php" class="btn btn-primary">View My Bookings</a>
            <a href="index.php" class="btn btn-outline">Browse More Events</a>
        </div>
    </div>
</section>

<?php echo getFooter(); ?>
