# WorkSphere – Project Management & Team Collaboration Platform

WorkSphere is a project management and team collaboration platform built using Laravel. It helps organizations manage employees, departments, projects, tasks, documents and team communication.

The backend is being developed first. React.js will be used for the frontend.

## 1. Technology Stack

| Technology | Purpose |
|---|---|
| PHP 8.6.1 | Backend programming |
| Laravel 13 | Backend framework |
| MySQL | Database |
| Laravel Sanctum | API authentication |
| React.js | Frontend (planned) |
| Laravel Broadcasting | Real-time events (planned) |
| WebRTC | Video calling (planned) |

## 2. Local Development Environment

- Operating System: Windows 11
- Local Server: XAMPP
- Code Editor: Cursor
- API Testing: Postman
- PHP Path: `C:\xampp\php\php.exe`
- Project Location: `C:\xampp\htdocs\work_sphere\backend`

## 3. Project Structure

```text
work_sphere/
│
├── backend/
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/
│   │   │   └── Middleware/
│   │   ├── Models/
│   │   └── Providers/
│   │
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   │   ├── migrations/
│   │   └── seeders/
│   ├── routes/
│   │   └── api.php
│   ├── storage/
│   ├── tests/
│   ├── .env
│   ├── artisan
│   └── composer.json
│
└── README.md
```

## 4. Completed Backend Modules

### Database Setup
- Laravel database configuration
- MySQL connection
- Database migrations
- Department table
- Employee table
- User table
- Role table
- Sanctum personal access tokens table

### Department Management
- Create department
- Get all departments
- Get department by ID
- Update department
- Delete department
- Department model and relationships
- Department seeder

### Employee Management
- Create employee
- Get all employees
- Get employee by ID
- Update employee
- Delete employee
- Employee model and department relationship
- Form validation
- JSON API responses

### Authentication
- User registration
- User login
- Laravel Sanctum token authentication
- Get authenticated user profile
- Logout
- Token-based API protection

### Role-Based Access Control (RBAC)
Three roles have been created:

- Admin
- HR
- Employee

Custom RoleMiddleware has been implemented.

Current employee API permissions:

| Operation | Admin | HR | Employee |
|---|---|---|---|
| View employees | Yes | Yes | Yes |
| Create employee | Yes | Yes | No |
| Update employee | Yes | Yes | No |
| Delete employee | Yes | No | No |

Department APIs are currently restricted to Admin.

## 5. API Base URL

```text
http://127.0.0.1:8000/api/v1
```

### Authentication APIs

| Method | Endpoint | Description |
|---|---|---|
| POST | /register | Register user |
| POST | /login | Login user |
| GET | /profile | Get logged-in user |
| POST | /logout | Logout user |

### Department APIs

| Method | Endpoint | Description |
|---|---|---|
| GET | /departments | Get all departments |
| POST | /departments | Create department |
| GET | /departments/{id} | Get department |
| PUT | /departments/{id} | Update department |
| DELETE | /departments/{id} | Delete department |

### Employee APIs

| Method | Endpoint | Description |
|---|---|---|
| GET | /employees | Get all employees |
| POST | /employees | Create employee |
| GET | /employees/{id} | Get employee |
| PUT | /employees/{id} | Update employee |
| PATCH | /employees/{id} | Update employee |
| DELETE | /employees/{id} | Delete employee |

Protected APIs require a Sanctum Bearer token.

Postman headers:

```text
Accept: application/json
Authorization: Bearer YOUR_TOKEN
```

## 6. Current Development Progress

- [x] Laravel project setup
- [x] MySQL database configuration
- [x] Department CRUD
- [x] Employee CRUD
- [x] Model relationships
- [x] Database seeders
- [x] User registration and login
- [x] Sanctum authentication
- [x] Custom role middleware
- [x] Admin, HR and Employee roles
- [x] Employee API permission configuration
- [ ] User and Employee integration
- [ ] Project Management module
- [ ] Task Management module
- [ ] Document Management module
- [ ] Notifications
- [ ] Real-time team chat
- [ ] Video calling
- [ ] Dashboard and reports
- [ ] React.js frontend

## 7. Planned Modules

### User and Employee Integration
Connect login accounts with employee records using a one-to-one relationship.

### Project Management
- Create and manage projects
- Assign project managers
- Add team members
- Track project status and deadlines

### Task Management
- Create tasks
- Assign tasks to employees
- Set task priorities
- Track task status
- Manage deadlines

### Document Management
- Upload documents
- Attach documents to projects and tasks
- Download and manage files

### Notifications
- Task assignment notifications
- Project updates
- Deadline reminders
- Scheduled notifications

### Real-Time Team Chat
- One-to-one messaging
- Group messaging
- Message history
- Real-time communication

### Video Calling
- Create meeting rooms
- Join and leave meetings
- Video and audio communication

### Dashboard and Reports
- Total employees
- Total projects
- Pending and completed tasks
- Project progress
- Employee workload

## 8. Development Rules

This project is being developed step by step for practical Laravel learning.

For every module, follow this development process:

1. Understand the requirement.
2. Create database migration.
3. Create or update models.
4. Define model relationships.
5. Create controllers.
6. Implement validation and business logic.
7. Define API routes.
8. Test APIs using Postman.
9. Explain the Laravel concepts used.
10. Commit and push changes to GitHub.

Use simple explanations and implement code file by file.

Do not unnecessarily replace existing working code.

## 9. Important Commands

Start Laravel development server:

```bash
php artisan serve
```

Run migrations:

```bash
php artisan migrate
```

Check migration status:

```bash
php artisan migrate:status
```

Clear application cache:

```bash
php artisan optimize:clear
```

List all API routes:

```bash
php artisan route:list
```

Open Laravel Tinker:

```bash
php artisan tinker
```

Create model with migration:

```bash
php artisan make:model ModelName -m
```

Create controller:

```bash
php artisan make:controller ControllerName
```

Create middleware:

```bash
php artisan make:middleware MiddlewareName
```

## 10. Important Project Notes

- Backend development is the current priority.
- Do not downgrade PHP as part of routine setup.
- Preserve existing working API endpoints.
- Use Laravel best practices.
- Keep API responses consistent.
- Use Postman Desktop Agent for localhost API testing.
- Never commit `.env`, API tokens, passwords or other secrets.

---

**Project Name:** WorkSphere

**Description:** Project Management & Team Collaboration Platform

**Backend:** Laravel 13

**Frontend:** React.js (planned)

**Database:** MySQL