/**
 * TypeScript Type Definitions
 * 
 * Centralized type definitions for type safety across the application
 */

/**
 * User model from Laravel backend
 * Represents authenticated user data
 */
export interface User {
  id: number
  name: string
  email: string
  email_verified_at: string | null
  provider: string | null
  provider_id: string | null
  role?: 'admin' | 'vendor' | 'user'
  created_at: string
  updated_at: string
}

/**
 * Page props passed from Laravel to Inertia
 * These props are available on every page
 */
export interface PageProps {
  auth: {
    user: User | null
  }
  flash: {
    success?: string
    error?: string
    info?: string
  }
  errors: Record<string, string>
}

/**
 * Form validation errors from Laravel
 */
export interface ValidationErrors {
  [key: string]: string[]
}

/**
 * API Response structure
 */
export interface ApiResponse<T = any> {
  success: boolean
  message?: string
  data?: T
  errors?: ValidationErrors
}
