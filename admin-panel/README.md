# Admin Panel Dashboard System

Role-based Admin Panel for managing properties, employees and sales activity. Built as a single Node/Express server that also serves a React-based dashboard UI.

## Stack

- Node.js + Express (REST API)
- JWT-based authentication with role-based access control (Super Admin, Admin, Sales)
- In-memory data store (for demo / prototype)
- React (UMD via CDN) single-page dashboard served from `public/index.html`

## Installation

From the project root:

```bash
cd admin-panel
npm install
```

## Running the app

```bash
cd admin-panel
npm start
```

The server will start on `http://localhost:4000`.

Open `http://localhost:4000` in your browser to access the Admin Panel UI.

## Seeded demo accounts

The backend seeds three users on startup:

- **Super Admin**
  - Email: `superadmin@example.com`
  - Password: `superadmin123`
  - Permissions: Full access to all modules, users, roles and data

- **Admin**
  - Email: `admin@example.com`
  - Password: `admin123`
  - Permissions:
    - Manage properties (CRUD, assign properties to employees)
    - Manage employees (CRUD for Admin/Sales roles)
    - Cannot create or modify Super Admins

- **Sales User**
  - Email: `sales@example.com`
  - Password: `sales123`
  - Permissions:
    - Access only properties assigned to them
    - Create and update their own sales records
    - Update sales status for assigned properties (which also updates property status)

## Modules & Permissions

### 1. Authentication & User Roles

- `POST /api/auth/login` — email/password login
  - Returns JWT token and user info
- Roles:
  - `SUPER_ADMIN`
  - `ADMIN`
  - `SALES`
- All protected endpoints use JWT auth + role-based checks.

### 2. Property Management

Endpoints:

- `GET /api/properties`
  - **Super Admin / Admin**: see all properties
  - **Sales**: see only properties assigned to them
  - Supports `search` and `status` query params
- `POST /api/properties`
  - Roles: Super Admin, Admin
  - Create new property (title, location, price, status)
- `PUT /api/properties/:id`
  - Roles: Super Admin, Admin
  - Update property details and status
- `DELETE /api/properties/:id`
  - Roles: Super Admin, Admin
  - Delete a property
- `POST /api/properties/:id/assign`
  - Roles: Super Admin, Admin
  - Assign property to a Sales employee

### 3. Employee Management

Employees are the user accounts in the system.

- `GET /api/employees`
  - Roles: Super Admin, Admin
  - List all users (Super Admin, Admin, Sales)
- `POST /api/employees`
  - Roles: Super Admin, Admin
  - Create new employee (name, email, password, role)
  - Admins are not allowed to create Super Admins.
- `PUT /api/employees/:id`
  - Roles: Super Admin, Admin
  - Update employee details and role
  - Admins cannot modify Super Admin accounts or promote to Super Admin.
- `DELETE /api/employees/:id`
  - Roles: Super Admin, Admin
  - Delete employee
  - Admins cannot delete Super Admins.

### 4. Sales Department Module

- `GET /api/sales`
  - Super Admin / Admin: see all sales records
  - Sales: see only their own records
- `POST /api/sales`
  - Roles: Super Admin, Admin, Sales
  - Create sales record for a property
  - Sales users can only create records for properties assigned to them.
  - When status is `COMPLETED`, the related property status is updated to `SOLD`.
- `PUT /api/sales/:id`
  - Roles: Super Admin, Admin, Sales
  - Update amount and status
  - Sales can only update their own records
  - Updating status to `COMPLETED` or `PENDING` updates the property status accordingly.

### 5. Dashboard & Access Control

- `GET /api/dashboard/overview`
  - Counts: total properties, sold, available, pending, total employees
  - For Sales users, also returns counts for their own assigned properties and pipeline.
- `GET /api/dashboard/recent-activities`
  - Last activities (login, property CRUD, assignments, sales actions)

Role-based behaviour:

- **Super Admin**
  - Full access to employees, properties, sales and dashboards
  - Can create/update/delete any user (including Admins and Sales)
  - Can assign properties to any Sales user
- **Admin**
  - Full access to properties and sales data
  - Manage employees (Admin + Sales)
  - Cannot create/update/delete Super Admins
  - Can assign properties to Sales users
- **Sales**
  - Access only properties assigned to them
  - Can create and update their own sales records
  - Dashboard shows only their pipeline and related stats

## Frontend UI Overview

The React SPA (in `public/index.html`) provides:

- **Login screen**
  - Uses the seeded credentials above
- **Role-based navigation**
  - Dashboard
  - Properties
  - Employees (Super Admin & Admin only)
  - Sales
- **Dashboard**
  - Overview cards (total properties, statuses, employees)
  - Recent activity list
  - Sales-specific pipeline summary for Sales users
- **Properties view**
  - Search & status filtering
  - Table of properties
  - Quick status updates (Admin/Super Admin)
  - Create property form (Admin/Super Admin)
- **Employees view**
  - List employees
  - Create employee (Admin/Super Admin)
- **Sales view**
  - List of sales records (scoped to user for Sales role)
  - Create new sales record form

> Note: Data is stored in memory for simplicity in this demo. Restarting the Node process will reset seeded data. In a real system you would back this with a database and replace the in-memory collections with models.

