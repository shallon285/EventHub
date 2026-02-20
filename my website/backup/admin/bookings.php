<?php
/**
 * View All Bookings (Admin)
 * 
 * Displays a table of all bookings across all users and events.
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

// Optional search filter
$search = sanitize($_GET['search'] ?? '');

$sql = "
    SELECT b.*, u.name AS user_name, u.email AS user_email, e.title AS event_title, e.event_date
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN events e ON b.event_id = e.id
";

$params = [];
$types = '';

if (!empty($search)) {
    $sql .= " WHERE (b.booking_ref LIKE ? OR u.name LIKE ? OR u.email LIKE ? OR e.title LIKE ?)";
    $searchTerm = "%{$search}%";
    $params = [$searchTerm, $searchTerm, $searchTerm, $searchTerm];
    $types = 'ssss';
}

$sql .= " ORDER BY b.created_at DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$bookings = $stmt->get_result();

echo getHeader('All Bookings');
?>

<section class="admin-section">
    <div class="admin-header">
        <h1>All Bookings <span class="count-badge"><?php echo $bookings->num_rows; ?></span></h1>
        <a href="index.php" class="btn btn-outline">← Back to Dashboard</a>
    </div>

    <!-- Search -->
    <form class="admin-search" action="bookings.php" method="GET">
        <div class="search-box">
            <input type="text" name="search" placeholder="Search by reference, user, or event..." 
                   value="<?php echo sanitize($search); ?>" class="search-input">
            <button type="submit" class="btn btn-primary">Search</button>
            <?php if (!empty($search)): ?>
                <a href="bookings.php" class="btn btn-outline">Clear</a>
            <?php
endif; ?>
        </div>
    </form>

    <?php if ($bookings->num_rows > 0): ?>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Booking Ref</th>
                    <th>User</th>
                    <th>Email</th>
                    <th>Event</th>
                    <th>Event Date</th>
                    <th>Tickets</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Booked On</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($b = $bookings->fetch_assoc()): ?>
                <tr>
                    <td><code class="booking-ref"><?php echo sanitize($b['booking_ref']); ?></code></td>
                    <td><?php echo sanitize($b['user_name']); ?></td>
                    <td><?php echo sanitize($b['user_email']); ?></td>
                    <td>
                        <a href="../event.php?id=<?php echo $b['event_id']; ?>" class="table-link">
                            <?php echo sanitize($b['event_title']); ?>
                        </a>
                    </td>
                    <td><?php echo formatDate($b['event_date']); ?></td>
                    <td><?php echo $b['num_tickets']; ?></td>
                    <td><strong><?php echo formatPrice($b['total_price']); ?></strong></td>
                    <td>
                        <span class="status-badge <?php echo $b['status']; ?>">
                            <?php echo ucfirst($b['status']); ?>
                        </span>
                    </td>
                    <td><?php echo formatDate($b['created_at']); ?></td>
                </tr>
                <?php
    endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php
else: ?>
    <div class="empty-state">
        <div class="empty-icon">📋</div>
        <h3>No bookings found</h3>
        <p><?php echo !empty($search) ? 'No results for your search.' : 'No bookings have been made yet.'; ?></p>
    </div>
    <?php
endif; ?>
</section>

<?php
$stmt->close();
echo getFooter();
?>
