/**
 * App Layout Component
 * 
 * Layout utama untuk user yang sudah login
 * 
 * Features:
 * - Sticky navbar dengan logo dan user menu
 * - Collapsible sidebar untuk navigasi
 * - Responsive mobile menu
 * - Logout functionality
 * - Search bar
 * - Notifications bell
 */

import { PropsWithChildren, useState } from 'react'
import { Head, Link, router } from '@inertiajs/react'
import { Button } from '@/components/ui/button'
import { 
  Menu, 
  X, 
  Home, 
  User, 
  Settings, 
  LogOut,
  Bell,
  Search,
  Package
} from 'lucide-react'
import { PageProps } from '@/types'

interface AppLayoutProps extends PropsWithChildren {
  title?: string
  auth: PageProps['auth']
}

export default function AppLayout({ children, title, auth }: AppLayoutProps) {
  const [sidebarOpen, setSidebarOpen] = useState(false)

  // Handle logout
  const handleLogout = () => {
    router.post('/logout')
  }

  return (
    <>
      {title && <Head title={title} />}
      
      <div className="min-h-screen bg-background">
        {/* Navbar */}
        <nav className="sticky top-0 z-50 w-full border-b bg-card shadow-sm">
          <div className="flex h-16 items-center px-4 gap-4">
            {/* Mobile menu button */}
            <Button
              variant="ghost"
              size="icon"
              className="md:hidden"
              onClick={() => setSidebarOpen(!sidebarOpen)}
            >
              {sidebarOpen ? <X className="h-5 w-5" /> : <Menu className="h-5 w-5" />}
            </Button>

            {/* Logo */}
            <Link href="/dashboard" className="flex items-center gap-2">
              <Package className="h-6 w-6 text-primary" />
              <span className="font-bold text-xl hidden sm:block">Logistics Market</span>
            </Link>

            {/* Search bar - Desktop only */}
            <div className="flex-1 max-w-md hidden md:block">
              <div className="relative">
                <Search className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                <input
                  type="search"
                  placeholder="Search..."
                  className="w-full pl-10 pr-4 py-2 rounded-md border bg-background text-sm focus:outline-none focus:ring-2 focus:ring-ring"
                />
              </div>
            </div>

            {/* Right side */}
            <div className="ml-auto flex items-center gap-2">
              {/* Notifications */}
              <Button variant="ghost" size="icon" className="relative">
                <Bell className="h-5 w-5" />
                <span className="absolute top-1 right-1 h-2 w-2 bg-red-500 rounded-full"></span>
              </Button>
              
              {/* User menu */}
              <div className="flex items-center gap-2 border-l pl-2">
                <div className="hidden md:block text-right">
                  <p className="text-sm font-medium">{auth.user?.name}</p>
                  <p className="text-xs text-muted-foreground">{auth.user?.role || 'User'}</p>
                </div>
                <Button variant="ghost" size="icon" onClick={handleLogout} title="Logout">
                  <LogOut className="h-5 w-5" />
                </Button>
              </div>
            </div>
          </div>
        </nav>

        <div className="flex">
          {/* Sidebar */}
          <aside className={`
            fixed md:sticky top-16 left-0 z-40 h-[calc(100vh-4rem)] w-64 
            border-r bg-card transition-transform duration-200 ease-in-out
            ${sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'}
          `}>
            <nav className="p-4 space-y-2">
              <Link href="/dashboard">
                <Button 
                  variant="ghost" 
                  className="w-full justify-start"
                >
                  <Home className="mr-2 h-4 w-4" />
                  Dashboard
                </Button>
              </Link>
              
              <Link href="/profile">
                <Button 
                  variant="ghost" 
                  className="w-full justify-start"
                >
                  <User className="mr-2 h-4 w-4" />
                  Profile
                </Button>
              </Link>
              
              <Button 
                variant="ghost" 
                className="w-full justify-start"
              >
                <Settings className="mr-2 h-4 w-4" />
                Settings
              </Button>
            </nav>
          </aside>

          {/* Overlay for mobile */}
          {sidebarOpen && (
            <div 
              className="fixed inset-0 bg-black/50 z-30 md:hidden"
              onClick={() => setSidebarOpen(false)}
            />
          )}

          {/* Main content */}
          <main className="flex-1 p-6">
            {children}
          </main>
        </div>
      </div>
    </>
  )
}
