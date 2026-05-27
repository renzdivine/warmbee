# WarmBee

A medication management web app for elders and their family caregivers developed using PHP and MySQL.

This system helps families take care of their elders by tracking medicine schedules, sending reminders, and providing an emergency SOS feature with GPS location sharing.

---

# Table of Contents
- Installation
- Usage
- Features
- Screenshots
- Folder Structure
- Developers
- License

---

# Installation

## Requirements
- XAMPP
- PHP
- MySQL
- Web Browser

## Steps to Run

1. Download or clone the repository.
2. Copy the project folder into the `htdocs` folder and name it `BSIT2A_WarmBee`.
3. Start Apache and MySQL in XAMPP.
4. Open phpMyAdmin.
5. Create a database named

```plaintext
warmbee_db
```

6. Import the SQL file found in the `database` folder or open this URL to auto populate demo data

```plaintext
http://localhost/BSIT2A_WarmBee/public/seed_demo.php
```

7. Open your browser and go to

```plaintext
http://localhost/BSIT2A_WarmBee/public
```

---

# Usage

## Demo Accounts

See `demo_credentials.md` for full list of test accounts.

## How to Use

1. Open the app and create an account as Caregiver or Elder.
2. As a Caregiver you can add medicines, set schedules, manage appointments, and monitor your elder.
3. As an Elder you can view your medicines, take doses, and use the Emergency SOS button.
4. Link accounts using the pairing code found in the Elder profile page.
5. Both sides share the same data so changes reflect on both accounts.
6. Logout after using the system.

---

# Features
- Two separate interfaces for Elder and Caregiver
- Medicine schedule management with day of week selection
- Medicine alarm with sound and vibration
- Emergency SOS with 10 second countdown and GPS location
- Calendar view with color coded dose history
- Appointment management with reminders
- Notification system for missed doses and low stock
- Dark mode and font size settings
- Profile with QR code for easy account linking
- Responsive design that works on mobile and desktop


# Folder Structure

```plaintext
BSIT2A_WarmBee/
│── app/
│   │── controllers/
│   │── models/
│   └── views/
│── config/
│── database/
│── public/
│   │── assets/
│   │── index.php
│   └── seed_demo.php
│── vendor/
│── composer.json
│── README.md
```

---

# Developers
- HAYAG, ELISHA JESSEL P.
- BAÑARES, IA KASSANDRA P.
- DELA CRUZ, JHON ERICH

---

# License

This project is for educational purposes only.
