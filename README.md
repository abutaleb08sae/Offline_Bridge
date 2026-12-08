# 🌐 OfflineBridge — Master Control Panel

[![PHP Version](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![Laravel Framework](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![Network Environment](https://img.shields.io/badge/Network-Air--Gapped%20%2F%20LAN-0ea5e9?style=for-the-badge&logo=cisco&logoColor=white)](#)
[![Zero External Dependencies](https://img.shields.io/badge/Dependencies-100%25%20Offline-10b981?style=for-the-badge)](#)
[![License](https://img.shields.io/badge/License-MIT-blue?style=for-the-badge)](LICENSE)

> **OfflineBridge** is an all-in-one Master Control Panel engineered specifically for **air-gapped computer labs**, isolated academic intranets, and local subnet environments. It provides real-time client workstation tracking, application deployment feasibility assessment, local file and assignment sharing, and complete lab administration without relying on WAN or external internet connectivity.

---

## 📌 Table of Contents

- [Overview & Problem Statement](#-overview--problem-statement)
- [Key Features](#-key-features)
- [Application Compatibility & Feasibility Matrix](#-application-compatibility--feasibility-matrix)
- [System Architecture](#-system-architecture)
- [Tech Stack](#-tech-stack)
- [Installation & Quick Start](#-installation--quick-start)
- [Available Modules & Routes](#-available-modules--routes)
- [Directory Structure](#-directory-structure)
- [Configuration & Network Setup](#-configuration--network-setup)
- [License](#-license)

---

## 💡 Overview & Problem Statement

University computer labs and institutional testing environments frequently operate on **air-gapped or restricted LAN networks** to ensure security, prevent academic dishonesty, or compensate for unstable internet access. However, traditional management tools require cloud connections, external CDNs, or remote license servers.

**OfflineBridge** bridges this gap by acting as a self-hosted Master Node on the local subnet:
- **100% Offline-First**: No external CDN links, no cloud telemetry, and no remote asset loading.
- **Master Controller Hub**: Instructors and lab administrators monitor and distribute resources across all student workstations from a single unified interface.
- **Application Compatibility Intelligence**: Built-in test matrix and diagnostics for running complex engineering and networking tools (such as Cisco Packet Tracer, Wireshark, and offline code runners) inside an air-gapped LAN.

---

## 🚀 Key Features

### 🖥️ Master Dashboard & Telemetry
- Real-time LAN status indicators (Subnet status, Air-gap enforcement, DB synchronization).
- At-a-glance telemetry: Active workstations, registered students/instructors, lab storage consumption, and CPU/RAM load metrics.
- Built-in Dark / Light theme toggle with local state persistence (`localStorage`).

### 💻 Client Workstation Management
- Discovers and tracks connected lab workstations across the subnet (`192.168.1.0/24`).
- Monitors IP, MAC address, active student user session, and currently launched application per terminal.
- Live workstation status indicators (`Online`, `Idle`, `Offline`).

### 📦 Applications & Feasibility Engine
- Central software catalog for lab applications (Cisco Packet Tracer, Wireshark, Local Programming Judge).
- Detailed offline compatibility analysis identifying which sub-features pass, fail, or require local workarounds when disconnected from WAN.

### 👥 User & Role Access Control
- Manages student, instructor, and lab administrator credentials.
- Role-based permissions preventing unauthorized modifications during lab sessions.

### 📁 Local File & Assignment Distribution
- Offline distribution hub for lab sheets, manual PDFs, sample topologies (`.pkt` / `.pka`), and packet captures (`.pcapng`).
- Secure local submission inbox for student assignments.

### 📜 Real-Time Audit & Activity Logs
- Comprehensive logging of workstation connections, file transfers, and system events.
- Filterable event history for lab session tracking.

### 💾 Backup & Disaster Recovery
- Local snapshot creation and restoration for lab configurations and user submissions.
- Air-gapped database backups without cloud reliance.

---

## 🔬 Application Compatibility & Feasibility Matrix

One of OfflineBridge's core features is diagnosing and documenting offline compatibility for essential engineering software. Below is the test matrix for **Cisco Packet Tracer**:

| Feature / Subsystem | Internet Required? | LAN Subnet Required? | Test Result | Compatibility Note |
| :--- | :---: | :---: | :---: | :--- |
| **Topology Creation & Editing** | ❌ No | ❌ No | `PASS` | Routers, switches, PCs, and cabling work 100% offline. |
| **Device Configuration (CLI/GUI)** | ❌ No | ❌ No | `PASS` | Static IP, subnetting, VLANs, and routing protocols execute locally. |
| **Packet Simulation & Inspection** | ❌ No | ❌ No | `PASS` | ICMP/PDU step-by-step visual packet animation runs completely in RAM. |
| **Save & Load (.pkt / .pka)** | ❌ No | ❌ No | `PASS` | Local filesystem read/write for lab files is fully supported. |
| **Multiuser Peer-to-Peer over LAN** | ❌ No | ✔️ Yes | `PASS` | Direct TCP socket communication between student PCs across subnet. |
| **Online Account Authentication** | ✔️ Yes | ❌ No | `FAIL` | Cisco NetAcad login fails without WAN; bypass with Guest mode or local patch. |
| **Cloud Assessment & Grade Sync** | ✔️ Yes | ❌ No | `FAIL` | Cloud grading servers unreachable; submissions managed via OfflineBridge. |

---

## 🏗️ System Architecture

```mermaid
graph TB
    subgraph Isolated_Lab_LAN ["Air-Gapped Lab Subnet (192.168.1.0/24)"]
        MasterPC["🖥️ Master PC (OfflineBridge Controller)<br/>IP: 192.168.1.1:8000<br/>Laravel + MySQL + Local CSS"]
        
        Switch["🔀 Lab Gigabit Switch / AP"]
        
        PC1["💻 Lab PC 01<br/>Student Terminal"]
        PC2["💻 Lab PC 02<br/>Student Terminal"]
        PC3["💻 Lab PC 03<br/>Student Terminal"]
        PCN["💻 Lab PC N...<br/>Student Terminal"]
    end

    MasterPC <--> Switch
    Switch <--> PC1
    Switch <--> PC2
    Switch <--> PC3
    Switch <--> PCN

    style MasterPC fill:#1e293b,stroke:#0ea5e9,stroke-width:2px,color:#fff
    style Switch fill:#334155,stroke:#94a3b8,stroke-width:1px,color:#fff
    style Isolated_Lab_LAN fill:#0f172a,stroke:#3b82f6,stroke-width:2px,color:#93c5fd
```

---

## 🛠️ Tech Stack

- **Backend**: [PHP 8.2+](https://www.php.net/) with [Laravel 12.x](https://laravel.com)
- **Database**: [MySQL](https://www.mysql.com/) (local server; SQLite remains available for testing)
- **Frontend**: Blade Templating + **Zero-Dependency Vanilla CSS** (`public/css/app.css`)
  - No external CDNs or Google Fonts dependencies (guarantees instantaneous rendering on networks with no internet)
  - Native SVG iconography
  - Responsive CSS Grid and Flexbox layouts
- **Deployment**: Local PHP CLI server (`php artisan serve`) or Apache / Nginx on Master PC

---

## ⚡ Installation & Quick Start

### Prerequisites
- **PHP** >= 8.2 (with `pdo_mysql`, `mbstring`, `openssl`, `curl`, and `gd` extensions enabled; GD must include WebP support for WebP uploads)
- **MySQL** 8.0+ or MariaDB, running locally or on your LAN
- **Composer** (v2.x)
- **Git**

### Step-by-Step Setup

1. **Clone the Repository**:
   ```bash
   git clone https://github.com/abutaleb08sae/Offline_Bridge.git
   cd Offline_Bridge
   ```

2. **Install PHP Dependencies**:
   ```bash
   composer install
   ```

3. **Configure Environment File**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Create the MySQL database**:
   Start MySQL (for example, in XAMPP), then create a database named `offline_bridge` using phpMyAdmin or the MySQL command line:
   ```bash
   mysql -u root -p -e "CREATE DATABASE offline_bridge CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   ```
   Update `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env` if your MySQL settings differ from the defaults.

5. **Initialize the database**:
   ```bash
   php artisan migrate
   ```

6. **Start the Master Controller Server**:
   On Windows, run the included PowerShell launcher from the repository root. It shows detected workstation-accessible IPv4 addresses and starts Laravel on all network interfaces. It does not modify firewall rules:
   ```powershell
   .\deploy\start-master-server.ps1 -Port 8000
   ```

   Or start the server directly:
   ```bash
   # Bind to the LAN interfaces so other workstations can access it:
   php artisan serve --host=0.0.0.0 --port=8000
   ```
   Allow inbound TCP port 8000 on the Master PC's private-network firewall profile if required. Do not expose the development server to the public internet.

7. **Access OfflineBridge**:
   - On the Master PC: `http://127.0.0.1:8000`
   - On Student Workstations: `http://<MASTER_PC_LAN_IP>:8000` (e.g., `http://192.168.1.1:8000`)
   - Student devices need only a browser and LAN access; the app's frontend assets are served by the Master PC. Install PHP dependencies and initialize the Master PC before disconnecting it from the internet.

---

## 🧭 Available Modules & Routes

| Route | Name | Description |
| :--- | :--- | :--- |
| `/` | `dashboard` | Master Dashboard Overview with live telemetry and system health. |
| `/clients` | `clients.index` | Connected Workstation monitoring (IPs, MACs, active apps). |
| `/applications` | `applications.index` | Software catalog and offline feasibility compatibility reports. |
| `/users` | `users.index` | User management (Administrators, Instructors, Students). |
| `/files` | `files.index` | Local lab material distribution and assignment collection. |
| `/activities` | `activities.index` | Real-time session monitoring and audit log entries. |
| `/logs` | `logs.index` | System diagnostic logs and connection events. |
| `/settings` | `settings.index` | Subnet configuration, air-gap toggles, and system preferences. |
| `/backup` | `backup.index` | Local snapshot generation and database restoration. |
| `/judge` | `judge.index` | Offline C++17 and Python 3 programming problems. |

### Local Judge Setup

The web application does not execute submitted code on the Master PC. To enable judging, configure a trusted Windows VM runner executable in `JUDGE_VM_RUNNER`. The executable must receive one JSON request from standard input when invoked with `--json-stdin`, run the submission in a disposable isolated Windows VM, and write one JSON response to standard output. The runner protocol version is `1`; requests include the language, source, resource limits, and test cases. Responses must include `protocol_version: 1`, a supported `verdict`, and optional string `details`. Until a valid runner is configured, submissions are saved as **Runner Unavailable** without execution.

Student browsers use the Master PC for all application assets and do not need internet access. Optional imports from online problem sites and Gemini-based parsing require internet access and any required API key on the Master PC; in a fully isolated lab, upload local resources or create problems manually. Local judging uses the configured VM runner.

The browser tab policy detects additional OfflineBridge tabs in the same browser profile and intercepted new-tab links or shortcuts. A web page cannot tell whether the student switched to VS Code, another desktop application, or a different browser such as Chrome or Firefox; detecting or preventing that requires managed browser extensions or OS-level kiosk/client software.

```powershell
php artisan migrate
```

Configure the helper with an absolute local path in the Master PC's `.env` file:

```ini
JUDGE_VM_RUNNER="C:\OfflineBridge\judge-vm-runner.exe"
```

The VM runner is an administrator-installed trust boundary and must enforce network isolation, disposable state, CPU/memory/time limits, and restricted access to host data. The application caps configured problem limits at 10 seconds and 512 MB and validates the runner's response. Student PCs need only access the local OfflineBridge URL.

### Judge Administrator Access

Judge problem creation and submission/code review require an authenticated account with the `admin` role. New registered accounts default to the `user` role. Set a unique administrator password in the Master PC's uncommitted `.env` file before seeding:

```ini
ADMIN_EMAIL=admin@gmail.com
ADMIN_PASSWORD=choose-a-unique-password-of-at-least-12-characters
```

Then run `php artisan db:seed --class=UserSeeder`. The seeder creates the administrator once and will not reset that password on subsequent runs. Do not use a shared/predictable demo password in a deployed lab. To promote another account, use `php artisan tinker`:

```php
$user = \App\Models\User::where('email', 'admin@example.local')->firstOrFail();
$user->forceFill(['role' => 'admin'])->save();
```

Administrators sign in at `/login`. Keep administrator credentials private; role changes must only be made by a trusted operator.

---

## 📂 Directory Structure

```plaintext
Offline_Bridge/
├── app/
│   ├── Http/Controllers/
│   │   └── NavigationController.php   # Handles navigation and view rendering
│   └── Services/
│       └── MockDataService.php        # Telemetry, clients, and feasibility datasets
├── database/
│   └── migrations/                    # Database schema migrations
├── public/
│   ├── css/
│   │   └── app.css                    # Complete standalone CSS (No CDN required)
│   └── index.php                      # Application entrypoint
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php          # Main layout with sidebar & theme script
│       ├── dashboard.blade.php        # Master overview page
│       └── pages/                     # Individual module views
│           ├── activities.blade.php
│           ├── applications.blade.php
│           ├── backup.blade.php
│           ├── clients.blade.php
│           ├── files.blade.php
│           ├── logs.blade.php
│           ├── settings.blade.php
│           └── users.blade.php
├── routes/
│   └── web.php                        # Master web route definitions
└── .env                               # Environment & database configuration
```

---

## 🔒 Configuration & Network Setup

### Binding to Local Subnet
To allow student workstations in the lab to access the Master Control Panel, ensure your Master PC firewall permits inbound traffic on port `8000` (or `80`), and run:
```bash
php artisan serve --host=0.0.0.0 --port=8000
```

### Offline Operation
Set deployment-safe values in `.env` on the Master PC. The following keeps sessions, cache, and queued work local without requiring a separate service or additional database tables:
```ini
APP_ENV=local
APP_DEBUG=false
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=offline_bridge
DB_USERNAME=root
DB_PASSWORD=
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

---

## 📄 License

This project is open-source software licensed under the [MIT License](LICENSE).
