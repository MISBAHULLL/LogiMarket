/**
 * Admin Dashboard Page
 * 
 * Main dashboard untuk administrator
 * 
 * Features:
 * - System overview statistics
 * - User activity monitoring
 * - Recent registrations
 * - System health indicators
 */

import AdminLayout from '@/Layouts/AdminLayout'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card'
import { PageProps } from '@/types'
// Icons removed - using emojis instead
import { Button } from '@/components/ui/button'

interface AdminDashboardProps extends PageProps {
  stats?: {
    totalUsers: number
    totalOrders: number
    totalRevenue: string
    activeUsers: number
  }
  recentUsers?: Array<{
    id: number
    name: string
    email: string
    created_at: string
  }>
}

export default function AdminDashboard({ auth, stats, recentUsers }: AdminDashboardProps) {
  // Default stats jika tidak ada dari backend
  const defaultStats = {
    totalUsers: 156,
    totalOrders: 1234,
    totalRevenue: '$45,678',
    activeUsers: 89
  }

  const displayStats = stats || defaultStats

  const systemStats = [
    { 
      title: 'Total Users', 
      value: displayStats.totalUsers.toString(), 
      icon: '👥', 
      trend: '+12%',
      description: 'from last month'
    },
    { 
      title: 'Total Orders', 
      value: displayStats.totalOrders.toString(), 
      icon: '📦', 
      trend: '+23%',
      description: 'from last month'
    },
    { 
      title: 'Total Revenue', 
      value: displayStats.totalRevenue, 
      icon: '💵', 
      trend: '+18%',
      description: 'from last month'
    },
    { 
      title: 'Active Users', 
      value: displayStats.activeUsers.toString(), 
      icon: '⚡', 
      trend: '+5%',
      description: 'online now'
    },
  ]

  // Sample recent users
  const defaultRecentUsers = [
    { id: 1, name: 'John Doe', email: 'john@example.com', created_at: '2024-01-15' },
    { id: 2, name: 'Jane Smith', email: 'jane@example.com', created_at: '2024-01-14' },
    { id: 3, name: 'Bob Johnson', email: 'bob@example.com', created_at: '2024-01-13' },
  ]

  const displayUsers = recentUsers || defaultRecentUsers

  return (
    <AdminLayout title="Admin Dashboard" auth={auth}>
      <div className="space-y-6">
        {/* Header */}
        <div className="flex items-center justify-between">
          <div>
            <h1 className="text-3xl font-bold tracking-tight">
              Admin Dashboard
            </h1>
            <p className="text-muted-foreground mt-1">
              System overview and management
            </p>
          </div>
          <Button>
            ➕ Add New User
          </Button>
        </div>

        {/* System Stats */}
        <div className="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
          {systemStats.map((stat) => (
            <Card key={stat.title} className="hover:shadow-lg transition-shadow">
              <CardHeader className="flex flex-row items-center justify-between pb-2">
                <CardTitle className="text-sm font-medium text-muted-foreground">
                  {stat.title}
                </CardTitle>
                <span className="text-2xl">{stat.icon}</span>
              </CardHeader>
              <CardContent>
                <div className="text-2xl font-bold">{stat.value}</div>
                <p className="text-xs text-muted-foreground mt-1">
                  <span className="text-green-600">{stat.trend}</span>{' '}
                  {stat.description}
                </p>
              </CardContent>
            </Card>
          ))}
        </div>

        {/* Content Grid */}
        <div className="grid gap-4 md:grid-cols-2">
          {/* Recent Users */}
          <Card>
            <CardHeader>
              <CardTitle>Recent Registrations</CardTitle>
              <CardDescription>Latest users who joined the platform</CardDescription>
            </CardHeader>
            <CardContent>
              <div className="space-y-4">
                {displayUsers.map((user) => (
                  <div key={user.id} className="flex items-center justify-between">
                    <div className="flex items-center gap-3">
                      <div className="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                        <span className="text-xl">👤</span>
                      </div>
                      <div>
                        <p className="font-medium">{user.name}</p>
                        <p className="text-sm text-muted-foreground">{user.email}</p>
                      </div>
                    </div>
                    <div className="text-right">
                      <p className="text-sm text-muted-foreground">
                        {new Date(user.created_at).toLocaleDateString()}
                      </p>
                    </div>
                  </div>
                ))}
              </div>
              <Button variant="ghost" className="w-full mt-4">
                View All Users
              </Button>
            </CardContent>
          </Card>

          {/* System Health */}
          <Card>
            <CardHeader>
              <CardTitle>System Health</CardTitle>
              <CardDescription>Current system status and alerts</CardDescription>
            </CardHeader>
            <CardContent className="space-y-4">
              <div className="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                <div className="flex items-center gap-2">
                  <span className="text-xl">✅</span>
                  <span className="font-medium">Server Status</span>
                </div>
                <span className="text-sm text-green-600 font-semibold">Healthy</span>
              </div>
              
              <div className="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                <div className="flex items-center gap-2">
                  <span className="text-xl">🗄️</span>
                  <span className="font-medium">Database</span>
                </div>
                <span className="text-sm text-green-600 font-semibold">Connected</span>
              </div>
              
              <div className="flex items-center justify-between p-3 bg-yellow-50 rounded-lg">
                <div className="flex items-center gap-2">
                  <span className="text-xl">⚠️</span>
                  <span className="font-medium">Disk Space</span>
                </div>
                <span className="text-sm text-yellow-600 font-semibold">75% Used</span>
              </div>
              
              <Button variant="outline" className="w-full">
                View System Logs
              </Button>
            </CardContent>
          </Card>
        </div>

        {/* Quick Actions */}
        <Card>
          <CardHeader>
            <CardTitle>Quick Actions</CardTitle>
            <CardDescription>Common administrative tasks</CardDescription>
          </CardHeader>
          <CardContent>
            <div className="grid grid-cols-2 md:grid-cols-4 gap-4">
              <Button variant="outline" className="h-20 flex-col">
                <span className="text-2xl mb-2">👥</span>
                <span className="text-sm">Manage Users</span>
              </Button>
              <Button variant="outline" className="h-20 flex-col">
                <span className="text-2xl mb-2">📦</span>
                <span className="text-sm">View Orders</span>
              </Button>
              <Button variant="outline" className="h-20 flex-col">
                <span className="text-2xl mb-2">📊</span>
                <span className="text-sm">Analytics</span>
              </Button>
              <Button variant="outline" className="h-20 flex-col">
                <span className="text-2xl mb-2">📋</span>
                <span className="text-sm">System Logs</span>
              </Button>
            </div>
          </CardContent>
        </Card>
      </div>
    </AdminLayout>
  )
}
