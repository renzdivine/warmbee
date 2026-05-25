# WarmBee

A dual-interface mobile health companion developed using PHP and MySQL.  
This system addresses the growing challenge of remote eldercare by pairing an elder-accessible interface with a caregiver dashboard — keeping families connected, informed, and prepared.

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
5. Create a database named:

```plaintext
warmbee_db
```

6. Open your browser and type this URL to automatically populate the database tables with demo data:

```plaintext
http://localhost/BSIT2A_WarmBee/public/seed_demo.php
```

7. Open your browser and type:

```plaintext
http://localhost/BSIT2A_WarmBee
```

---

# Usage

## How to Use

1. Login using a manager account to view the Caregiver Dashboard.
2. Navigate using the menu to manage medication schedules, appointments, and view dose logs.
3. Login using an elder account pairing code and PIN in a separate browser or incognito window.
4. From the elder interface, take scheduled medications and use the SOS button for emergencies.
5. Logout after using the system.

---

# Features
- Dual-Interface System (Elder and Manager)
- Large-Button, Accessibility-First Elder UI
- Medication Reminders and Pill Photo Identification
- Color-Coded Dose Consistency Calendar
- Real-Time Emergency SOS with GPS Location
- Daily Affirmation Messages
- Account Linking via 8-Digit Pairing Code
- Dose Consistency Monitoring and History
- Full PHP Backend with MySQL Database Integration
  

# Folder Structure

```plaintext
BSIT2A_WarmBee/
│── app/
│   │── controllers/
│   │── models/
│   └── views/
│── config/
│   └── Database.php
│── public/
│   │── assets/
│   └── seed_demo.php
│── .htaccess
│── index.php
│── README.md
```

---

# Developers
- HAYAG, ELISHA JESSEL P.
- BAÑARES, IA KASSANDRA P.
- DELA CRUZ, JHON ERICH
- Group: git -p

---

# License

This project is for educational purposes only.
