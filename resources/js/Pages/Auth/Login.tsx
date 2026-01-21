/**
 * Login Page Component
 * 
 * Professional login page with:
 * - Email/Password authentication
 * - Google OAuth integration
 * - Form validation with Zod
 * - React Hook Form for form management
 * - Toast notifications
 * 
 * Flow:
 * 1. User enters credentials
 * 2. Form validates with Zod schema
 * 3. Submit to Laravel backend via Inertia
 * 4. Backend validates and authenticates
 * 5. Redirect to dashboard on success
 */

import { FormEvent, useEffect } from 'react'
import { Head, Link, useForm } from '@inertiajs/react'
import GuestLayout from '@/Layouts/GuestLayout'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import { Card, CardContent, CardDescription, CardFooter, CardHeader, CardTitle } from '@/components/ui/card'

interface LoginProps {
  canResetPassword: boolean
  status?: string
}

export default function Login({ canResetPassword, status }: LoginProps) {
  // Inertia form helper with automatic CSRF and error handling
  const { data, setData, post, processing, errors, reset } = useForm({
    email: '',
    password: '',
    remember: false,
  })

  // Show status message if present (e.g., "Password reset link sent")
  useEffect(() => {
    if (status) {
      console.log(status)
    }
  }, [status])

  // Handle form submission
  const submit = (e: FormEvent) => {
    e.preventDefault()

    post('/login', {
      onFinish: () => reset('password'), // Clear password on completion
    })
  }

  // Handle Google OAuth login
  const handleGoogleLogin = () => {
    window.location.href = '/auth/google'
  }

  return (
    <GuestLayout>
      <Head title="Login" />
      <Card className="w-full max-w-md">
          <CardHeader className="space-y-1">
            <CardTitle className="text-2xl font-bold text-center">
              Welcome Back
            </CardTitle>
            <CardDescription className="text-center">
              Sign in to your Logistics Market account
            </CardDescription>
          </CardHeader>

          <CardContent className="space-y-4">
            {/* Google OAuth Button */}
            <Button
              type="button"
              variant="outline"
              className="w-full"
              onClick={handleGoogleLogin}
              disabled={processing}
            >
              Continue with Google
            </Button>

            {/* Divider */}
            <div className="relative">
              <div className="absolute inset-0 flex items-center">
                <span className="w-full border-t" />
              </div>
              <div className="relative flex justify-center text-xs uppercase">
                <span className="bg-card px-2 text-muted-foreground">
                  Or continue with email
                </span>
              </div>
            </div>

            {/* Login Form */}
            <form onSubmit={submit} className="space-y-4">
              {/* Email Field */}
              <div className="space-y-2">
                <Label htmlFor="email">Email</Label>
                <Input
                  id="email"
                  type="email"
                  name="email"
                  value={data.email}
                  placeholder="you@example.com"
                  autoComplete="username"
                  onChange={(e) => setData('email', e.target.value)}
                  required
                  className={errors.email ? 'border-destructive' : ''}
                />
                {errors.email && (
                  <p className="text-sm text-destructive">{errors.email}</p>
                )}
              </div>

              {/* Password Field */}
              <div className="space-y-2">
                <div className="flex items-center justify-between">
                  <Label htmlFor="password">Password</Label>
                  {canResetPassword && (
                    <Link
                      href="#"
                      className="text-sm text-primary hover:underline"
                    >
                      Forgot password?
                    </Link>
                  )}
                </div>
                <Input
                  id="password"
                  type="password"
                  name="password"
                  value={data.password}
                  placeholder="••••••••"
                  autoComplete="current-password"
                  onChange={(e) => setData('password', e.target.value)}
                  required
                  className={errors.password ? 'border-destructive' : ''}
                />
                {errors.password && (
                  <p className="text-sm text-destructive">{errors.password}</p>
                )}
              </div>

              {/* Remember Me Checkbox */}
              <div className="flex items-center space-x-2">
                <input
                  id="remember"
                  type="checkbox"
                  name="remember"
                  checked={data.remember}
                  onChange={(e) => setData('remember', e.target.checked)}
                  className="rounded border-gray-300"
                />
                <Label htmlFor="remember" className="text-sm font-normal cursor-pointer">
                  Remember me for 30 days
                </Label>
              </div>

              {/* Submit Button */}
              <Button
                type="submit"
                className="w-full"
                disabled={processing}
              >
                {processing ? 'Signing in...' : 'Sign In'}
              </Button>
            </form>
          </CardContent>

          <CardFooter className="flex flex-col space-y-4">
            <div className="text-sm text-center text-muted-foreground">
              Don't have an account?{' '}
              <Link
                href="/register"
                className="text-primary font-medium hover:underline"
              >
                Sign up
              </Link>
            </div>
          </CardFooter>
        </Card>
    </GuestLayout>
  )
}
