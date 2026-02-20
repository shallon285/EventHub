<?php
/**
 * User Dashboard
 * 
 * Displays the logged-in user's booking history.
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

requireLogin();

// Fetch user's bookings with event details
$stmt = $conn->prepare("
    SELECT b.*, e.title AS event_title, e.event_date, e.location, e.price
    FROM bookings b
    JOIN events e ON b.event_id = e.id
    WHERE b.user_id = ?
    ORDER BY b.created_at DESC
");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$bookings = $stmt->get_result();

// Get booking stats
$stmtStats = $conn->prepare("
    SELECT 
        COUNT(*) as total_bookings,
        COALESCE(SUM(total_price), 0) as total_spent,
        COALESCE(SUM(num_tickets), 0) as total_tickets
    FROM bookings WHERE user_id = ?
");
$stmtStats->bind_param('i', $_SESSION['user_id']);
$stmtStats->execute();
$stats = $stmtStats->get_result()->fetch_assoc();
$stmtStats->close();

echo getHeader('My Bookings');
?>

<section class="dashboard-section">
    <div class="dashboard-header">
        <h1>My Bookings</h1>
        <p>Welcome back, <strong><?php echo sanitize($_SESSION['user_name']); ?></strong>!</p>
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <span class="stat-icon">🎫</span>
            <div class="stat-info">
                <span class="stat-number"><?php echo $stats['total_bookings']; ?></span>
                <span class="stat-label">Total Bookings</span>
            </div>
        </div>
        <div class="stat-card">
            <span class="stat-icon">🎟️</span>
            <div class="stat-info">
                <span class="stat-number"><?php echo $stats['total_tickets']; ?></span>
                <span class="stat-label">Tickets Purchased</span>
            </div>
        </div>
        <div class="stat-card">
            <span class="stat-icon">💰</span>
            <div class="stat-info">
                <span class="stat-number"><?php echo formatPrice($stats['total_spent']); ?></span>
                <span class="stat-label">Total Spent</span>
            </div>
        </div>
    </div>

    <!-- Bookings Table -->
    <?php if ($bookings->num_rows > 0): ?>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Booking Ref</th>
                    <th>Event</th>
                    <th>Date</th>
                    <th>Location</th>
                    <th>Tickets</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Booked On</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($booking = $bookings->fetch_assoc()): ?>
                <tr>
                    <td><code class="booking-ref"><?php echo sanitize($booking['booking_ref']); ?></code></td>
                    <td>
                        <a href="event.php?id=<?php echo $booking['event_id']; ?>" class="table-link">
                            <?php echo sanitize($booking['event_title']); ?>
                        </a>
                    </td>
                    <td><?php echo formatDate($booking['event_date']); ?></td>
                    <td><?php echo sanitize($booking['location']); ?></td>
                    <td><?php echo $booking['num_tickets']; ?></td>
                    <td><strong><?php echo formatPrice($booking['total_price']); ?></strong></td>
                    <td>
                        <span class="status-badge <?php echo $booking['status']; ?>">
                            <?php echo ucfirst($booking['status']); ?>
                        </span>
                    </td>
                    <td><?php echo formatDate($booking['created_at']); ?></td>
                </tr>
                <?php
    endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php
else: ?>
    <div class="empty-state">
        <div class="empty-icon">🎫</div>
        <h3>No bookings yet</h3>
        <p>You haven't booked any events. Start exploring!</p>
        <a href="index.php" class="btn btn-primary">Browse Events</a>
    </div>
    <?php
endif; ?>
</section>

<?php
$stmt->close();
echo getFooter();
?>
