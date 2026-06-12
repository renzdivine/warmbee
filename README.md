```markdown
# WarmBee - Smart Medication Management System

A web-based Smart Medication Management System developed using PHP and MySQL.
This system connects family caregivers with elderly users to manage medication schedules, appointments, emergency alerts, and daily wellness through an intuitive and accessible interface.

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
- Web Browser (Chrome, Firefox, Safari)
- Internet Connection

## Steps to Access

1. Open your browser and go to:

```plaintext
https://warmbee.bsit2a.com
```

2. Register a new account or use the demo credentials below.

---

# Usage

## Demo Accounts

### Caregiver Account

Email: elisha.hayag@gmail.com
Password: password123

### Elder Accounts

| Name | Email | PIN |
|------|-------|-----|
| Ia Kassandra Bañares | iakassandra.banares@gmail.com | 1234 |
| Cham Dela Cruz | cham.delacruz@gmail.com | 1234 |

## How to Use

1. Login using a caregiver or elder account.
2. Navigate using the sidebar menu.
3. Caregivers can manage medicines, set schedules, send messages, and monitor alerts.
4. Elders receive alarms with voice reminders, confirm doses, and trigger SOS alerts.
5. Caregivers link to elders using the elder's pairing code (requires elder approval).
6. Logout after using the system.

---

# Features

## Authentication & Security
- Email verification on registration and password reset
- Two-factor authentication (2FA) for caregivers via Google Authenticator
- Rate limiting — account lockout after 5 failed login attempts
- CSRF protection on all form submissions
- Password hashing with bcrypt
- Elder-side link approval (caregivers must be accepted before gaining access)

## Caregiver Features
- Dashboard with real-time elder stats (taken/missed/consistency)
- Medicine management (add, edit, delete with photo, notes, stock tracking)
- Medication scheduling (time, days of week, active/inactive)
- Appointment management with automated reminders (1 day and 1 hour before)
- Affirmation messaging (real-time delivery to elder)
- Calendar view with color-coded dose history
- Notifications (missed doses, SOS alerts, low stock, thank-you responses, missed appointments)
- Multi-elder management with elder selector
- Dark mode and accessibility settings

## Elder Features
- Smart medicine alarms with audio and text-to-speech voice reminders
- Take, snooze, or skip dose with reason logging
- Emergency SOS with GPS location sharing and 5-second countdown
- Real-time message popups from caregivers with TTS
- Appointment attendance confirmation (Did you attend?)
- Honey Drops reward system (+10 per dose taken)
- Calendar view with dose history
- Notifications (missed doses, low stock, appointments, messages)
- Connect code and QR code for caregiver linking
- Dark mode, high contrast, adjustable font sizes

## Self-Managed Elder Mode
- Full CRUD access to medicines and appointments
- No caregiver required
- SOS, messages, and location sharing hidden
- Alarms and TTS still active

## General
- Responsive design (desktop and mobile)
- Smooth page transitions (fade-up animation)
- Mobile card layout for medicines
- Real-time polling (messages every 10s, notifications every 10s)
- Emergency contacts management

---

# Screenshots



---

# Folder Structure

```plaintext
BSIT2A_WarmBee/
│── app/
│   │── controllers/
│   │── models/
│   │── views/
│       │── auth/
│       │── elder/
│       │── manager/
│       │── partials/
│── config/
│── database/
│── public/
│   │── assets/
│       │── css/
│       │── images/
│       │── js/
│       │── sounds/
│── vendor/
│── .htaccess
│── composer.json
│── README.md
```

---

# Developers
- Elisha Jessel P. Hayag
- Ia Kassandra P. Bañares
- Jhon Erich Dela Cruz
- BSIT 2A

---

# License

This project is for educational purposes only.
```