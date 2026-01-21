/**
 * Admin Users Management Page
 * 
 * Manage all users in the system
 * 
 * Features:
 * - User list with search
 * - User details
 * - Edit/Delete users
 * - Role management
 */

import { useState } from 'react'
import AdminLayout from '@/Layouts/AdminLayout'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { PageProps } from '@/types'
// Icons removed - using emojis instead

interface User {
  id: number
  name: string
  email: string
  role: string
  email_verified_at: string | null
  created_at: string
}

interface UsersPageProps extends PageProps {
  users?: User[]
}

export default function Users({ auth, users }: UsersPageProps) {
  const [searchQuery, setSearchQuery] = useState('')

  // Sample users data
  const defaultUsers: User[] = [
    { id: 1, name: 'John Doe', email: 'john@example.com', role: 'user', email_verified_at: '2024-01-15', created_at: '2024-01-10' },
    { id: 2, name: 'Jane Smith', email: 'jane@example.com', role: 'vendor', email_verified_at: '2024-01-14', created_at: '2024-01-09' },
    { id: 3, name: 'Bob Johnson', email: 'bob@example.com', role: 'user', email_verified_at: null, created_at: '2024-01-13' },
    { id: 4, name: 'Alice Williams', email: 'alice@example.com', role: 'user', email_verified_at: '2024-01-12', created_at: '2024-01-08' },
  ]

  const displayUsers = users || defaultUsers

  // Filter users based on search
  const filteredUsers = displayUsers.filter(user =>
    user.name.toLowerCase().includes(searchQuery.toLowerCase()) ||
    user.email.toLowerCase().includes(searchQuery.toLowerCase())
  )

  const getRoleBadgeColor = (role: string) => {
    switch (role) {
      case 'admin': return 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200'
      case 'vendor': return 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200'
      default: return 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-200'
    }
  }

  return (
    <AdminLayout title="Users Management" auth={auth}>
      <div className="space-y-6">
        {/* Header */}
        <div className="flex items-center justify-between">
          <div>
            <h1 className="text-3xl font-bold tracking-tight">Users Management</h1>
            <p className="text-muted-foreground mt-1">
              Manage all users in the system
            </p>
          </div>
          <Button>
            ➕ Add New User
          </Button>
        </div>

        {/* Stats Cards */}
        <div className="grid gap-4 md:grid-cols-4">
          <Card>
            <CardHeader className="pb-2">
              <CardTitle className="text-sm font-medium text-muted-foreground">
                Total Users
              </CardTitle>
            </CardHeader>
            <CardContent>
              <div className="text-2xl font-bold">{displayUsers.length}</div>
            </CardContent>
          </Card>
          <Card>
            <CardHeader className="pb-2">
              <CardTitle className="text-sm font-medium text-muted-foreground">
                Verified
              </CardTitle>
            </CardHeader>
            <CardContent>
              <div className="text-2xl font-bold">
                {displayUsers.filter(u => u.email_verified_at).length}
              </div>
            </CardContent>
          </Card>
          <Card>
            <CardHeader className="pb-2">
              <CardTitle className="text-sm font-medium text-muted-foreground">
                Vendors
              </CardTitle>
            </CardHeader>
            <CardContent>
              <div className="text-2xl font-bold">
                {displayUsers.filter(u => u.role === 'vendor').length}
              </div>
            </CardContent>
          </Card>
          <Card>
            <CardHeader className="pb-2">
              <CardTitle className="text-sm font-medium text-muted-foreground">
                Admins
              </CardTitle>
            </CardHeader>
            <CardContent>
              <div className="text-2xl font-bold">
                {displayUsers.filter(u => u.role === 'admin').length}
              </div>
            </CardContent>
          </Card>
        </div>

        {/* Users Table */}
        <Card>
          <CardHeader>
            <div className="flex items-center justify-between">
              <div>
                <CardTitle>All Users</CardTitle>
                <CardDescription>A list of all users in the system</CardDescription>
              </div>
              <div className="relative w-64">
                <Input
                  placeholder="🔍 Search users..."
                  value={searchQuery}
                  onChange={(e) => setSearchQuery(e.target.value)}
                />
              </div>
            </div>
          </CardHeader>
          <CardContent>
            <div className="space-y-4">
              {filteredUsers.map((user) => (
                <div 
                  key={user.id} 
                  className="flex items-center justify-between p-4 border rounded-lg hover:bg-accent transition-colors"
                >
                  <div className="flex items-center gap-4">
                    <div className="h-12 w-12 rounded-full bg-primary/10 flex items-center justify-center">
                      <span className="text-lg font-semibold text-primary">
                        {user.name.charAt(0).toUpperCase()}
                      </span>
                    </div>
                    <div>
                      <div className="flex items-center gap-2">
                        <p className="font-medium">{user.name}</p>
                        {user.email_verified_at ? (
                          <span className="text-green-600" title="Verified">✅</span>
                        ) : (
                          <span className="text-red-600" title="Not Verified">❌</span>
                        )}
                      </div>
                      <div className="flex items-center gap-2 mt-1">
                        <span>📧</span>
                        <p className="text-sm text-muted-foreground">{user.email}</p>
                      </div>
                    </div>
                  </div>
                  
                  <div className="flex items-center gap-4">
                    <div className="text-right">
                      <span className={`inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${getRoleBadgeColor(user.role)}`}>
                        🛡️ {user.role}
                      </span>
                      <p className="text-xs text-muted-foreground mt-1">
                        Joined {new Date(user.created_at).toLocaleDateString()}
                      </p>
                    </div>
                    
                    <div className="flex gap-2">
                      <Button variant="ghost" size="sm">
                        ✏️ Edit
                      </Button>
                      <Button variant="ghost" size="sm" className="text-red-600">
                        🗑️ Delete
                      </Button>
                    </div>
                  </div>
                </div>
              ))}
            </div>

            {filteredUsers.length === 0 && (
              <div className="text-center py-8 text-muted-foreground">
                No users found matching your search.
              </div>
            )}
          </CardContent>
        </Card>
      </div>
    </AdminLayout>
  )
}
