const express = require('express');
const cors = require('cors');
const jwt = require('jsonwebtoken');
const bcrypt = require('bcryptjs');
const path = require('path');

const app = express();
const PORT = process.env.PORT || 4000;
const JWT_SECRET = process.env.JWT_SECRET || 'super-secret-key-change-me';

app.use(cors());
app.use(express.json());

// In-memory data store (for demo purposes)
let users = [];
let properties = [];
let salesRecords = [];
let activities = [];

const Roles = {
  SUPER_ADMIN: 'SUPER_ADMIN',
  ADMIN: 'ADMIN',
  SALES: 'SALES'
};

// Seed initial data: one Super Admin, some demo properties and employees
function seedData() {
  if (users.length > 0) return;

  const superAdminPasswordHash = bcrypt.hashSync('superadmin123', 10);

  const superAdmin = {
    id: 'u1',
    name: 'Super Admin',
    email: 'superadmin@example.com',
    passwordHash: superAdminPasswordHash,
    role: Roles.SUPER_ADMIN
  };

  const admin = {
    id: 'u2',
    name: 'Admin User',
    email: 'admin@example.com',
    passwordHash: bcrypt.hashSync('admin123', 10),
    role: Roles.ADMIN
  };

  const salesUser = {
    id: 'u3',
    name: 'Sales User',
    email: 'sales@example.com',
    passwordHash: bcrypt.hashSync('sales123', 10),
    role: Roles.SALES
  };

  users.push(superAdmin, admin, salesUser);

  properties = [
    {
      id: 'p1',
      title: 'Downtown Apartment',
      location: 'City Center',
      price: 120000,
      status: 'AVAILABLE',
      assignedTo: 'u3'
    },
    {
      id: 'p2',
      title: 'Suburban House',
      location: 'Suburbs',
      price: 250000,
      status: 'PENDING',
      assignedTo: 'u3'
    },
    {
      id: 'p3',
      title: 'Beach Villa',
      location: 'Seaside',
      price: 500000,
      status: 'SOLD',
      assignedTo: 'u2'
    }
  ];

  salesRecords = [
    {
      id: 's1',
      propertyId: 'p3',
      salesUserId: 'u3',
      amount: 500000,
      status: 'COMPLETED',
      createdAt: new Date().toISOString()
    }
  ];
}

seedData();

// Utility: add activity
function addActivity(type, description, user) {
  activities.unshift({
    id: 'a' + (activities.length + 1),
    type,
    description,
    user: user ? { id: user.id, name: user.name, role: user.role } : null,
    timestamp: new Date().toISOString()
  });
  if (activities.length > 50) {
    activities.pop();
  }
}

// Auth middleware
function authMiddleware(req, res, next) {
  const authHeader = req.headers.authorization;
  if (!authHeader || !authHeader.startsWith('Bearer ')) {
    return res.status(401).json({ message: 'Missing or invalid Authorization header' });
  }
  const token = authHeader.split(' ')[1];
  try {
    const payload = jwt.verify(token, JWT_SECRET);
    const user = users.find(u => u.id === payload.userId);
    if (!user) {
      return res.status(401).json({ message: 'User not found' });
    }
    req.user = user;
    next();
  } catch (err) {
    return res.status(401).json({ message: 'Invalid token' });
  }
}

function requireRole(allowedRoles) {
  const rolesArray = Array.isArray(allowedRoles) ? allowedRoles : [allowedRoles];
  return (req, res, next) => {
    if (!req.user) {
      return res.status(401).json({ message: 'Unauthorized' });
    }
    if (!rolesArray.includes(req.user.role)) {
      return res.status(403).json({ message: 'Forbidden: insufficient permissions' });
    }
    next();
  };
}

// AUTHENTICATION
app.post('/api/auth/login', (req, res) => {
  const { email, password } = req.body;
  const user = users.find(u => u.email.toLowerCase() === String(email || '').toLowerCase());
  if (!user) {
    return res.status(401).json({ message: 'Invalid credentials' });
  }
  const isMatch = bcrypt.compareSync(password || '', user.passwordHash);
  if (!isMatch) {
    return res.status(401).json({ message: 'Invalid credentials' });
  }

  const token = jwt.sign({ userId: user.id, role: user.role }, JWT_SECRET, { expiresIn: '8h' });
  addActivity('LOGIN', `${user.name} logged in`, user);

  res.json({
    token,
    user: {
      id: user.id,
      name: user.name,
      email: user.email,
      role: user.role
    }
  });
});

// EMPLOYEE MANAGEMENT (Users other than super admin)
app.get('/api/employees', authMiddleware, requireRole([Roles.SUPER_ADMIN, Roles.ADMIN]), (req, res) => {
  const list = users.map(u => ({
    id: u.id,
    name: u.name,
    email: u.email,
    role: u.role
  }));
  res.json(list);
});

app.post('/api/employees', authMiddleware, requireRole([Roles.SUPER_ADMIN, Roles.ADMIN]), (req, res) => {
  const { name, email, password, role } = req.body;
  if (!name || !email || !password || !role) {
    return res.status(400).json({ message: 'Missing fields' });
  }
  if (![Roles.ADMIN, Roles.SALES, Roles.SUPER_ADMIN].includes(role)) {
    return res.status(400).json({ message: 'Invalid role' });
  }

  const existing = users.find(u => u.email.toLowerCase() === email.toLowerCase());
  if (existing) {
    return res.status(409).json({ message: 'Email already in use' });
  }

  // Prevent Admin from creating Super Admins
  if (req.user.role === Roles.ADMIN && role === Roles.SUPER_ADMIN) {
    return res.status(403).json({ message: 'Admins cannot create Super Admins' });
  }

  const newUser = {
    id: 'u' + (users.length + 1),
    name,
    email,
    passwordHash: bcrypt.hashSync(password, 10),
    role
  };
  users.push(newUser);
  addActivity('EMPLOYEE_CREATED', `Created employee ${name} (${role})`, req.user);

  res.status(201).json({
    id: newUser.id,
    name: newUser.name,
    email: newUser.email,
    role: newUser.role
  });
});

app.put('/api/employees/:id', authMiddleware, requireRole([Roles.SUPER_ADMIN, Roles.ADMIN]), (req, res) => {
  const { id } = req.params;
  const { name, email, role, password } = req.body;
  const user = users.find(u => u.id === id);
  if (!user) {
    return res.status(404).json({ message: 'Employee not found' });
  }

  // Prevent Admin from changing Super Admin accounts
  if (req.user.role === Roles.ADMIN && user.role === Roles.SUPER_ADMIN) {
    return res.status(403).json({ message: 'Admins cannot modify Super Admins' });
  }

  if (name) user.name = name;
  if (email) user.email = email;
  if (role) {
    if (req.user.role === Roles.ADMIN && role === Roles.SUPER_ADMIN) {
      return res.status(403).json({ message: 'Admins cannot promote to Super Admin' });
    }
    if (![Roles.ADMIN, Roles.SALES, Roles.SUPER_ADMIN].includes(role)) {
      return res.status(400).json({ message: 'Invalid role' });
    }
    user.role = role;
  }
  if (password) {
    user.passwordHash = bcrypt.hashSync(password, 10);
  }

  addActivity('EMPLOYEE_UPDATED', `Updated employee ${user.name}`, req.user);

  res.json({
    id: user.id,
    name: user.name,
    email: user.email,
    role: user.role
  });
});

app.delete('/api/employees/:id', authMiddleware, requireRole([Roles.SUPER_ADMIN, Roles.ADMIN]), (req, res) => {
  const { id } = req.params;
  const idx = users.findIndex(u => u.id === id);
  if (idx === -1) {
    return res.status(404).json({ message: 'Employee not found' });
  }
  const user = users[idx];

  // Prevent deletion of Super Admin by Admin
  if (req.user.role === Roles.ADMIN && user.role === Roles.SUPER_ADMIN) {
    return res.status(403).json({ message: 'Admins cannot delete Super Admins' });
  }

  users.splice(idx, 1);
  addActivity('EMPLOYEE_DELETED', `Deleted employee ${user.name}`, req.user);
  res.json({ message: 'Employee deleted' });
});

// PROPERTY MANAGEMENT
app.get('/api/properties', authMiddleware, (req, res) => {
  let result;
  if (req.user.role === Roles.SALES) {
    result = properties.filter(p => p.assignedTo === req.user.id);
  } else {
    result = properties;
  }

  const { search, status } = req.query;
  if (search) {
    const s = String(search).toLowerCase();
    result = result.filter(
      p =>
        p.title.toLowerCase().includes(s) ||
        p.location.toLowerCase().includes(s)
    );
  }
  if (status) {
    result = result.filter(p => p.status === status);
  }

  res.json(result);
});

app.post('/api/properties', authMiddleware, requireRole([Roles.SUPER_ADMIN, Roles.ADMIN]), (req, res) => {
  const { title, location, price, status, assignedTo } = req.body;
  if (!title || !location || !price) {
    return res.status(400).json({ message: 'Missing required fields' });
  }
  const newProperty = {
    id: 'p' + (properties.length + 1),
    title,
    location,
    price,
    status: status || 'AVAILABLE',
    assignedTo: assignedTo || null
  };
  properties.push(newProperty);
  addActivity('PROPERTY_CREATED', `Created property ${newProperty.title}`, req.user);
  res.status(201).json(newProperty);
});

app.put('/api/properties/:id', authMiddleware, requireRole([Roles.SUPER_ADMIN, Roles.ADMIN]), (req, res) => {
  const { id } = req.params;
  const { title, location, price, status, assignedTo } = req.body;
  const property = properties.find(p => p.id === id);
  if (!property) {
    return res.status(404).json({ message: 'Property not found' });
  }
  if (title) property.title = title;
  if (location) property.location = location;
  if (price !== undefined) property.price = price;
  if (status) property.status = status;
  if (assignedTo !== undefined) property.assignedTo = assignedTo;

  addActivity('PROPERTY_UPDATED', `Updated property ${property.title}`, req.user);
  res.json(property);
});

app.delete('/api/properties/:id', authMiddleware, requireRole([Roles.SUPER_ADMIN, Roles.ADMIN]), (req, res) => {
  const { id } = req.params;
  const idx = properties.findIndex(p => p.id === id);
  if (idx === -1) {
    return res.status(404).json({ message: 'Property not found' });
  }
  const property = properties[idx];
  properties.splice(idx, 1);
  addActivity('PROPERTY_DELETED', `Deleted property ${property.title}`, req.user);
  res.json({ message: 'Property deleted' });
});

app.post('/api/properties/:id/assign', authMiddleware, requireRole([Roles.SUPER_ADMIN, Roles.ADMIN]), (req, res) => {
  const { id } = req.params;
  const { employeeId } = req.body;
  const property = properties.find(p => p.id === id);
  if (!property) {
    return res.status(404).json({ message: 'Property not found' });
  }
  const employee = users.find(u => u.id === employeeId && u.role === Roles.SALES);
  if (!employee) {
    return res.status(400).json({ message: 'Invalid sales employee' });
  }
  property.assignedTo = employeeId;
  addActivity('PROPERTY_ASSIGNED', `Assigned property ${property.title} to ${employee.name}`, req.user);
  res.json(property);
});

// SALES MODULE
app.get('/api/sales', authMiddleware, (req, res) => {
  let result;
  if (req.user.role === Roles.SALES) {
    result = salesRecords.filter(s => s.salesUserId === req.user.id);
  } else {
    result = salesRecords;
  }
  res.json(result);
});

app.post('/api/sales', authMiddleware, requireRole([Roles.SUPER_ADMIN, Roles.ADMIN, Roles.SALES]), (req, res) => {
  const { propertyId, amount, status } = req.body;
  const property = properties.find(p => p.id === propertyId);
  if (!property) {
    return res.status(404).json({ message: 'Property not found' });
  }

  // Sales users can only create records for properties assigned to them
  if (req.user.role === Roles.SALES && property.assignedTo !== req.user.id) {
    return res.status(403).json({ message: 'You can only create sales for your assigned properties' });
  }

  const record = {
    id: 's' + (salesRecords.length + 1),
    propertyId,
    salesUserId: req.user.id,
    amount,
    status: status || 'PENDING',
    createdAt: new Date().toISOString()
  };
  salesRecords.push(record);

  // Optionally update property status
  if (status === 'COMPLETED') {
    property.status = 'SOLD';
  } else if (status === 'PENDING') {
    property.status = 'PENDING';
  }

  addActivity('SALE_CREATED', `Created sale for property ${property.title}`, req.user);
  res.status(201).json(record);
});

app.put('/api/sales/:id', authMiddleware, requireRole([Roles.SUPER_ADMIN, Roles.ADMIN, Roles.SALES]), (req, res) => {
  const { id } = req.params;
  const { amount, status } = req.body;
  const record = salesRecords.find(s => s.id === id);
  if (!record) {
    return res.status(404).json({ message: 'Sales record not found' });
  }

  // Sales users can only modify their own records
  if (req.user.role === Roles.SALES && record.salesUserId !== req.user.id) {
    return res.status(403).json({ message: 'You can only modify your own sales records' });
  }

  if (amount !== undefined) record.amount = amount;
  if (status) record.status = status;

  const property = properties.find(p => p.id === record.propertyId);
  if (property && status) {
    if (status === 'COMPLETED') {
      property.status = 'SOLD';
    } else if (status === 'PENDING') {
      property.status = 'PENDING';
    }
  }

  addActivity('SALE_UPDATED', `Updated sale ${record.id}`, req.user);
  res.json(record);
});

// DASHBOARD
app.get('/api/dashboard/overview', authMiddleware, (req, res) => {
  const totalProperties = properties.length;
  const soldProperties = properties.filter(p => p.status === 'SOLD').length;
  const availableProperties = properties.filter(p => p.status === 'AVAILABLE').length;
  const pendingProperties = properties.filter(p => p.status === 'PENDING').length;
  const totalEmployees = users.length;

  let roleSpecific = {};
  if (req.user.role === Roles.SALES) {
    const myProps = properties.filter(p => p.assignedTo === req.user.id);
    roleSpecific = {
      myProperties: myProps.length,
      mySold: myProps.filter(p => p.status === 'SOLD').length,
      myPending: myProps.filter(p => p.status === 'PENDING').length
    };
  }

  res.json({
    totalProperties,
    soldProperties,
    availableProperties,
    pendingProperties,
    totalEmployees,
    roleSpecific
  });
});

app.get('/api/dashboard/recent-activities', authMiddleware, (req, res) => {
  res.json(activities.slice(0, 20));
});

// Serve frontend
const publicDir = path.join(__dirname, '..', 'public');
app.use(express.static(publicDir));

app.get('*', (req, res) => {
  res.sendFile(path.join(publicDir, 'index.html'));
});

app.listen(PORT, () => {
  console.log(`Admin Panel server running on http://localhost:${PORT}`);
});

