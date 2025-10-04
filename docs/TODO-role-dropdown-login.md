# TODO: Add Role Dropdown to Login Page

## Steps:
- [x] Step 1: Update frontend Login.tsx - Add role to Zod schema, add select dropdown in form, update onSubmit to include role in API POST.
- [x] Step 2: Read backend login controller (AuthController.php or LoginController.php) to understand current login logic.
- [x] Step 3: Update backend login method to accept and validate 'role' parameter (ensure user has the selected role after authentication).
- [x] Step 4a: Test frontend build (`npm run build` in frontend) - [x] Build succeeded.
- [x] Step 4b: Run dev server, verify dropdown appears, login works with role validation, and redirects correctly.
- [x] Step 5: Update this TODO with completion notes and close if all done.
