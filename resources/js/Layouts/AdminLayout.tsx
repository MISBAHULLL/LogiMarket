/**
 * Admin Layout Component
 * 
 * Layout khusus untuk admin panel
 * 
 * Features:
 * - Admin-specific sidebar menu
 * - User management navigation
 * - System settings access
 * - Admin badge
 */

import { PropsWithChildren, useState } from 'react'
import { Head, Link, router } from '@inertiajs/react'
import { Button } from '@/components/ui/button'
import { 
  Menu, 
  X, 
  LayoutDashboard, 
  Users, 
  Settings, 
  LogOut,
  Bell,
  Search,
  Package,
  ShieldCheck,
  BarChart3,
  FileText
} from 'lucide-react'
import { PageProps } from '@/types'

interface AdminLayoutProps extends PropsWithChildren {
  title?: string
  auth: PageProps['auth']
}

export default function AdminLayout({ children, title, auth }: AdminLayoutProps) {
  const [sidebarOpen, setSidebarOpen] = useState(false)

  const handleLogout = () => {
    router.post('/logout')
  }

  return (
    <>
      {title && <Head title={title} />}
      
      <div className="min-h-screen bg-background">
        {/* Admin Navbar */}
        <nav className="sticky top-0 z-50 w-full border-b bg-card shadow-sm">
          <div className="flex h-16 items-center px-4 gap-4">
            <Button
              variant="ghost"
              size="icon"
              className="md:hidden"
              onClick={() => setSidebarOpen(!sidebarOpen)}
            >
              {sidebarOpen ? <X className="h-5 w-5" /> : <Menu className="h-5 w-5" />}
            </Button>

            {/* Logo with Admin Badge */}
            <Link href="/admin/dashboard" className="flex items-center gap-2">
              <ShieldCheck className="h-6 w-6 text-primary" />
              <div className="hidden sm:block">
                <span className="font-bold text-xl">Logistics Market</span>
                <span className="ml-2 text-xs bg-primary text-primary-foreground px-2 py-1 rounded">ADMIN</span>
              </div>
            </Link>

            {/* Search */}
            <div className="flex-1 max-w-md hidden md:block">
              <div className="relative">
                <Search className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                <input
                  type="search"
                  placeholder="Search users, orders..."
                  className="w-full pl-10 pr-4 py-2 rounded-md border bg-background text-sm focus:outline-none focus:ring-2 focus:ring-ring"
                />
              </div>
            </div>

            {/* Right side */}
            <div className="ml-auto flex items-center gap-2">
              <Button variant="ghost" size="icon" className="relative">
                <Bell className="h-5 w-5" />
                <span className="absolute top-1 right-1 h-2 w-2 bg-red-500 rounded-full"></span>
              </Button>
              
              <div className="flex items-center gap-2 border-l pl-2">
                <div className="hidden md:block text-right">
                  <p className="text-sm font-medium">{auth.user?.name}</p>
                  <p className="text-xs text-primary font-semibold">Administrator</p>
                </div>
                <Button variant="ghost" size="icon" onClick={handleLogout} title="Logout">
                  <LogOut className="h-5 w-5" />
                </Button>
              </div>
            </div>
          </div>
        </nav>

        <div className="flex">
          {/* Admin Sidebar */}
          <aside className={`
            fixed md:sticky top-16 left-0 z-40 h-[calc(100vh-4rem)] w-64 
            border-r bg-card transition-transform duration-200 ease-in-out
            ${sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'}
          `}>
            <nav className="p-4 space-y-2">
              <div className="text-xs font-semibold text-muted-foreground uppercase mb-2">
                Main Menu
              </div>
              
              <Link href="/admin/dashboard">
                <Button variant="ghost" className="w-full justify-start">
                  <LayoutDashboard className="mr-2 h-4 w-4" />
                  Dashboard
                </Button>
              </Link>
              
              <Link href="/admin/users">
                <Button variant="ghost" className="w-full justify-start">
                  <Users className="mr-2 h-4 w-4" />
                  Users Management
                </Button>
              </Link>
              
              <Link href="/admin/orders">
                <Button variant="ghost" className="w-full justify-start">
                  <Package className="mr-2 h-4 w-4" />
                  Orders
                </Button>
              </Link>
              
              <Link href="/admin/reports">
                <Button variant="ghost" className="w-full justify-start">
                  <BarChart3 className="mr-2 h-4 w-4" />
                  Reports
                </Button>
              </Link>
              
              <div className="text-xs font-semibold text-muted-foreground uppercase mt-4 mb-2">
                System
              </div>
              
              <Link href="/admin/logs">
                <Button variant="ghost" className="w-full justify-start">
                  <FileText className="mr-2 h-4 w-4" />
                  Activity Logs
                </Button>
              </Link>
              
              <Link href="/admin/settings">
                <Button variant="ghost" className="w-full justify-start">
                  <Settings className="mr-2 h-4 w-4" />
                  Settings
                </Button>
              </Link>
            </nav>
          </aside>

          {/* Overlay */}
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
