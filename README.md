# Daily Work Report System

\<p align="center">
&#x20; \<strong>A Web-Based Employee Work Reporting and Administration Platform\</strong>
\</p>

\<p align="center">   A centralized platform for submitting, reviewing, managing, and exporting daily employee work reports. \</p>

\<p align="center">   \<img src="[https://img.shields.io/badge/PHP-8.3-777BB4?style=for-the-badge&logo=php&logoColor=white](https://img.shields.io/badge/PHP-8.3-777BB4?style=for-the-badge\&logo=php\&logoColor=white)" alt="PHP">   \<img src="[https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white](https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge\&logo=mysql\&logoColor=white)" alt="MySQL">   \<img src="[https://img.shields.io/badge/Frontend-HTML%20%7C%20CSS%20%7C%20JavaScript-E34F26?style=for-the-badge](https://img.shields.io/badge/Frontend-HTML%20%7C%20CSS%20%7C%20JavaScript-E34F26?style=for-the-badge)" alt="Frontend">   \<img src="[https://img.shields.io/badge/Environment-XAMPP-FB7A24?style=for-the-badge](https://img.shields.io/badge/Environment-XAMPP-FB7A24?style=for-the-badge)" alt="XAMPP"> \</p>

---

## Overview

The **Daily Work Report System** is a PHP-based web application designed to simplify employee work reporting and administrative report management.

The application provides a structured way for employees to record their daily activities and enables administrators to review submitted reports, search records, manage attachments, and export report data.

The project focuses on improving reporting organization, accessibility, and administrative efficiency through a user-friendly interface.

## Key Features

### 1. Admin Reports Management

- View submitted employee work reports.
- Access individual report details.
- Search reports using employee names and usernames.
- Filter reports by date range.
- View report submission information.

### 2. Attachment Management

- View attachments associated with reports.
- Preview supported image files.
- Securely download attachments.
- Validate file types using MIME detection.

### 3. Report Export

- Export report records in CSV format.
- Generate Excel (`.xlsx`) reports.
- Include employee details and report information.
- Include attachment counts and filenames in exports.

### 4. User Interface

- Clean and professional application interface.
- Organized administrative report pages.
- Responsive report listing layout.
- Easy navigation between report-related pages.

## Technology Stack

| Technology     | Purpose                             |
| -------------- | ----------------------------------- |
| PHP 8.3        | Server-side application development |
| MySQL          | Database management                 |
| HTML5          | Page structure                      |
| CSS3           | Styling and responsive layouts      |
| JavaScript     | Client-side functionality           |
| PDO            | Database connectivity               |
| Composer       | PHP dependency management           |
| PhpSpreadsheet | Excel report generation             |
| XAMPP          | Local development environment       |

## Project Architecture

The application follows a structured MVC-inspired organization, separating controllers, repositories, services, configuration, and views.

```text
Daily-Work-Report-System/
│
├── database/
│   └── schema.sql
│
├── public/
│   ├── assets/
│   │   ├── css/
│   │   └── js/
│   ├── .htaccess
│   └── index.php
│
├── src/
│   ├── Config/
│   │
│   ├── Controllers/
│   │
│   ├── Repositories/
│   │
│   ├── Services/
│   │
│   └── views/
│       ├── auth/
│       └── ...
│
├── .env.example
├── .gitignore
├── composer.json
└── composer.lock
```

## Installation and Setup

Follow these steps to run the project locally.

### Prerequisites

Make sure you have installed:

- [XAMPP](https://www.apachefriends.org/)
- [PHP](https://www.php.net/)
- [Composer](https://getcomposer.org/)
- [Visual Studio Code](https://code.visualstudio.com/)

### Step 1: Clone the Repository

```bash
git clone https://github.com/keerthingowda2506/Daily-Work-Report-System.git
```

### Step 2: Open the Project Directory

```bash
cd Daily-Work-Report-System
```

Place the project inside your XAMPP `htdocs` directory.

### Step 3: Install Dependencies

Open the project terminal and execute:

```bash
composer install
```

### Step 4: Configure the Database

1. Start Apache and MySQL from the XAMPP Control Panel.
2. Open `http://localhost/phpmyadmin/`.
3. Create the database by importing `database/schema.sql`.

### Step 5: Configure Environment Variables

Create a `.env` file in the project root.

Use `.env.example` as a reference and configure your local database credentials.

Example:

```dotenv
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost/daily-work-report/public

DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=daily_work_report
DB_USERNAME=root
DB_PASSWORD=
```

Update these values if your local MySQL configuration is different.

### Step 6: Run the Application

Ensure Apache and MySQL are running, then open:

```text
http://localhost/daily-work-report/public
```

## My Role and Contribution

**Role: Admin Reports Frontend Developer**

My assigned responsibilities include developing the administrative reporting module.

### Work Completed

- Developed the Admin Reports Listing interface.
- Implemented employee-based search functionality.
- Implemented date-range filtering.
- Developed the Report Details page.
- Implemented report attachment listing.
- Added secure attachment download functionality.
- Implemented image preview support for compatible attachments.
- Developed CSV export functionality.
- Integrated Excel export using PhpSpreadsheet.
- Improved the user interface and responsive layout.

## Security Considerations

The implemented reporting and attachment functionality includes:

- Prepared database statements through PDO.
- Administrator session and role checks.
- MIME type validation for attachments.
- Secure attachment response headers.
- Environment configuration through `.env`.
- Exclusion of local environment secrets from version control.

## Development Status

The assigned Admin Reports module has been implemented.

Integration testing with actual employee-submitted reports and attachments remains important. Other modules are part of the wider project and require coordination and testing with the development team.

## Future Enhancements

Potential improvements include:

- Advanced report analytics and visual dashboards.
- Additional report filtering options.
- Google Sheets integration.
- More detailed administrative reporting.
- Expanded automated testing.

## Repository

**GitHub:**
[https://github.com/keerthingowda2506/Daily-Work-Report-System](https://github.com/keerthingowda2506/Daily-Work-Report-System)

---

\<p align="center">
&#x20; \<strong>Daily Work Report System\</strong>\<br>
&#x20; Built with PHP, MySQL, and modern web technologies.
\</p>
