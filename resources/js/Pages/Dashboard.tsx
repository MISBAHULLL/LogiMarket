/**
 * Dashboard Page
 * 
 * Main dashboard untuk user yang sudah login
 * 
 * Features:
 * - Welcome message dengan nama user
 * - Statistics cards (Orders, Revenue, Customers, Growth)
 * - Recent activity section
 * - Responsive grid layout
 */

import AppLayout from '@/Layouts/AppLayout'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card'
import { PageProps } from '@/types'
import { Button } from '@/components/ui/button'

export default function Dashboard({ auth }: PageProps) {
  // Sample statistics data
  const stats = [
    { 
      title: 'Total Orders', 
      value: '24', 
      icon: '📦', 
      trend: '+12%',
      trendUp: true,
      description: 'from last month'
    },
    { 
      title: 'Revenue', 
      value: '$12,345', 
      icon: '💵', 
      trend: '+8%',
      trendUp: true,
      description: 'from last month'
    },
    { 
      title: 'Customers', 
      value: '156', 
      icon: '👥', 
      trend: '+23%',
      trendUp: true,
      description: 'from last month'
    },
    { 
      title: 'Growth', 
      value: '32%', 
      icon: '📈', 
      trend: '+5%',
      trendUp: true,
      description: 'from last month'
    },
  ]

  // Sample recent orders
  const recentOrders = [
    { id: 'ORD-001', customer: 'John Doe', status: 'Delivered', amount: '$234' },
    { id: 'ORD-002', customer: 'Jane Smith', status: 'In Transit', amount: '$567' },
    { id: 'ORD-003', customer: 'Bob Johnson', status: 'Processing', amount: '$890' },
  ]

  return (
    <AppLayout title="Dashboard" auth={auth}>
      <div className="space-y-6">
        {/* Header */}
        <div className="flex items-center justify-between">
          <div>
            <h1 className="text-3xl font-bold tracking-tight">
              Welcome back, {auth.user?.name}! 👋
            </h1>
            <p className="text-muted-foreground mt-1">
              Here's what's happening with your logistics today.
            </p>
          </div>
          <Button>
            📦 New Order
          </Button>
        </div>

        {/* Stats Grid */}
        <div className="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
          {stats.map((stat) => (
            <Card key={stat.title} className="hover:shadow-lg transition-shadow">
              <CardHeader className="flex flex-row items-center justify-between pb-2">
                <CardTitle className="text-sm font-medium text-muted-foreground">
                  {stat.title}
                </CardTitle>
                <span className="text-xl">{stat.icon}</span>
              </CardHeader>
              <CardContent>
                <div className="text-2xl font-bold">{stat.value}</div>
                <p className="text-xs text-muted-foreground mt-1">
                  <span className={stat.trendUp ? 'text-green-600' : 'text-red-600'}>
                    {stat.trend}
                  </span>{' '}
                  {stat.description}
                </p>
              </CardContent>
            </Card>
          ))}
        </div>

        {/* Recent Activity */}
        <div className="grid gap-4 md:grid-cols-2">
          {/* Recent Orders */}
          <Card>
            <CardHeader>
              <CardTitle>Recent Orders</CardTitle>
              <CardDescription>Your latest logistics orders</CardDescription>
            </CardHeader>
            <CardContent>
              <div className="space-y-4">
                {recentOrders.map((order) => (
                  <div key={order.id} className="flex items-center justify-between">
                    <div>
                      <p className="font-medium">{order.id}</p>
                      <p className="text-sm text-muted-foreground">{order.customer}</p>
                    </div>
                    <div className="text-right">
                      <p className="font-medium">{order.amount}</p>
                      <p className="text-sm text-muted-foreground">{order.status}</p>
                    </div>
                  </div>
                ))}
              </div>
              <Button variant="ghost" className="w-full mt-4">
                View All Orders ↗️
              </Button>
            </CardContent>
          </Card>

          {/* Quick Actions */}
          <Card>
            <CardHeader>
              <CardTitle>Quick Actions</CardTitle>
              <CardDescription>Frequently used actions</CardDescription>
            </CardHeader>
            <CardContent className="space-y-2">
              <Button variant="outline" className="w-full justify-start">
                📦 Create New Order
              </Button>
              <Button variant="outline" className="w-full justify-start">
                👥 Manage Customers
              </Button>
              <Button variant="outline" className="w-full justify-start">
                📈 View Reports
              </Button>
              <Button variant="outline" className="w-full justify-start">
                💵 Payment History
              </Button>
            </CardContent>
          </Card>
        </div>
      </div>
    </AppLayout>
  )
}
