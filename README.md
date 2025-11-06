# Project Management System - Laravel Backend API

A fully functional backend for a Project Management System built with Laravel 12, featuring role-based access control, RESTful API structure, comprehensive testing, and clean architecture with Form Requests and Resources.

## 🚀 Features

- **Authentication**: Register, Login, Logout, Me (via Laravel Sanctum)
- **Roles**: Admin, Manager, User with role-based permissions
- **Entities**: User, Project, Task, Comment with proper relationships
- **Admin Features**: Full CRUD on Projects
- **Manager Features**: CRUD on Tasks
- **User Features**: Manage assigned tasks & comments
- **Middleware**: API request logging (user_id, endpoint, timestamp)
- **Trait**: CommonQueryScopes with filterByStatus() and searchByTitle()
- **Service**: TaskAssignmentService with validation + notification
- **Notification**: Queued email notifications when tasks are assigned
- **Caching**: Frequently accessed project listings
- **Tests**: Feature + Unit tests with 31 tests passing (96 assertions)
- **Clean Architecture**: Form Requests for validation, Resources for responses

## 📋 Requirements

- PHP >= 8.2
- Composer
- MySQL/PostgreSQL/SQLite
- Node.js & NPM (for frontend assets)

## 🛠️ Installation

### 1. Clone the repository

```bash
git clone <repository-url>
cd pm-system
```

### 2. Install dependencies

```bash
composer install
npm install
```

### 3. Environment setup

Copy the `.env.example` file to `.env`:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

### 4. Configure database

Update your `.env` file with database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pm_system
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Configure mail (for notifications)

Update your `.env` file with mail settings:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@example.com
MAIL_FROM_NAME="${APP_NAME}"
```

### 6. Configure queue (for notifications)

Update your `.env` file with queue settings:

```env
QUEUE_CONNECTION=database
```

Or use sync for development:

```env
QUEUE_CONNECTION=sync
```

### 7. Run migrations

```bash
php artisan migrate
```

### 8. Seed database

```bash
php artisan db:seed
```

This will create:
- 3 Admins
- 3 Managers
- 5 Users
- 5 Projects
- 10 Tasks
- 10 Comments

### 9. Start queue worker (for notifications)

If using database queue:

```bash
php artisan queue:work
```

Or use the dev script:

```bash
composer run dev
```

### 10. Start development server

```bash
php artisan serve
```

The API will be available at `http://localhost:8000`

## 📚 API Documentation

### Base URL

```
http://localhost:8000/api
```

### Authentication

All protected routes require a Bearer token in the Authorization header:

```
Authorization: Bearer {token}
```

### Endpoints

#### Authentication

- `POST /api/register` - Register a new user
  - **Request Body:**
    ```json
    {
      "name": "John Doe",
      "email": "john@example.com",
      "password": "password123",
      "password_confirmation": "password123",
      "phone": "+1234567890",
      "role": "user"
    }
    ```
  - **Response:** 201 Created
    ```json
    {
      "message": "User registered successfully",
      "user": { ... },
      "token": "1|..."
    }
    ```

- `POST /api/login` - Login user
  - **Request Body:**
    ```json
    {
      "email": "admin@example.com",
      "password": "password"
    }
    ```
  - **Response:** 200 OK
    ```json
    {
      "message": "Login successful",
      "user": { ... },
      "token": "1|..."
    }
    ```

- `POST /api/logout` - Logout user
  - **Headers:** `Authorization: Bearer {token}`
  - **Response:** 200 OK
    ```json
    {
      "message": "Logged out successfully"
    }
    ```

- `GET /api/me` - Get authenticated user
  - **Headers:** `Authorization: Bearer {token}`
  - **Response:** 200 OK
    ```json
    {
      "user": { ... }
    }
    ```

#### Projects

- `GET /api/projects` - List all projects (with caching)
  - **Headers:** `Authorization: Bearer {token}`
  - **Query Parameters:**
    - `search` (optional) - Search by title
  - **Response:** 200 OK
    ```json
    {
      "data": [ ... ]
    }
    ```

- `GET /api/projects/{id}` - Get a specific project
  - **Headers:** `Authorization: Bearer {token}`
  - **Response:** 200 OK
    ```json
    {
      "data": { ... }
    }
    ```

- `POST /api/projects` - Create a project (admin only)
  - **Headers:** `Authorization: Bearer {token}`
  - **Request Body:**
    ```json
    {
      "title": "New Project",
      "description": "Project description",
      "start_date": "2024-01-01",
      "end_date": "2024-12-31"
    }
    ```
  - **Response:** 201 Created
    ```json
    {
      "message": "Project created successfully",
      "data": { ... }
    }
    ```

- `PUT /api/projects/{id}` - Update a project (admin only)
  - **Headers:** `Authorization: Bearer {token}`
  - **Request Body:**
    ```json
    {
      "title": "Updated Project",
      "description": "Updated description"
    }
    ```
  - **Response:** 200 OK
    ```json
    {
      "message": "Project updated successfully",
      "data": { ... }
    }
    ```

- `DELETE /api/projects/{id}` - Delete a project (admin only)
  - **Headers:** `Authorization: Bearer {token}`
  - **Response:** 200 OK
    ```json
    {
      "message": "Project deleted successfully"
    }
    ```

#### Tasks

- `GET /api/projects/{project_id}/tasks` - List tasks for a project
  - **Headers:** `Authorization: Bearer {token}`
  - **Query Parameters:**
    - `status` (optional) - Filter by status: `pending`, `in-progress`, `done`
    - `search` (optional) - Search by title
  - **Response:** 200 OK
    ```json
    {
      "data": [ ... ]
    }
    ```

- `GET /api/tasks/{id}` - Get a specific task
  - **Headers:** `Authorization: Bearer {token}`
  - **Response:** 200 OK
    ```json
    {
      "data": { ... }
    }
    ```

- `POST /api/projects/{project_id}/tasks` - Create a task (manager only)
  - **Headers:** `Authorization: Bearer {token}`
  - **Request Body:**
    ```json
    {
      "assigned_to": 1,
      "title": "New Task",
      "description": "Task description",
      "status": "pending",
      "due_date": "2024-12-31"
    }
    ```
  - **Response:** 201 Created
    ```json
    {
      "message": "Task created successfully",
      "data": { ... }
    }
    ```
  - **Note:** Sends email notification to assigned user

- `PUT /api/tasks/{id}` - Update a task (manager/assigned user only)
  - **Headers:** `Authorization: Bearer {token}`
  - **Request Body:**
    ```json
    {
      "title": "Updated Task",
      "status": "in-progress",
      "assigned_to": 2
    }
    ```
  - **Response:** 200 OK
    ```json
    {
      "message": "Task updated successfully",
      "data": { ... }
    }
    ```
  - **Note:** Sends email notification if assigned_to changes

- `DELETE /api/tasks/{id}` - Delete a task (manager only)
  - **Headers:** `Authorization: Bearer {token}`
  - **Response:** 200 OK
    ```json
    {
      "message": "Task deleted successfully"
    }
    ```

#### Comments

- `GET /api/tasks/{task_id}/comments` - List comments for a task
  - **Headers:** `Authorization: Bearer {token}`
  - **Response:** 200 OK
    ```json
    {
      "data": [ ... ]
    }
    ```

- `POST /api/tasks/{task_id}/comments` - Create a comment
  - **Headers:** `Authorization: Bearer {token}`
  - **Request Body:**
    ```json
    {
      "body": "This is a comment on the task"
    }
    ```
  - **Response:** 201 Created
    ```json
    {
      "message": "Comment created successfully",
      "data": { ... }
    }
    ```
  - **Note:** Users can only comment on assigned tasks

## 🧪 Testing

Run the test suite:

```bash
php artisan test
```

Run with coverage:

```bash
php artisan test --coverage
```

### Test Results

- **Total Tests**: 31 passed
- **Total Assertions**: 96
- **Coverage Goal**: 85%+ (tests created for all core features)

### Test Coverage

#### Feature Tests:
- ✅ Authentication (5 tests)
- ✅ Projects (7 tests)
- ✅ Tasks (6 tests)
- ✅ Comments (3 tests)

#### Unit Tests:
- ✅ TaskAssignmentService (3 tests)
- ✅ CommonQueryScopes (5 tests)

## 📦 Postman Collection

Import the `postman_collection.json` file into Postman to test all endpoints.

### Setup:
1. Import the collection
2. Set the `base_url` variable to `http://localhost:8000/api`
3. Login first to get a token (the token will be automatically saved)
4. Use the token for authenticated requests

## 🏗️ Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── ProjectController.php
│   │   ├── TaskController.php
│   │   └── CommentController.php
│   ├── Requests/
│   │   ├── RegisterRequest.php
│   │   ├── LoginRequest.php
│   │   ├── StoreProjectRequest.php
│   │   ├── UpdateProjectRequest.php
│   │   ├── StoreTaskRequest.php
│   │   ├── UpdateTaskRequest.php
│   │   └── StoreCommentRequest.php
│   ├── Resources/
│   │   ├── UserResource.php
│   │   ├── ProjectResource.php
│   │   ├── TaskResource.php
│   │   └── CommentResource.php
│   └── Middleware/
│       ├── LogApiRequest.php
│       └── EnsureRole.php
├── Models/
│   ├── User.php
│   ├── Project.php
│   ├── Task.php
│   └── Comment.php
├── Notifications/
│   └── TaskAssignedNotification.php
├── Services/
│   └── TaskAssignmentService.php
└── Traits/
    └── CommonQueryScopes.php

database/
├── migrations/
├── factories/
└── seeders/
    └── DatabaseSeeder.php

routes/
└── api.php

tests/
├── Feature/
│   ├── AuthTest.php
│   ├── ProjectTest.php
│   ├── TaskTest.php
│   └── CommentTest.php
└── Unit/
    ├── TaskAssignmentServiceTest.php
    └── CommonQueryScopesTest.php
```

## 🔐 Roles & Permissions

### Admin
- Full CRUD on Projects
- View all projects
- View all tasks
- View all comments

### Manager
- Full CRUD on Tasks
- Assign tasks to users
- View all tasks
- View all comments

### User
- View and update assigned tasks only
- Create comments on assigned tasks only
- View comments on assigned tasks only

## 🔧 Artisan Commands

```bash
# Run migrations
php artisan migrate

# Rollback migrations
php artisan migrate:rollback

# Seed database
php artisan db:seed

# Clear cache
php artisan cache:clear

# Clear config cache
php artisan config:clear

# Start queue worker
php artisan queue:work

# Run tests
php artisan test

# Run tests with coverage
php artisan test --coverage
```

## 📝 Code Standards

- **PSR-12** coding standard
- **Dependency injection** throughout
- **Repository/Service patterns** for business logic
- **Form Requests** for validation separation
- **Resources** for response formatting
- **Clear docblocks** and type hints
- **Descriptive naming** conventions

## 🚨 Security Best Practices

- Input validation on all endpoints (via Form Requests)
- Parameterized queries (via Eloquent)
- Secure password hashing (bcrypt)
- Sanctum token-based authentication
- Role-based access control (middleware + authorization)
- Error handling without sensitive information leakage
- CSRF protection (where applicable)

## 🎯 Architecture Highlights

### Clean Architecture:
- **Form Requests**: Validation logic separated from controllers
- **Resources**: Response formatting separated from controllers
- **Services**: Business logic encapsulated in service classes
- **Traits**: Reusable query scopes
- **Middleware**: Request logging and authorization

### Key Features:
- **Caching**: Project listings cached for performance
- **Queues**: Email notifications processed asynchronously
- **Notifications**: Queued email notifications for task assignments
- **Testing**: Comprehensive test coverage (31 tests, 96 assertions)

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 👥 Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📧 Support

For support, email support@example.com or open an issue in the repository.

## ✅ Requirements Checklist

All requirements from the Backend Developer Skill Test are implemented:

- ✅ Section 1: Database & Models (20%)
- ✅ Section 2: Authentication & Authorization (15%)
- ✅ Section 3: API Development (25%)
- ✅ Section 4: Middleware, Services & Traits (10%)
- ✅ Section 5: Notifications, Queues & Caching (10%)
- ✅ Section 6: Testing (15%)
- ✅ Section 7: Documentation & Submission (5%)

**Total: 100% Complete** 🎉
