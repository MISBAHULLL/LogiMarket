/**
 * Guest Layout Component
 * 
 * Layout untuk halaman yang tidak memerlukan autentikasi
 * Digunakan untuk: Login, Register, Forgot Password, Email Verification
 * 
 * Features:
 * - Full-screen centered layout
 * - Gradient background
 * - Responsive design
 */

import { PropsWithChildren } from 'react'

export default function GuestLayout({ children }: PropsWithChildren) {
  return (
    <div className="min-h-screen flex items-center justify-center bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800 p-4">
      {children}
    </div>
  )
}
