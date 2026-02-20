<?php
/**
 * Homepage - Browse Events
 * 
 * Displays all upcoming events in a responsive grid with search functionality.
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

// Handle search/filter
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$filter = isset($_GET['filter']) ? sanitize($_GET['filter']) : 'upcoming';

// Build query based on filters
$sql = "SELECT * FROM events WHERE 1=1";
$params = [];
$types = '';

if (!empty($search)) {
    $sql .= " AND (title LIKE ? OR location LIKE ? OR description LIKE ?)";
    $searchTerm = "%{$search}%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $types .= 'sss';
}

if ($filter === 'upcoming') {
    $sql .= " AND event_date >= NOW()";
}
elseif ($filter === 'free') {
    $sql .= " AND price = 0";
}

$sql .= " ORDER BY event_date ASC";

// Execute query with prepared statement
$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// Page output
echo getHeader('Discover Events');
?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <h1 class="hero-title">Discover <span class="gradient-text">Unforgettable</span> Events</h1>
        <p class="hero-subtitle">Find and book the best events happening around you. From tech conferences to live music — your next great experience awaits.</p>
        <form class="hero-search" action="index.php" method="GET">
            <div class="search-box">
                <input type="text" name="search" placeholder="Search events by name, location..." 
                       value="<?php echo sanitize($search); ?>" class="search-input" id="searchInput">
                <button type="submit" class="btn btn-primary">
                    🔍 Search
                </button>
            </div>
        </form>
    </div>
</section>

<!-- Filter Tabs -->
<section class="filter-section">
    <div class="filter-tabs">
        <a href="index.php?filter=upcoming<?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" 
           class="filter-tab <?php echo $filter === 'upcoming' ? 'active' : ''; ?>">📅 Upcoming</a>
        <a href="index.php?filter=all<?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" 
           class="filter-tab <?php echo $filter === 'all' ? 'active' : ''; ?>">🌐 All Events</a>
        <a href="index.php?filter=free<?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" 
           class="filter-tab <?php echo $filter === 'free' ? 'active' : ''; ?>">🆓 Free Events</a>
    </div>
</section>

<!-- Events Grid -->
<section class="events-section">
    <h2 class="section-title">
        <?php
if (!empty($search)) {
    echo 'Search Results for "' . sanitize($search) . '"';
}
else {
    echo $filter === 'upcoming' ? 'Upcoming Events' : ($filter === 'free' ? 'Free Events' : 'All Events');
}
?>
    </h2>

    <?php if ($result->num_rows > 0): ?>
    <div class="events-grid">
        <?php while ($event = $result->fetch_assoc()): ?>
        <div class="event-card" data-aos="fade-up">
            <div class="event-card-image">
                <div class="event-date-badge">
                    <span class="badge-month"><?php echo formatDate($event['event_date'], 'M'); ?></span>
                    <span class="badge-day"><?php echo formatDate($event['event_date'], 'd'); ?></span>
                </div>
                <?php if ($event['price'] == 0): ?>
                    <span class="event-badge free">FREE</span>
                <?php
        endif; ?>
                <div class="event-card-overlay"></div>
            </div>
            <div class="event-card-body">
                <h3 class="event-card-title"><?php echo sanitize($event['title']); ?></h3>
                <p class="event-card-desc"><?php echo sanitize(substr($event['description'], 0, 120)) . '...'; ?></p>
                <div class="event-card-meta">
                    <span class="meta-item">📍 <?php echo sanitize($event['location']); ?></span>
                    <span class="meta-item">🕐 <?php echo formatDateTime($event['event_date'], 'h:i A'); ?></span>
                </div>
                <div class="event-card-footer">
                    <div class="event-price">
                        <?php echo $event['price'] > 0 ? formatPrice($event['price']) : 'Free'; ?>
                    </div>
                    <div class="event-seats">
                        <span class="seats-count <?php echo $event['available_seats'] < 10 ? 'low' : ''; ?>">
                            <?php echo $event['available_seats']; ?> seats left
                        </span>
                    </div>
                    <a href="event.php?id=<?php echo $event['id']; ?>" class="btn btn-primary btn-sm">View Details →</a>
                </div>
            </div>
        </div>
        <?php
    endwhile; ?>
    </div>
    <?php
else: ?>
    <div class="empty-state">
        <div class="empty-icon">🎭</div>
        <h3>No events found</h3>
        <p>Try adjusting your search or filter criteria.</p>
        <a href="index.php" class="btn btn-primary">View All Events</a>
    </div>
    <?php
endif; ?>
</section>

<?php
$stmt->close();
echo getFooter();
?>
