# TODO: Add Role Selection Dropdown to Registration and Role-Based Dashboard Redirection

## Steps:
- [x] Update fullstack-app/frontend/src/pages/Signup.tsx: Extend Zod schema for 'role' (enum: 'user' | 'vendor' | 'admin'), add professional dropdown UI (select with styled options, label "Pilih Role", placed after password fields), include 'role' in API post to /register, update success alert to include role.
- [x] Update fullstack-app/backend/app/Http/Controllers/Auth/RegisterController.php: Add 'role' validation (required, in ['user', 'vendor', 'admin']), save 'role' in create method.
- [x] Update fullstack-app/backend/app/Models/User.php: Ensure 'role' is in $fillable array.
- [x] Update fullstack-app/backend/app/Http/Controllers/Auth/LoginController.php: Modify /login API response to include user data with role (e.g., json(['token' => $token, 'user' => $user->only(['id', 'name', 'email', 'role'])])).
- [ ] Update fullstack-app/frontend/src/context/AuthContext.tsx: Modify login to store user object (with role) alongside token; add way to access role.
- [ ] Update fullstack-app/frontend/src/pages/Login.tsx: Use role from login response or context to navigate dynamically after login (e.g., '/user/dashboard' for 'user', etc.); handle social callback similarly (fetch user if needed).
- [ ] Add or update /api/user endpoint in routes/api.php if missing (protected, returns current user with role) for social login role fetch.
- [ ] Test: Register with each role, verify role saved in DB, login redirects to correct dashboard, RoleGuard enforces access.
