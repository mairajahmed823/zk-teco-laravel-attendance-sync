# ZK Teco Attendance Sync (Laravel)

This project connects a ZK Teco attendance machine to a Laravel application to fetch real-time attendance logs and store them in a MySQL database.

### 📌 Project Overview
The system establishes a connection with the ZK Teco device via IP/Port, retrieves attendance data, and performs a sync check to avoid duplicate entries in the database.

### ✨ Features
*   **Real-time Connection:** Connects directly to the device using `ZKTeco-PHP` library.
*   **Smart Sync:** Automatically detects new logs based on the timestamp to prevent data duplication.
*   **Database Management:** Stores employee code, attendance date/time, and device location.
*   **User Interface:** A simple dashboard to view logs and trigger a sync with one click.

### 🛠️ Tech Stack
*   **Backend:** PHP (Laravel)
*   **Database:** MySQL
*   **Frontend:** Bootstrap 5
*   **Integration:** `codinglibs/zkteco-php`

### ⚙️ Installation

1.  **Clone the repository:**
    ```bash
    git clone [https://github.com/mairajahmed823/zk-teco-attendance-sync.git](https://github.com/mairajahmed823/zk-teco-attendance-sync.git)
    ```
2.  **Install PHP library:**
    Run this in your terminal:
    ```bash
    composer require codinglibs/zkteco-php
    ```
3.  **Database Setup:**
    Create a table `tbl_attendance_logs` in your MySQL database with these columns:
    *   `id` (Primary Key)
    *   `emp_code`
    *   `date_time`
    *   `attendance_date`
    *   `location_id`
    *   `created_at`

4.  **Configure:** 
    Update the `$ip` and `$port` in your `AttendanceController.php` according to your device settings.

### 👨‍💻 My Role
I developed this integration independently. I handled the hardware connectivity, implemented the data syncing logic to ensure no duplicate logs are inserted, and created the frontend display for log management.
