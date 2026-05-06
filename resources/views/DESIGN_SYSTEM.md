# LMS Modern UI System - Design System Reference

## 📐 Design Principles

### 1. **Minimalism**

- Clean, uncluttered layouts
- Remove unnecessary visual elements
- Focus on content hierarchy
- Generous whitespace

### 2. **Consistency**

- Uniform spacing patterns (py-12 px-6 for sections, p-5 for cards)
- Standardized component sizes
- Color palette adherence
- Typography hierarchy

### 3. **Clear Hierarchy**

- **Headings**: text-2xl/text-3xl font-bold
- **Body**: text-base text-gray-600
- **Small**: text-sm text-gray-400

### 4. **User-Friendly**

- Clear CTAs
- Intuitive navigation
- Accessible focus states
- Responsive design

---

## 🎨 Color Palette

| Purpose    | Color  | Class                              |
| ---------- | ------ | ---------------------------------- |
| Primary    | Blue   | `bg-blue-500`, `text-blue-600`     |
| Secondary  | Gray   | `bg-gray-100`, `text-gray-700`     |
| Success    | Green  | `bg-green-100`, `text-green-700`   |
| Warning    | Yellow | `bg-yellow-100`, `text-yellow-700` |
| Danger     | Red    | `bg-red-500`, `text-red-600`       |
| Background | Gray   | `bg-gray-50`                       |
| Text       | Gray   | `text-gray-900`, `text-gray-600`   |

---

## 🔤 Typography

### Font Family

```
Figtree: 400, 500, 600, 700 weights
```

### Heading Sizes

```
h1: text-3xl md:text-4xl
h2: text-2xl md:text-3xl
h3: text-xl md:text-2xl
body: text-base
small: text-sm
```

---

## 📦 Spacing System

### Section Spacing

```
py-20 md:py-28  // Large sections
py-12 md:py-20  // Standard sections
py-6 md:py-12   // Small sections

px-6             // Horizontal padding
px-4 sm:px-6 lg:px-8  // Responsive padding
```

### Component Spacing

```
Card: p-5
Button: px-6 py-2.5
Input: px-4 py-2.5
Gap: gap-6 or gap-8
```

---

## 🎯 Component Styles

### Cards

```
rounded-xl shadow-sm hover:shadow-md
border border-gray-100
bg-white
transition-all duration-300
```

### Buttons

```
Base: btn-base (px-6 py-2.5 rounded-lg font-semibold)
Primary: btn-primary (blue-500)
Secondary: btn-secondary (gray-100)
Danger: btn-danger (red-500)

Focus: focus:ring-2 focus:ring-offset-2
```

### Inputs

```
w-full px-4 py-2.5
border-gray-300 rounded-lg
focus:border-blue-400 focus:ring-2 focus:ring-blue-400
text-gray-900 placeholder-gray-400
```

### Badges

```
px-3 py-1 rounded-full text-xs font-semibold
Primary: bg-blue-100 text-blue-700
Success: bg-green-100 text-green-700
Warning: bg-yellow-100 text-yellow-700
Danger: bg-red-100 text-red-700
```

---

## 🧩 Reusable Components

### Layout Components

- `<x-container>` - Max-width wrapper (7xl) with padding
- `<x-grid cols="3" gap="8">` - Responsive grid layout
- `<x-section-header title="" subtitle="">` - Section header

### Content Components

- `<x-card>` - Generic card container
- `<x-feature-card>` - Feature showcase card
- `<x-material-card>` - Learning material card
- `<x-class-card>` - Class/course card

### Form Components

- `<x-text-input>` - Text input field
- `<x-input-label>` - Label for input
- `<x-input-error>` - Error message display
- `<x-primary-button>` - Primary action button
- `<x-secondary-button>` - Secondary action button
- `<x-danger-button>` - Destructive action button

### Utility Components

- `<x-alert type="info|success|warning|error">` - Alert box
- `<x-badge type="primary|success|warning|danger">` - Badge label
- `<x-dropdown>` - User dropdown menu

---

## 🎬 Animations & Transitions

### Hover Effects

```
hover:shadow-md          // Shadow on hover
hover:bg-gray-100        // Background change
hover:scale-105          // Slight zoom (for cards)
hover:text-blue-600      // Color change
```

### Transitions

```
transition-all duration-300      // All properties
transition-colors duration-200   // Colors only
ease-in-out, ease-out           // Easing functions
```

### Built-in Animations

```
animate-fade-in    // Fade in effect
animate-slide-up   // Slide up effect
hover-lift        // Scale + translate on hover
```

---

## 📱 Responsive Breakpoints

```
Mobile:  < 768px (default)
Tablet:  md (768px+)
Desktop: lg (1024px+)
Large:   xl (1280px+)
```

### Responsive Patterns

```
grid-cols-1 md:grid-cols-2 lg:grid-cols-3   // 1→2→3 columns
hidden md:flex                                // Hide on mobile
px-4 sm:px-6 lg:px-8                         // Responsive padding
```

---

## 🔄 Common Patterns

### Navigation

```
sticky top-0 z-50 bg-white transition-all
Smooth scroll effect on navbar
Mobile menu with backdrop
```

### Sidebar

```
hidden lg:flex lg:flex-col w-72
Icons + text with gap-3
Active state: bg-blue-50 text-blue-600
User profile footer
```

### Landing Hero

```
py-20 md:py-28
Gradient background: from-blue-50 to-indigo-100
Two-column grid (text + illustration/stats)
CTA buttons (primary + secondary)
```

### Feature Grid

```
grid md:grid-cols-3 gap-8
Icons in rounded boxes
Hover scale effect
Text-center alignment
```

---

## 🚀 Best Practices

1. **Use Container Component**: `<x-container>` for consistent max-width
2. **Use Grid Component**: `<x-grid>` for responsive layouts
3. **Button Consistency**: Always use `btn-primary`, `btn-secondary`, `btn-danger`
4. **Card Styling**: Use `rounded-xl shadow-sm hover:shadow-md` pattern
5. **Spacing**: Follow py-12 px-6 pattern for sections
6. **Typography**: Use font-bold for headings, font-semibold for labels
7. **Focus States**: Always include focus rings on interactive elements
8. **Mobile First**: Design for mobile, enhance for desktop
9. **Accessibility**: Maintain sufficient color contrast (WCAG AA)
10. **Performance**: Use transition classes instead of inline styles

---

## 📋 Component Usage Examples

### Section with Grid

```blade
<x-container>
    <x-section-header title="Features" subtitle="All features" />
    <x-grid cols="3" gap="8">
        @foreach($items as $item)
            <x-feature-card :item="$item" />
        @endforeach
    </x-grid>
</x-container>
```

### Card with Action

```blade
<x-card title="Title" subtitle="Subtitle">
    Content here
    <x-slot name="action">
        <x-primary-button>Action</x-primary-button>
    </x-slot>
</x-card>
```

### Alert Messages

```blade
<x-alert type="success" dismissible>
    Operation completed successfully!
</x-alert>
```

---

## 🎓 Key Updates Applied

✅ Modern navigation with scroll effects
✅ Updated sidebar with lg breakpoint
✅ Improved card designs with hover states
✅ Consistent button styling
✅ Better form input styling
✅ Enhanced landing page layout
✅ Global CSS utilities and animations
✅ Reusable component library
✅ Responsive grid layouts
✅ Smooth transitions and animations

---

## 📚 Future Enhancements

- [ ] Dark mode toggle
- [ ] Skeleton loading states
- [ ] Toast notifications
- [ ] Advanced modal system
- [ ] Data table component
- [ ] Chart components
- [ ] Icon library integration
- [ ] Animation library (Framer Motion equivalent)
