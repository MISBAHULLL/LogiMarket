/**
 * Inertia.js Application Entry Point
 * 
 * This file initializes the Inertia.js React application.
 * Inertia allows us to build SPAs using server-side routing and controllers.
 * 
 * Flow:
 * 1. Laravel routes return Inertia responses
 * 2. Inertia renders React components with props from Laravel
 * 3. React handles UI, Inertia handles navigation without full page reloads
 */

import '../css/app.css'
import { createRoot } from 'react-dom/client'
import { createInertiaApp } from '@inertiajs/react'
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers'
import { QueryClient, QueryClientProvider } from '@tanstack/react-query'

// Initialize React Query client for data fetching and caching
const queryClient = new QueryClient({
  defaultOptions: {
    queries: {
      staleTime: 1000 * 60 * 5, // Data stays fresh for 5 minutes
      refetchOnWindowFocus: false, // Don't refetch on window focus
    },
  },
})

const appName = import.meta.env.VITE_APP_NAME || 'Logistics Market'

createInertiaApp({
  title: (title) => `${title} - ${appName}`,
  
  /**
   * Dynamically resolve page components
   * Pages are stored in resources/js/Pages directory
   * Example: 'Auth/Login' resolves to resources/js/Pages/Auth/Login.tsx
   */
  resolve: (name) =>
    resolvePageComponent(
      `./Pages/${name}.tsx`,
      import.meta.glob('./Pages/**/*.tsx')
    ),
  
  /**
   * Setup the Inertia app with React Query provider
   * This wraps all pages with QueryClientProvider for data fetching
   */
  setup({ el, App, props }) {
    const root = createRoot(el)

    root.render(
      <QueryClientProvider client={queryClient}>
        <App {...props} />
      </QueryClientProvider>
    )
  },
  
  /**
   * Progress bar configuration
   * Shows loading indicator during page transitions
   */
  progress: {
    color: '#4B5563', // Tailwind gray-600
    showSpinner: true,
  },
})
