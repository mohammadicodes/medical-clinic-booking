# Medical Clinic Booking (MCB)

A WordPress plugin designed to streamline appointment scheduling and patient management for medical clinics and healthcare practices.

## 🎯 Overview

**Medical Clinic Booking** is a custom WordPress plugin that provides a complete booking system for clinics. It allows patients to schedule appointments online while giving clinic staff an intuitive backend to manage schedules, doctors, and patient information.

## ✨ Key Features (Inferred from Structure)

*   **Appointment Booking:** Provides a front-end interface (via `templates/`) for patients to book appointments.
*   **Clinic Management:** Core logic (in `includes/`) for managing doctors, services, schedules, and availability.
*   **Customizable Templates:** Includes template files for seamless integration with various WordPress themes.
*   **WordPress Native:** Built as a standard plugin (`.php` main file + folders) for easy installation and compatibility.

## 📂 Plugin Structure

The plugin is organized logically to separate concerns:

*   `medical-clinic-booking.php` – The main plugin file, containing the header and core initialization.
*   `assets/` – Contains CSS, JavaScript, and image files for the plugin's styling and functionality.
*   `includes/` – Houses the core PHP classes and functions for the booking logic, database interactions, and custom post types.
*   `templates/` – Holds front-end template files for displaying booking forms and schedules on the website.

## 🛠️ Tech Stack

*   **Platform:** WordPress
*   **Language:** PHP
*   **Front-end:** Likely uses HTML, CSS, and JavaScript (found in `assets/`).

## 🚀 Installation & Usage

1.  Download the repository as a ZIP file.
2.  In your WordPress admin dashboard, go to **Plugins > Add New > Upload Plugin**.
3.  Upload the ZIP file and activate the plugin.
4.  Configure the plugin settings (likely found under a new menu in the admin dashboard) to set up doctors, services, and booking forms.

## 📋 Requirements

*   A WordPress installation (version 5.0 or higher recommended).
*   A PHP version compatible with your WordPress installation.
