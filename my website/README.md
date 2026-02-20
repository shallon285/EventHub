# EventHub - Static Event Booking System

A complete event booking website built with **HTML, CSS, and JavaScript**.
It uses `localStorage` to simulate a database, so it runs entirely in the browser without any backend setup.

---

## 🚀 How to Run

1.  **Open the Folder**: Navigate to `d:\my website` (or `C:\xampp\htdocs\my website`).
2.  **Launch**: Double-click **`index.html`**.
3.  That's it!

*(No PHP, MySQL, or XAMPP setup required anymore, though you can still host it on XAMPP if you like.)*

---

## 🔑 Test Credentials

The database is pre-filled with sample users. You can log in immediately:

| Role | Email | Password |
|---|---|---|
| **Admin** | `admin@eventbooking.com` | `password123` |
| **User** | `john@example.com` | `password123` |

---

## 🛠️ Tech Stack & Features

-   **Frontend**: HTML5, CSS3 (Modern, Flexbox/Grid), JavaScript (ES6+)
-   **"Database"**: Browser `localStorage` (Persistent across refreshes)
-   **Features**:
    -   Secure-like Authentication (Login/Register/Logout)
    -   Event Management (Admin can Create/Edit/Delete)
    -   Ticket Booking System (Real-time seat updates)
    -   Search & Filter
    -   Responsive Design (Mobile/Desktop)

---

## 📁 Project Structure

```
my website/
├── assets/
│   ├── css/
│   │   └── style.css       # Styles
│   └── js/
│       ├── db.js           # Mock Database Logic
│       ├── auth.js         # Auth & Session Logic
│       └── main.js         # UI Logic
├── admin/                  # Admin Panel
│   ├── index.html
│   ├── add-event.html
│   └── ...
├── index.html              # Homepage
├── dashboard.html          # User Bookings
├── event.html              # Event Details
└── ...
```

---

## ⚠️ Note
Since this version uses `localStorage`, data is stored in **your specific browser**. If you open the site in a different browser (e.g., Chrome vs. Edge), you won't see the same data. Clearing your browser cache will reset the data.
