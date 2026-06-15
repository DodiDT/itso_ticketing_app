# Internal Ticketing System (ITSO v2)

A comprehensive internal ticketing system built with Laravel 11, designed to manage support tickets from multiple channels (Telegram, WhatsApp, Email, Phone, Web) with real-time notifications, file attachments, and advanced reporting capabilities.

---

## 📋 Table of Contents

- [Overview](#overview)
- [Tech Stack](#tech-stack)
- [Infrastructure](#infrastructure)
- [Project Structure](#project-structure)
- [Database Schema](#database-schema)
- [API Documentation](#api-documentation)
- [Features](#features)
- [Installation & Setup](#installation--setup)
- [Configuration](#configuration)
- [Development](#development)
- [Testing](#testing)
- [Deployment](#deployment)
- [Troubleshooting](#troubleshooting)

---

## 🎯 Overview

ITSO v2 is an internal ticketing system that provides:
- **Multi-channel ticket management** (Telegram, WhatsApp, Email, Phone, Web)
- **Real-time notifications** via Telegram Bot
- **Cloud storage** integration with Cloudinary
- **Role-based access control** (Admin & Agent)
- **Advanced reporting & analytics**
- **RESTful API** for frontend integration
- **Master data management** (Products, Categories, Billers, Transaction Types)

---

## 💻 Tech Stack

### Backend
- **PHP**: 8.2+
- **Framework**: Laravel 11
- **Database**: MySQL 8.0+
- **Authentication**: Laravel Sanctum + Session
- **Queue**: Sync (configurable to Redis/Database)

### Frontend
- **Build Tool**: Vite
- **CSS**: TailwindCSS
- **JavaScript**: Vanilla JS / Alpine.js

### External Services
- **Cloud Storage**: Cloudinary
- **Messaging**: Telegram Bot API
- **CAPTCHA**: Custom implementation

---

## 🏗️ Infrastructure

### Architecture Overview

```
┌─────────────────────────────────────────────────────┐
│                   Client (Browser)                   │
└────────────────┬────────────────────────────────────┘
                 │
                 │ HTTP/HTTPS
                 ▼
┌─────────────────────────────────────────────────────┐
│              Laravel Application (PHP)               │
│  ┌───────────────────────────────────────────────┐  │
│  │            Web Routes / API Routes             │  │
│  └───────────────────┬───────────────────────────┘  │
│                      │                               │
│  ┌───────────────────▼───────────────────────────┐  │
│  │           Controllers / Services               │  │
│  └───────────────────┬───────────────────────────┘  │
│                      │                               │
└──────────┬───────────┴───────────┬───────────────────┘
           │                       │
           ▼                       ▼
┌──────────────────┐    ┌──────────────────────┐
│   MySQL Database │    │   External Services   │
│                  │    │  - Cloudinary         │
│  - Users         │    │  - Telegram Bot       │
│  - Tickets       │    └──────────────────────┘
│  - Notes         │
│  - Attachments   │
│  - Activities    │
└──────────────────┘
```

### Server Requirements

- **PHP**: >= 8.2
- **MySQL**: >= 8.0
- **Composer**: Latest stable version
- **Node.js**: >= 18.x
- **NPM**: >= 9.x

### Recommended Server Specifications

| Component | Minimum | Recommended |
|-----------|---------|-------------|
| CPU | 2 cores | 4 cores |
| RAM | 4 GB | 8 GB |
| Storage | 20 GB | 50 GB+ |
| PHP Memory | 256 MB | 512 MB |
| Max Execution Time | 60s | 120s |

### Environment Diagram

```
Production Environment:
├── Web Server (Nginx/Apache)
├── PHP-FPM 8.2+
├── MySQL 8.0+
├── Redis (Optional - for cache/queue)
└── Storage
    ├── Local (temp files)
    └── Cloudinary (persistent storage)
```

---

## 📁 Project Structure

```
itsov2/
├── app/
│   ├── Console/              # Artisan commands
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/         # RESTful API controllers
│   │   │   │   ├── TicketController.php
│   │   │   │   ├── UserController.php
│   │   │   │   ├── NoteController.php
│   │   │   │   └── DropdownController.php
│   │   │   ├── AuthController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── TicketController.php
│   │   │   ├── UserController.php
│   │   │   ├── MasterDataController.php
│   │   │   └── ReportingController.php
│   │   └── Middleware/      # Custom middleware
│   ├── Models/              # Eloquent models
│   │   ├── User.php
│   │   ├── Ticket.php
│   │   ├── Note.php
│   │   ├── Attachment.php
│   │   ├── TicketActivity.php
│   │   ├── Product.php
│   │   ├── Category.php
│   │   ├── Biller.php
│   │   └── TransactionType.php
│   ├── Notifications/       # Notification classes
│   ├── Services/            # Business logic services
│   └── Traits/              # Reusable traits
├── bootstrap/               # Framework bootstrap files
├── config/                  # Configuration files
├── database/
│   ├── migrations/          # Database migrations
│   ├── seeders/            # Database seeders
│   └── factories/          # Model factories for testing
├── public/                  # Public assets
├── resources/
│   ├── views/              # Blade templates
│   └── js/                 # Frontend JavaScript
├── routes/
│   ├── web.php             # Web routes
│   ├── api.php             # API routes
│   └── console.php         # Artisan commands
├── storage/                # Logs, cache, uploads
├── tests/                  # PHPUnit tests
├── .env                    # Environment configuration
├── composer.json           # PHP dependencies
├── package.json            # Node dependencies
├── schema_db.sql           # Database schema documentation
└── README.md               # This file
```

---

## 🗄️ Database Schema

### Database: `itsov2`

The database consists of **11 main tables** with relationships designed to support a complete ticketing workflow.

### Core Tables

#### 1. **users** - System users (agents & admins)
```sql
Columns:
- id (bigint, primary key)
- name (varchar)
- username (varchar, unique)
- password (varchar, hashed)
- is_admin (boolean, default: false)
- is_active (boolean, default: true)
- telegram_chat_id (varchar, nullable) - For Telegram notifications
- remember_token (varchar)
- created_at, updated_at (timestamps)

Indexes:
- PRIMARY KEY (id)
- UNIQUE (username)
```

**Note:** The `email` and `email_verified_at` columns have been removed in favor of `username`-based authentication.

#### 2. **tickets** - Main ticket records
```sql
Columns:
- id (bigint, primary key)
- ticket_number (varchar, unique) - Auto-generated unique identifier
- channel (varchar) - Source: telegram, whatsapp, email, phone, web
- product (varchar, nullable) - Legacy field
- category (varchar, nullable) - Legacy field
- biller (varchar, nullable) - Legacy field
- transaction_type (varchar, nullable) - Legacy field
- pemohon (varchar) - Requester name
- lembaga (varchar) - Requester organization
- permasalahan (text) - Problem description
- priority (varchar, default: 'low') - low, medium, high, critical
- status (varchar, default: 'open') - open, assigned, on_progress, pending, resolved
- assigned_to (bigint, nullable, FK -> users.id)
- created_by (bigint, FK -> users.id)
- resolved_at (timestamp, nullable)
- created_at, updated_at (timestamps)

Indexes:
- PRIMARY KEY (id)
- UNIQUE (ticket_number)
- INDEX (status, priority, channel, assigned_to, created_at)

Foreign Keys:
- assigned_to -> users(id) ON DELETE SET NULL
- created_by -> users(id) ON DELETE CASCADE
```

#### 3. **products** - Master product data
```sql
Columns:
- id (bigint, primary key)
- name (varchar, unique)
- code (varchar, unique, nullable)
- is_active (boolean, default: true)
- created_at, updated_at (timestamps)

Indexes:
- PRIMARY KEY (id)
- UNIQUE (name, code)
```

#### 4. **categories** - Master category data
```sql
Columns:
- id (bigint, primary key)
- name (varchar, unique)
- code (varchar, unique, nullable)
- description (text, nullable)
- is_active (boolean, default: true)
- created_at, updated_at (timestamps)

Indexes:
- PRIMARY KEY (id)
- UNIQUE (name, code)
```

#### 5. **billers** - Master biller data
```sql
Columns:
- id (bigint, primary key)
- name (varchar, unique)
- code (varchar, unique, nullable)
- category (varchar, nullable)
- is_active (boolean, default: true)
- created_at, updated_at (timestamps)

Indexes:
- PRIMARY KEY (id)
- UNIQUE (name, code)
```

#### 6. **transaction_types** - Master transaction type data
```sql
Columns:
- id (bigint, primary key)
- name (varchar, unique)
- code (varchar, unique, nullable)
- is_active (boolean, default: true)
- created_at, updated_at (timestamps)

Indexes:
- PRIMARY KEY (id)
- UNIQUE (name, code)
```

#### 7. **notes** - Ticket notes/comments
```sql
Columns:
- id (bigint, primary key)
- ticket_id (bigint, FK -> tickets.id)
- user_id (bigint, FK -> users.id)
- note (text)
- is_internal (boolean, default: false) - Visible to agents only
- created_at, updated_at (timestamps)

Indexes:
- PRIMARY KEY (id)
- INDEX (ticket_id, user_id)

Foreign Keys:
- ticket_id -> tickets(id) ON DELETE CASCADE
- user_id -> users(id) ON DELETE CASCADE
```

#### 8. **attachments** - File attachments (Cloudinary integrated)
```sql
Columns:
- id (bigint, primary key)
- ticket_id (bigint, FK -> tickets.id)
- cloudinary_id (varchar, nullable) - Cloudinary public ID
- url (varchar, nullable) - Cloudinary secure URL
- user_id (bigint, FK -> users.id)
- filename (varchar, nullable)
- original_name (varchar)
- mime_type (varchar, nullable)
- size (bigint, nullable) - File size in bytes
- path (varchar, nullable) - Legacy storage path
- created_at, updated_at (timestamps)

Indexes:
- PRIMARY KEY (id)
- INDEX (ticket_id)

Foreign Keys:
- ticket_id -> tickets(id) ON DELETE CASCADE
- user_id -> users(id) ON DELETE CASCADE
```

#### 9. **ticket_activities** - Audit trail & activity log
```sql
Columns:
- id (bigint, primary key)
- ticket_id (bigint, FK -> tickets.id)
- user_id (bigint, nullable, FK -> users.id)
- type (varchar) - status_change, note, assigned, created, etc.
- description (text)
- metadata (json, nullable) - Additional structured data
- created_at, updated_at (timestamps)

Indexes:
- PRIMARY KEY (id)
- INDEX (ticket_id, type)

Foreign Keys:
- ticket_id -> tickets(id) ON DELETE CASCADE
- user_id -> users(id) ON DELETE SET NULL
```

#### 10. **notifications** - Laravel notification table
```sql
Columns:
- id (varchar, primary key)
- notifiable_type (varchar)
- notifiable_id (bigint)
- type (varchar)
- data (json)
- read_at (timestamp, nullable)
- created_at, updated_at (timestamps)

Indexes:
- PRIMARY KEY (id)
- INDEX (notifiable_type, notifiable_id)
```

#### 11. **migrations** - Laravel migration tracker
```sql
Columns:
- id (int, primary key)
- migration (varchar)
- batch (int)
```

### Entity Relationship Diagram

```
users (1) ────────< (N) tickets >────── (1) products
  │                     │
  │                     ├────> (1) categories
  │                     │
  │                     ├────> (1) billers
  │                     │
  │                     └────> (1) transaction_types
  │
  ├──────< (N) notes >────────── (N) tickets
  │
  ├──────< (N) attachments >──── (N) tickets
  │
  └──────< (N) ticket_activities >─ (N) tickets
```

### Complete Schema File

For the full SQL schema with all CREATE TABLE statements, see: **`schema_db.sql`**

---

## 🔌 API Documentation

### Base URL
```
http://localhost/api
```

### Authentication

All API routes (except `/api/health`) require authentication via Laravel session or Sanctum token.

**Headers:**
```
Authorization: Bearer {token}
Content-Type: application/json
Accept: application/json
```

### Health Check

#### GET `/api/health`
Check API status.

**Response:**
```json
{
  "status": "ok",
  "timestamp": "2026-04-06T10:30:00.000000Z"
}
```

---

### Tickets API

#### GET `/api/tickets`
List all tickets with filtering, searching, and pagination.

**Query Parameters:**
| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| search | string | No | Search across multiple fields |
| status | string | No | Filter by status (open, assigned, on_progress, pending, resolved) |
| priority | string | No | Filter by priority (low, medium, high, critical) |
| channel | string | No | Filter by channel (telegram, whatsapp, email, phone, web) |
| date_from | date | No | Filter by created date >= |
| date_to | date | No | Filter by created date <= |
| sort | string | No | Sort field (default: created_at) |
| order | string | No | Sort order (asc, desc, default: desc) |
| per_page | int | No | Items per page (default: 15) |

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "ticket_number": "TKT-20260406-001",
      "channel": "telegram",
      "priority": "high",
      "status": "assigned",
      "pemohon": "John Doe",
      "lembaga": "Company ABC",
      "assigned_to": 2,
      "created_by": 1,
      "created_at": "2026-04-06T10:00:00.000000Z",
      "assignee": { "id": 2, "name": "Agent Name" },
      "creator": { "id": 1, "name": "Creator Name" }
    }
  ],
  "current_page": 1,
  "last_page": 5,
  "per_page": 15,
  "total": 75
}
```

#### POST `/api/tickets`
Create a new ticket.

**Request Body:**
```json
{
  "channel": "telegram",
  "product": "Product A",
  "category": "Category B",
  "biller": "Biller C",
  "transaction_type": "Type D",
  "pemohon": "Requester Name",
  "lembaga": "Organization",
  "permasalahan": "Problem description here...",
  "priority": "high",
  "assigned_to": 2
}
```

**Validation Rules:**
| Field | Type | Required | Rules |
|-------|------|----------|-------|
| channel | string | Yes | - |
| pemohon | string | Yes | max:255 |
| lembaga | string | Yes | max:255 |
| permasalahan | text | Yes | - |
| priority | string | Yes | in:low,medium,high,critical |
| assigned_to | int | No | exists:users,id |
| attachments | array | No | max:5 files |

**Response (201):**
```json
{
  "message": "Ticket created successfully",
  "ticket": {
    "id": 1,
    "ticket_number": "TKT-20260406-001",
    ...
  }
}
```

#### GET `/api/tickets/{ticket}`
Get detailed ticket information with notes, attachments, and activities.

**Response:**
```json
{
  "id": 1,
  "ticket_number": "TKT-20260406-001",
  "channel": "telegram",
  "status": "on_progress",
  "priority": "high",
  "pemohon": "John Doe",
  "lembaga": "Company ABC",
  "permasalahan": "Issue description",
  "assigned_to": 2,
  "created_by": 1,
  "resolved_at": null,
  "assignee": { "id": 2, "name": "Agent" },
  "creator": { "id": 1, "name": "Creator" },
  "notes": [...],
  "attachments": [...],
  "activities": [...]
}
```

#### PUT `/api/tickets/{ticket}`
Update ticket details.

#### PATCH `/api/tickets/{ticket}/status`
Update ticket status and/or assignment.

**Request Body:**
```json
{
  "status": "on_progress",
  "assigned_to": 3
}
```

**Response:**
```json
{
  "message": "Status updated successfully",
  "status": "on_progress",
  "assigned_to": 3,
  "assigned_to_name": "Agent Name"
}
```

#### GET `/api/tickets/{ticket}/attachments`
Get all attachments for a ticket.

#### GET `/api/tickets/{ticket}/timeline`
Get ticket activity timeline.

**Response:**
```json
[
  {
    "id": 1,
    "ticket_id": 1,
    "user_id": 2,
    "type": "status_change",
    "description": "Status changed from open to assigned",
    "metadata": {
      "old_status": "open",
      "new_status": "assigned"
    },
    "user": { "id": 2, "name": "Agent" },
    "created_at": "2026-04-06T10:30:00.000000Z"
  }
]
```

---

### Notes API

#### GET `/api/tickets/{ticket}/notes`
Get all notes for a ticket.

#### POST `/api/tickets/{ticket}/notes`
Add a new note to a ticket.

**Request Body:**
```json
{
  "note": "This is a note",
  "is_internal": true
}
```

**Response (201):**
```json
{
  "message": "Note added successfully",
  "note": {
    "id": 1,
    "note": "This is a note",
    "is_internal": true,
    "user": { "id": 1, "name": "User" },
    "created_at": "..."
  }
}
```

#### PUT `/api/notes/{note}`
Update an existing note.

#### DELETE `/api/notes/{note}`
Delete a note.

---

### Users API

#### GET `/api/users`
List all users (with pagination).

**Query Parameters:**
| Parameter | Type | Description |
|-----------|------|-------------|
| search | string | Search users |
| is_active | boolean | Filter by active status |
| is_admin | boolean | Filter by admin role |
| per_page | int | Items per page (default: 15) |

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "name": "John Doe",
      "username": "johndoe",
      "is_admin": true,
      "is_active": true,
      "telegram_chat_id": "123456789",
      "tickets_count": 15
    }
  ],
  "current_page": 1,
  "total": 10
}
```

#### GET `/api/users/{user}`
Get user details.

#### GET `/api/users/{user}/stats`
Get user statistics (ticket counts by status).

#### POST `/api/users` *(Admin Only)*
Create a new user.

**Request Body:**
```json
{
  "name": "New User",
  "username": "newuser",
  "password": "securepassword123",
  "is_admin": false,
  "is_active": true,
  "telegram_chat_id": "987654321"
}
```

#### PUT `/api/users/{user}` *(Admin Only)*
Update user details.

#### DELETE `/api/users/{user}` *(Admin Only)*
Delete a user.

#### POST `/api/users/{user}/reset-password` *(Admin Only)*
Reset user password and generate a new one.

**Response:**
```json
{
  "message": "Password reset successfully",
  "password": "NewSecurePass123!"
}
```

---

### Dropdown API

#### GET `/api/products`
Get active products for form dropdowns.

#### GET `/api/categories`
Get active categories for form dropdowns.

#### GET `/api/billers`
Get active billers for form dropdowns.

**Query Parameters:**
| Parameter | Type | Description |
|-----------|------|-------------|
| search | string | Filter by name |
| category | string | Filter by category |

#### GET `/api/transaction-types`
Get active transaction types for form dropdowns.

---

### Reporting API *(Admin Only)*

#### GET `/api/reporting/kpi`
Get key performance indicators.

#### GET `/api/reporting/trends`
Get ticket trends over time.

#### GET `/api/reporting/agents`
Get agent performance metrics.

#### GET `/api/reporting/issues`
Get top recurring issues.

#### GET `/api/reporting/status`
Get status distribution of tickets.

#### GET `/api/reporting/repeat-analysis`
Get repeat ticket analysis.

#### GET `/api/reporting/volume-trend`
Get ticket volume trends.

#### GET `/api/reporting/insights`
Get AI-generated insights and recommendations.

---

### User Info

#### GET `/api/user`
Get authenticated user's information.

---

## ✨ Features

### 1. **Multi-Channel Support**
Tickets can be created from:
- Telegram Bot
- WhatsApp
- Email
- Phone
- Web Form

### 2. **Ticket Lifecycle Management**
- **Open** → **Assigned** → **On Progress** → **Pending** → **Resolved**
- Complete audit trail via `ticket_activities` table
- Status change notifications

### 3. **Telegram Integration**
- Real-time notifications to agents
- Admin chat monitoring
- Bot commands for ticket management

### 4. **File Attachments**
- Cloudinary cloud storage integration
- Support for multiple file types (JPG, PNG, PDF, DOC, XLS)
- Max 5 attachments per ticket, 5MB each

### 5. **Internal Notes**
- Public and private (internal) notes
- Agent collaboration features
- Timestamped activity log

### 6. **Master Data Management**
- Products
- Categories
- Billers
- Transaction Types
- All with active/inactive status control

### 7. **Advanced Reporting**
- KPI dashboards
- Ticket trends
- Agent performance
- Top issues analysis
- Volume trends
- Repeat ticket analysis

### 8. **Role-Based Access Control**
- **Admin**: Full access to all features including user management and reporting
- **Agent**: Can view and manage assigned tickets

### 9. **CAPTCHA Protection**
- Custom CAPTCHA on login page
- Prevents brute force attacks

### 10. **Rate Limiting**
- Login attempts
- Ticket creation
- Master data operations
- Profile updates

---

## 🚀 Installation & Setup

### Prerequisites
- PHP >= 8.2
- Composer
- MySQL >= 8.0
- Node.js >= 18.x
- NPM >= 9.x

### Step-by-Step Installation

1. **Clone the repository**
```bash
cd C:\Users\AARON ETHES\itsov2
```

2. **Install PHP dependencies**
```bash
composer install
```

3. **Install Node dependencies**
```bash
npm install
```

4. **Configure environment**
```bash
# .env file already exists, verify settings:
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=itsov2
DB_USERNAME=root
DB_PASSWORD=uSS10nl1n3
```

5. **Generate application key** (if not already done)
```bash
php artisan key:generate
```

6. **Run database migrations**
```bash
php artisan migrate
```

7. **Seed the database** (optional, for demo data)
```bash
php artisan db:seed
```

8. **Build frontend assets**
```bash
npm run build
```

9. **Start the development server**
```bash
php artisan serve
```

The application will be available at: `http://localhost:8000`

---

## ⚙️ Configuration

### Environment Variables (.env)

| Variable | Description | Default |
|----------|-------------|---------|
| APP_NAME | Application name | Internal Ticketing System |
| APP_ENV | Environment | local |
| APP_DEBUG | Debug mode | true |
| APP_URL | Base URL | http://localhost |
| DB_CONNECTION | Database driver | mysql |
| DB_HOST | Database host | localhost |
| DB_PORT | Database port | 3306 |
| DB_DATABASE | Database name | itsov2 |
| DB_USERNAME | Database user | root |
| DB_PASSWORD | Database password | - |
| TELEGRAM_BOT_TOKEN | Telegram bot token | - |
| TELEGRAM_ADMIN_CHAT_ID | Admin Telegram chat ID | - |
| CLOUDINARY_URL | Cloudinary connection URL | cloudinary://KEY:SECRET@NAME |

### Telegram Bot Setup

1. Create a bot via [@BotFather](https://t.me/botfather)
2. Get the bot token
3. Set `TELEGRAM_BOT_TOKEN` in `.env`
4. Set `TELEGRAM_ADMIN_CHAT_ID` (optional)

### Cloudinary Setup

1. Create account at [Cloudinary](https://cloudinary.com)
2. Get API Key, API Secret, and Cloud Name
3. Set `CLOUDINARY_URL` in format: `cloudinary://API_KEY:API_SECRET@CLOUD_NAME`

---

## 💻 Development

### Running the Development Server

```bash
# Start Laravel development server (includes queue watcher)
composer dev

# Or run components separately:
php artisan serve          # Backend
php artisan queue:listen   # Queue worker
npm run dev               # Frontend (Vite)
```

### Running Migrations

```bash
# Run all migrations
php artisan migrate

# Fresh migration (drops all tables)
php artisan migrate:fresh

# Rollback last migration
php artisan migrate:rollback

# Seed database
php artisan db:seed
```

### Code Style

```bash
# Format code with Pint
./vendor/bin/pint

# Check code style
./vendor/bin/pint --test
```

### Clear Caches

```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

---

## 🧪 Testing

```bash
# Run PHPUnit tests
./vendor/bin/phpunit

# Or using artisan
php artisan test

# Run with coverage
./vendor/bin/phpunit --coverage-html coverage
```

---

## 📦 Deployment

### Production Checklist

1. Set `APP_ENV=production` and `APP_DEBUG=false` in `.env`
2. Generate new app key: `php artisan key:generate`
3. Run migrations: `php artisan migrate --force`
4. Optimize: 
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```
5. Build assets: `npm run build`
6. Set proper file permissions
7. Configure queue worker (Redis/Database)
8. Set up cron job for scheduler:
```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

### Docker Deployment (Optional)

```bash
# Build image
docker build -t itsov2 .

# Run container
docker run -d -p 8000:8000 itsov2
```

---

## 🔧 Troubleshooting

### Common Issues

#### 1. Database Connection Error
```
SQLSTATE[HY000] [1045] Access denied for user 'root'@'localhost'
```
**Solution:** Verify `DB_USERNAME` and `DB_PASSWORD` in `.env` file.

#### 2. Migration Errors
```bash
# Reset and run migrations
php artisan migrate:fresh --seed
```

#### 3. Permission Issues
```bash
# Linux/Mac
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Windows - Run as Administrator
icacls storage /grant Users:F /t
icacls bootstrap\cache /grant Users:F /t
```

#### 4. Cloudinary Upload Fails
- Verify `CLOUDINARY_URL` format
- Check file size limits (max 5MB)
- Review Cloudinary dashboard for error logs

#### 5. Telegram Bot Not Sending Messages
- Verify bot token is correct
- Ensure bot is added to target chat/group
- Check `TELEGRAM_ADMIN_CHAT_ID` is set
- Review Telegram API rate limits

### Debug Mode

Enable detailed error messages in `.env`:
```env
APP_DEBUG=true
LOG_LEVEL=debug
```

View logs:
```bash
tail -f storage/logs/laravel.log
```

### Database Debugging

```php
// Enable query logging
DB::enableQueryLog();

// Get executed queries
dd(DB::getQueryLog());
```

---

## 📊 API Rate Limits

| Endpoint | Limit | Window |
|----------|-------|--------|
| Login | 5 attempts | 1 minute |
| Ticket Creation | 30 attempts | 1 minute |
| Master Data | 60 attempts | 1 minute |
| Profile Update | 30 attempts | 1 minute |

---

## 🔐 Security Considerations

- Passwords are hashed using Laravel's Bcrypt
- CSRF protection enabled on all forms
- SQL injection prevention via Eloquent ORM
- XSS protection via Blade templating
- Rate limiting on critical endpoints
- CAPTCHA on login page
- Admin-only routes protected by middleware
- File upload validation and type checking

---

## 📝 License

This project is licensed under the MIT License.

---

## 👥 Support

For issues, questions, or contributions, please contact the development team.

---

**Last Updated:** April 6, 2026  
**Version:** 2.0.0  
**Database Tables:** 11  
**API Endpoints:** 40+
