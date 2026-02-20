/**
 * EventHub - Mock Database Logic (Client-Side)
 * 
 * Simulates a MySQL database using localStorage.
 * Handles Users, Events, and Bookings.
 */

const DB_KEY = 'eventhub_db';

// Initial Seed Data (if DB is empty)
// Image Helper
function getImageForEvent(title, desc) {
    const text = (title + ' ' + desc).toLowerCase();
    if (text.includes('tech') || text.includes('code') || text.includes('digital') || text.includes('hack') || text.includes('ai ')) return 'tech.svg';
    if (text.includes('music') || text.includes('jazz') || text.includes('concert') || text.includes('live') || text.includes('band')) return 'music.svg';
    if (text.includes('business') || text.includes('startup') || text.includes('pitch') || text.includes('entrepreneur')) return 'business.svg';
    if (text.includes('art') || text.includes('exhibition') || text.includes('gallery') || text.includes('design')) return 'art.svg';
    if (text.includes('food') || text.includes('cook') || text.includes('dining') || text.includes('chef')) return 'food.svg';
    if (text.includes('sport') || text.includes('run') || text.includes('marathon') || text.includes('yoga')) return 'sports.svg';
    return 'default-event.svg';
}

// Initial Seed Data (if DB is empty)
const SEED_DATA = {
    users: [
        { id: 1, name: 'Admin User', email: 'admin@eventbooking.com', password: 'password123', role: 'admin', created_at: new Date().toISOString() },
        { id: 2, name: 'John Doe', email: 'john@example.com', password: 'password123', role: 'user', created_at: new Date().toISOString() },
        { id: 3, name: 'Jane Smith', email: 'jane@example.com', password: 'password123', role: 'user', created_at: new Date().toISOString() }
    ],
    events: [
        {
            id: 1,
            title: 'Tech Innovation Summit 2026',
            description: 'Join industry leaders and innovators at the premier technology conference of the year. Explore cutting-edge advancements in AI, blockchain, IoT, and cloud computing.',
            event_date: '2026-04-15T09:00:00',
            location: 'Kigali Convention Centre, Kigali',
            price: 75.00,
            total_seats: 500,
            available_seats: 485,
            image: 'tech.svg',
            created_at: new Date().toISOString()
        },
        {
            id: 2,
            title: 'Live Jazz Night',
            description: 'An unforgettable evening of smooth jazz performances by world-renowned musicians. Enjoy a curated selection of classic and contemporary jazz in an intimate setting.',
            event_date: '2026-03-20T19:00:00',
            location: 'Blue Note Lounge, Kigali',
            price: 35.00,
            total_seats: 150,
            available_seats: 142,
            image: 'music.svg',
            created_at: new Date().toISOString()
        },
        {
            id: 3,
            title: 'Marathon for Charity',
            description: 'Run for a cause! Participate in our annual charity marathon supporting education for underprivileged children. Categories include 5K, 10K, half-marathon, and full marathon.',
            event_date: '2026-05-10T06:00:00',
            location: 'Amahoro National Stadium, Kigali',
            price: 15.00,
            total_seats: 2000,
            available_seats: 1950,
            image: 'sports.svg',
            created_at: new Date().toISOString()
        },
        {
            id: 4,
            title: 'Digital Art Exhibition',
            description: 'Discover the intersection of art and technology at this immersive exhibition featuring digital installations, VR experiences, and NFT galleries from artists around the globe.',
            event_date: '2026-06-01T10:00:00',
            location: 'Inema Arts Center, Kigali',
            price: 20.00,
            total_seats: 300,
            available_seats: 290,
            image: 'art.svg',
            created_at: new Date().toISOString()
        },
        {
            id: 5,
            title: 'Startup Pitch Competition',
            description: 'Watch 20 of the most promising startups pitch their ideas to a panel of investors and industry experts. Great networking opportunity for entrepreneurs.',
            event_date: '2026-04-28T14:00:00',
            location: 'Norrsken House, Kigali',
            price: 0.00,
            total_seats: 200,
            available_seats: 180,
            image: 'business.svg',
            created_at: new Date().toISOString()
        },
        {
            id: 6,
            title: 'Cooking Masterclass: African Fusion',
            description: 'Learn to create stunning African-fusion dishes from celebrity chef Amara Osei. Hands-on session covering modern techniques with traditional African flavors.',
            event_date: '2026-03-30T11:00:00',
            location: 'Marriott Hotel, Kigali',
            price: 50.00,
            total_seats: 40,
            available_seats: 35,
            image: 'food.svg',
            created_at: new Date().toISOString()
        }
    ],
    bookings: [
        { id: 1, user_id: 2, event_id: 1, num_tickets: 3, total_price: 225.00, booking_ref: 'BK-20260219-X7K2', status: 'confirmed', created_at: new Date().toISOString() },
        { id: 2, user_id: 2, event_id: 2, num_tickets: 2, total_price: 70.00, booking_ref: 'BK-20260219-M4P9', status: 'confirmed', created_at: new Date().toISOString() },
        { id: 3, user_id: 3, event_id: 1, num_tickets: 2, total_price: 150.00, booking_ref: 'BK-20260219-R1T5', status: 'confirmed', created_at: new Date().toISOString() }
    ]
};

const db = {
    // Initialize DB
    init() {
        if (!localStorage.getItem(DB_KEY)) {
            localStorage.setItem(DB_KEY, JSON.stringify(SEED_DATA));
            console.log('Database seeded successfully.');
        } else {
            // Migration: smart update images based on content
            const data = JSON.parse(localStorage.getItem(DB_KEY));
            let changed = false;
            if (data.events) {
                data.events.forEach(e => {
                    // Only update if it's using the generic default, or the old default
                    if (e.image === 'default-event.svg' || e.image === 'default-event.jpg') {
                        e.image = getImageForEvent(e.title, e.description || '');
                        changed = true;
                    }
                });
            }
            if (changed) {
                localStorage.setItem(DB_KEY, JSON.stringify(data));
                console.log('Migrated images to categories.');
            }
        }
    },

    // Get all data
    getData() {
        this.init();
        return JSON.parse(localStorage.getItem(DB_KEY));
    },

    // Save all data
    saveData(data) {
        localStorage.setItem(DB_KEY, JSON.stringify(data));
    },

    // --- EVENTS ---
    getEvents() {
        return this.getData().events.sort((a, b) => new Date(a.event_date) - new Date(b.event_date));
    },

    getEventById(id) {
        return this.getData().events.find(e => e.id === Number(id));
    },

    createEvent(eventData) {
        const data = this.getData();
        const newEvent = {
            id: Date.now(), // simple unique ID
            ...eventData,
            image: eventData.image === 'default-event.svg' ? getImageForEvent(eventData.title, eventData.description) : eventData.image,
            available_seats: eventData.total_seats,
            created_at: new Date().toISOString()
        };
        data.events.push(newEvent);
        this.saveData(data);
        return newEvent;
    },

    updateEvent(id, updates) {
        const data = this.getData();
        const index = data.events.findIndex(e => e.id === Number(id));
        if (index !== -1) {
            // Need to handle seat logic carefully if total_seats changes
            // For simplicity, we just update allowed fields
            data.events[index] = { ...data.events[index], ...updates };
            // Ensure available seats integrity
            const booked = data.bookings
                .filter(b => b.event_id === Number(id) && b.status === 'confirmed')
                .reduce((sum, b) => sum + b.num_tickets, 0);

            data.events[index].available_seats = data.events[index].total_seats - booked;

            this.saveData(data);
            return true;
        }
        return false;
    },

    deleteEvent(id) {
        const data = this.getData();
        const index = data.events.findIndex(e => e.id === Number(id));
        if (index !== -1) {
            // Cascade delete bookings
            data.bookings = data.bookings.filter(b => b.event_id !== Number(id));
            data.events.splice(index, 1);
            this.saveData(data);
            return true;
        }
        return false;
    },

    // --- USERS ---
    getUsers() {
        return this.getData().users;
    },

    findUserByEmail(email) {
        return this.getData().users.find(u => u.email === email);
    },

    createUser(userData) {
        const data = this.getData();
        if (this.findUserByEmail(userData.email)) {
            throw new Error('Email already exists');
        }
        const newUser = {
            id: Date.now(),
            ...userData,
            role: 'user', // default role
            created_at: new Date().toISOString()
        };
        data.users.push(newUser);
        this.saveData(data);
        return newUser;
    },

    // --- BOOKINGS ---
    createBooking(bookingData) {
        const data = this.getData();
        const eventIndex = data.events.findIndex(e => e.id === Number(bookingData.event_id));

        if (eventIndex === -1) throw new Error('Event not found');

        const event = data.events[eventIndex];
        if (event.available_seats < bookingData.num_tickets) {
            throw new Error('Not enough seats available');
        }

        // Reduce seats
        event.available_seats -= bookingData.num_tickets;

        const newBooking = {
            id: Date.now(),
            user_id: bookingData.user_id,
            event_id: Number(bookingData.event_id),
            num_tickets: Number(bookingData.num_tickets),
            total_price: Number(bookingData.total_price),
            booking_ref: 'BK-' + Date.now().toString().slice(-8) + '-' + Math.random().toString(36).substr(2, 4).toUpperCase(),
            status: 'confirmed',
            created_at: new Date().toISOString()
        };

        data.bookings.push(newBooking);
        this.saveData(data);
        return newBooking;
    },

    getUserBookings(userId) {
        const data = this.getData();
        return data.bookings
            .filter(b => b.user_id === Number(userId))
            .map(b => {
                const event = data.events.find(e => e.id === b.event_id);
                return { ...b, event_title: event ? event.title : 'Unknown Event', event_date: event ? event.event_date : null, location: event ? event.location : null };
            })
            .sort((a, b) => new Date(b.created_at) - new Date(a.created_at));
    },

    getAllBookings() {
        const data = this.getData();
        return data.bookings.map(b => {
            const user = data.users.find(u => u.id === b.user_id);
            const event = data.events.find(e => e.id === b.event_id);
            return {
                ...b,
                user_name: user ? user.name : 'Unknown User',
                user_email: user ? user.email : 'Unknown Email',
                event_title: event ? event.title : 'Unknown Event',
                event_date: event ? event.event_date : null
            };
        }).sort((a, b) => new Date(b.created_at) - new Date(a.created_at));
    },

    getStats() {
        const data = this.getData();
        return {
            events: data.events.length,
            bookings: data.bookings.length,
            users: data.users.filter(u => u.role === 'user').length,
            revenue: data.bookings.reduce((sum, b) => sum + b.total_price, 0)
        };
    }
};

// Initialize on load
db.init();
