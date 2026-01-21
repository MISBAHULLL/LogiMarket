# UI Component Library

Complete shadcn-style UI component library for Logistics Market.

## 📦 Components (21 Total)

### Form Components
1. **Button** - Multiple variants (default, destructive, outline, ghost, link), sizes, loading states
2. **Input** - Text input with validation support
3. **Textarea** - Multi-line text input
4. **Label** - Form labels
5. **Checkbox** - Checkbox with optional label
6. **Switch** - Toggle switch
7. **Select** - Dropdown select with search
8. **Form** - Form context with validation (react-hook-form)

### Layout Components
9. **Card** - Card container with header, content, footer
10. **Separator** - Horizontal/vertical divider
11. **Tabs** - Tabbed interface

### Feedback Components
12. **Alert** - Alert messages (default, destructive, success, warning)
13. **Toast** - Toast notification
14. **Toaster** - Toast notification provider
15. **Skeleton** - Loading skeleton
16. **Badge** - Status badges (default, secondary, destructive, outline)

### Overlay Components
17. **Dialog** - Modal dialog
18. **DropdownMenu** - Dropdown menu

### Data Display
19. **Table** - Data table with header, body, footer
20. **Avatar** - User avatar with fallback

### Utility
21. **index.ts** - Barrel export for all components

## 🎨 Usage Examples

### Button
```tsx
import { Button } from "@/components/ui/button"

<Button variant="default" size="md">Click me</Button>
<Button variant="destructive" size="sm">Delete</Button>
<Button variant="outline" loading>Loading...</Button>
```

### Card
```tsx
import { Card, CardHeader, CardTitle, CardContent, CardFooter } from "@/components/ui/card"

<Card>
  <CardHeader>
    <CardTitle>Card Title</CardTitle>
  </CardHeader>
  <CardContent>
    Card content goes here
  </CardContent>
  <CardFooter>
    <Button>Action</Button>
  </CardFooter>
</Card>
```

### Form with Validation
```tsx
import { Form, FormField, FormItem, FormLabel, FormControl, FormMessage } from "@/components/ui/form"
import { Input } from "@/components/ui/input"
import { useForm } from "react-hook-form"

const form = useForm()

<Form {...form}>
  <FormField
    control={form.control}
    name="email"
    render={({ field }) => (
      <FormItem>
        <FormLabel>Email</FormLabel>
        <FormControl>
          <Input type="email" {...field} />
        </FormControl>
        <FormMessage />
      </FormItem>
    )}
  />
</Form>
```

### Toast Notifications
```tsx
import { useToast } from "@/components/ui/toaster"

const { addToast } = useToast()

addToast({
  message: "Success!",
  variant: "success",
  duration: 3000
})
```

### Dialog
```tsx
import { Dialog, DialogTrigger, DialogContent, DialogHeader, DialogTitle } from "@/components/ui/dialog"

<Dialog>
  <DialogTrigger asChild>
    <Button>Open Dialog</Button>
  </DialogTrigger>
  <DialogContent>
    <DialogHeader>
      <DialogTitle>Dialog Title</DialogTitle>
    </DialogHeader>
    <p>Dialog content</p>
  </DialogContent>
</Dialog>
```

### Table
```tsx
import { Table, TableHeader, TableBody, TableRow, TableHead, TableCell } from "@/components/ui/table"

<Table>
  <TableHeader>
    <TableRow>
      <TableHead>Name</TableHead>
      <TableHead>Email</TableHead>
    </TableRow>
  </TableHeader>
  <TableBody>
    <TableRow>
      <TableCell>John Doe</TableCell>
      <TableCell>john@example.com</TableCell>
    </TableRow>
  </TableBody>
</Table>
```

### Tabs
```tsx
import { Tabs, TabsList, TabsTrigger, TabsContent } from "@/components/ui/tabs"

<Tabs defaultValue="tab1">
  <TabsList>
    <TabsTrigger value="tab1">Tab 1</TabsTrigger>
    <TabsTrigger value="tab2">Tab 2</TabsTrigger>
  </TabsList>
  <TabsContent value="tab1">Content 1</TabsContent>
  <TabsContent value="tab2">Content 2</TabsContent>
</Tabs>
```

### Dropdown Menu
```tsx
import { DropdownMenu, DropdownMenuTrigger, DropdownMenuContent, DropdownMenuItem } from "@/components/ui/dropdown-menu"

<DropdownMenu>
  <DropdownMenuTrigger asChild>
    <Button>Open Menu</Button>
  </DropdownMenuTrigger>
  <DropdownMenuContent>
    <DropdownMenuItem>Item 1</DropdownMenuItem>
    <DropdownMenuItem>Item 2</DropdownMenuItem>
  </DropdownMenuContent>
</DropdownMenu>
```

## 🎯 Features

- ✅ Fully typed with TypeScript
- ✅ Accessible (ARIA attributes)
- ✅ Responsive design
- ✅ Customizable with Tailwind CSS
- ✅ Consistent API across components
- ✅ Loading states
- ✅ Error states
- ✅ Disabled states
- ✅ Dark mode ready (with Tailwind config)

## 🛠️ Customization

All components accept `className` prop for custom styling:

```tsx
<Button className="bg-purple-600 hover:bg-purple-700">
  Custom Button
</Button>
```

## 📚 Dependencies

- React 18+
- Tailwind CSS v4
- @radix-ui/react-label (for Form components)
- @radix-ui/react-slot (for Form components)
- react-hook-form (for Form validation)

## 🔧 Utility Functions

Located in `@/lib/utils.ts`:

- `cn()` - Class name merger (clsx + tailwind-merge)
- `formatDate()` - Date formatter
- `debounce()` - Debounce function

## 📖 Best Practices

1. **Import from barrel export**:
   ```tsx
   import { Button, Card, Input } from "@/components/ui"
   ```

2. **Use with react-hook-form for forms**:
   ```tsx
   import { useForm } from "react-hook-form"
   import { Form, FormField } from "@/components/ui"
   ```

3. **Wrap app with ToasterProvider**:
   ```tsx
   import { ToasterProvider } from "@/components/ui/toaster"
   
   <ToasterProvider>
     <App />
   </ToasterProvider>
   ```

4. **Customize with Tailwind classes**:
   ```tsx
   <Card className="max-w-md mx-auto">
     {/* content */}
   </Card>
   ```

## 🚀 Performance

- Components are tree-shakeable
- Minimal bundle size impact
- No runtime CSS-in-JS overhead
- Optimized with React.memo where needed

## 🔒 Accessibility

All components follow WAI-ARIA guidelines:
- Proper ARIA labels
- Keyboard navigation
- Focus management
- Screen reader support

---

**Built with ❤️ for Logistics Market**
