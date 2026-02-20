<?php
/**
 * Admin Dashboard
 * 
 * Overview page for admins showing key stats and quick actions.
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

// Get dashboard statistics
$stats = [];

// Total events
$result = $conn->query("SELECT COUNT(*) as count FROM events");
$stats['events'] = $result->fetch_assoc()['count'];

// Total bookings
$result = $conn->query("SELECT COUNT(*) as count FROM bookings");
$stats['bookings'] = $result->fetch_assoc()['count'];

// Total users
$result = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'user'");
$stats['users'] = $result->fetch_assoc()['count'];

// Total revenue
$result = $conn->query("SELECT COALESCE(SUM(total_price), 0) as revenue FROM bookings WHERE status = 'confirmed'");
$stats['revenue'] = $result->fetch_assoc()['revenue'];

// Recent bookings
$recentBookings = $conn->query("
    SELECT b.*, u.name as user_name, e.title as event_title
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN events e ON b.event_id = e.id
    ORDER BY b.created_at DESC
    LIMIT 5
");

// Upcoming events
$upcomingEvents = $conn->query("
    SELECT * FROM events 
    WHERE event_date >= NOW() 
    ORDER BY event_date ASC 
    LIMIT 5
");

echo getHeader('Admin Dashboard');
?>

<section class="admin-section">
    <div class="admin-header">
        <h1>Admin Dashboard</h1>
        <a href="add-event.php" class="btn btn-primary">+ Add New Event</a>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid four-cols">
        <div class="stat-card accent-blue">
            <span class="stat-icon">📅</span>
            <div class="stat-info">
                <span class="stat-number"><?php echo $stats['events']; ?></span>
                <span class="stat-label">Total Events</span>
            </div>
        </div>
        <div class="stat-card accent-green">
            <span class="stat-icon">🎫</span>
            <div class="stat-info">
                <span class="stat-number"><?php echo $stats['bookings']; ?></span>
                <span class="stat-label">Total Bookings</span>
            </div>
        </div>
        <div class="stat-card accent-purple">
            <span class="stat-icon">👥</span>
            <div class="stat-info">
                <span class="stat-number"><?php echo $stats['users']; ?></span>
                <span class="stat-label">Registered Users</span>
            </div>
        </div>
        <div class="stat-card accent-gold">
            <span class="stat-icon">💰</span>
            <div class="stat-info">
                <span class="stat-number"><?php echo formatPrice($stats['revenue']); ?></span>
                <span class="stat-label">Total Revenue</span>
            </div>
        </div>
    </div>

    <!-- Admin Action Cards -->
    <div class="admin-actions-grid">
        <a href="add-event.php" class="admin-action-card">
            <span class="action-icon">➕</span>
            <h3>Add Event</h3>
            <p>Create a new event listing</p>
        </a>
        <a href="bookings.php" class="admin-action-card">
            <span class="action-icon">📋</span>
            <h3>All Bookings</h3>
            <p>View and manage all bookings</p>
        </a>
        <a href="../index.php" class="admin-action-card">
            <span class="action-icon">🌐</span>
            <h3>View Website</h3>
            <p>See the public-facing site</p>
        </a>
    </div>

    <!-- Two Column Layout -->
    <div class="admin-grid-two">
        <!-- Recent Bookings -->
        <div class="admin-panel">
            <div class="panel-header">
                <h2>Recent Bookings</h2>
                <a href="bookings.php" class="panel-link">View All →</a>
            </div>
            <?php if ($recentBookings->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="data-table compact">
                    <thead>
                        <tr>
                            <th>Ref</th>
                            <th>User</th>
                            <th>Event</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($b = $recentBookings->fetch_assoc()): ?>
                        <tr>
                            <td><code><?php echo sanitize($b['booking_ref']); ?></code></td>
                            <td><?php echo sanitize($b['user_name']); ?></td>
                            <td><?php echo sanitize(substr($b['event_title'], 0, 25)); ?></td>
                            <td><?php echo formatPrice($b['total_price']); ?></td>
                        </tr>
                        <?php
    endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php
else: ?>
            <p class="panel-empty">No bookings yet.</p>
            <?php
endif; ?>
        </div>

        <!-- Upcoming Events -->
        <div class="admin-panel">
            <div class="panel-header">
                <h2>Upcoming Events</h2>
                <a href="add-event.php" class="panel-link">Add Event →</a>
            </div>
            <?php if ($upcomingEvents->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="data-table compact">
                    <thead>
                        <tr>
                            <th>Event</th>
                            <th>Date</th>
                            <th>Seats</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($ev = $upcomingEvents->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo sanitize(substr($ev['title'], 0, 25)); ?></td>
                            <td><?php echo formatDate($ev['event_date'], 'M d'); ?></td>
                            <td><?php echo $ev['available_seats'] . '/' . $ev['total_seats']; ?></td>
                            <td>
                                <a href="edit-event.php?id=<?php echo $ev['id']; ?>" class="btn btn-sm btn-outline" title="Edit">✏️</a>
                                <a href="delete-event.php?id=<?php echo $ev['id']; ?>" class="btn btn-sm btn-danger" title="Delete" 
                                   onclick="return confirm('Are you sure you want to delete this event?')">🗑️</a>
                            </td>
                        </tr>
                        <?php
    endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php
else: ?>
            <p class="panel-empty">No upcoming events.</p>
            <?php
endif; ?>
        </div>
    </div>
</section>

<?php echo getFooter(); ?>
