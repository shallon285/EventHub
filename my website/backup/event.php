<?php
/**
 * Event Details Page
 * 
 * Displays full details for a single event with a ticket booking form.
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

// Validate event ID
$eventId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($eventId <= 0) {
    setFlashMessage('Invalid event.', 'error');
    redirect('index.php');
}

// Fetch event details using prepared statement
$stmt = $conn->prepare("SELECT * FROM events WHERE id = ?");
$stmt->bind_param('i', $eventId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    setFlashMessage('Event not found.', 'error');
    redirect('index.php');
}

$event = $result->fetch_assoc();
$stmt->close();

// Check if event is in the past
$isPast = strtotime($event['event_date']) < time();

echo getHeader(sanitize($event['title']));
?>

<section class="event-detail-section">
    <a href="index.php" class="back-link">← Back to Events</a>
    
    <div class="event-detail-card">
        <div class="event-detail-header">
            <div class="event-detail-image">
                <div class="event-date-badge large">
                    <span class="badge-month"><?php echo formatDate($event['event_date'], 'M'); ?></span>
                    <span class="badge-day"><?php echo formatDate($event['event_date'], 'd'); ?></span>
                    <span class="badge-year"><?php echo formatDate($event['event_date'], 'Y'); ?></span>
                </div>
                <?php if ($isPast): ?>
                    <span class="event-badge past">Past Event</span>
                <?php
elseif ($event['price'] == 0): ?>
                    <span class="event-badge free">FREE</span>
                <?php
endif; ?>
            </div>
        </div>
        
        <div class="event-detail-body">
            <h1 class="event-detail-title"><?php echo sanitize($event['title']); ?></h1>
            
            <div class="event-detail-meta">
                <div class="meta-card">
                    <span class="meta-icon">📅</span>
                    <div>
                        <strong>Date & Time</strong>
                        <p><?php echo formatDateTime($event['event_date']); ?></p>
                    </div>
                </div>
                <div class="meta-card">
                    <span class="meta-icon">📍</span>
                    <div>
                        <strong>Location</strong>
                        <p><?php echo sanitize($event['location']); ?></p>
                    </div>
                </div>
                <div class="meta-card">
                    <span class="meta-icon">💰</span>
                    <div>
                        <strong>Price</strong>
                        <p><?php echo $event['price'] > 0 ? formatPrice($event['price']) . ' per ticket' : 'Free Entry'; ?></p>
                    </div>
                </div>
                <div class="meta-card">
                    <span class="meta-icon">💺</span>
                    <div>
                        <strong>Availability</strong>
                        <p class="<?php echo $event['available_seats'] < 10 ? 'text-danger' : ''; ?>">
                            <?php echo $event['available_seats']; ?> of <?php echo $event['total_seats']; ?> seats available
                        </p>
                    </div>
                </div>
            </div>

            <div class="event-description">
                <h2>About This Event</h2>
                <p><?php echo nl2br(sanitize($event['description'])); ?></p>
            </div>
        </div>

        <!-- Booking Section -->
        <div class="event-detail-sidebar">
            <?php if ($isPast): ?>
                <div class="booking-box disabled">
                    <h3>Event Has Ended</h3>
                    <p>This event took place on <?php echo formatDate($event['event_date']); ?>.</p>
                </div>
            <?php
elseif ($event['available_seats'] <= 0): ?>
                <div class="booking-box disabled">
                    <h3>Sold Out</h3>
                    <p>All tickets for this event have been booked.</p>
                </div>
            <?php
elseif (!isLoggedIn()): ?>
                <div class="booking-box">
                    <h3>Book Your Tickets</h3>
                    <p>Sign in to book tickets for this event.</p>
                    <a href="login.php" class="btn btn-primary btn-block">Sign In to Book</a>
                    <p class="mt-1">New here? <a href="register.php">Create an account</a></p>
                </div>
            <?php
else: ?>
                <div class="booking-box">
                    <h3>Book Your Tickets</h3>
                    <form method="POST" action="book.php" id="bookingForm">
                        <?php echo csrfField(); ?>
                        <input type="hidden" name="event_id" value="<?php echo $event['id']; ?>">
                        
                        <div class="form-group">
                            <label for="num_tickets">Number of Tickets</label>
                            <div class="ticket-selector">
                                <button type="button" class="ticket-btn minus" id="decreaseTickets">−</button>
                                <input type="number" id="num_tickets" name="num_tickets" 
                                       class="form-control ticket-input" 
                                       value="1" min="1" max="<?php echo min($event['available_seats'], 10); ?>" required>
                                <button type="button" class="ticket-btn plus" id="increaseTickets">+</button>
                            </div>
                            <small class="form-hint">Maximum <?php echo min($event['available_seats'], 10); ?> tickets per booking</small>
                        </div>

                        <div class="price-summary">
                            <div class="price-row">
                                <span>Price per ticket</span>
                                <span id="ticketPrice" data-price="<?php echo $event['price']; ?>">
                                    <?php echo formatPrice($event['price']); ?>
                                </span>
                            </div>
                            <div class="price-row total">
                                <span>Total</span>
                                <span id="totalPrice"><?php echo formatPrice($event['price']); ?></span>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block btn-lg">
                            🎫 Book Now
                        </button>
                    </form>
                </div>
            <?php
endif; ?>
        </div>
    </div>
</section>

<?php echo getFooter(); ?>
