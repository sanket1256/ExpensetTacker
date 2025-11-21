# ExpenseFlow Design System

## Overview
Modern, professional UI/UX design with focus on usability, accessibility, and visual appeal.

## Color Palette

### Primary Colors
- **Primary**: `#6366f1` (Indigo) - Main brand color
- **Primary Dark**: `#4f46e5` - Hover states
- **Secondary**: `#8b5cf6` (Purple) - Accent color
- **Accent**: `#ec4899` (Pink) - Highlights

### Semantic Colors
- **Success**: `#10b981` (Green) - Income, positive actions
- **Warning**: `#f59e0b` (Amber) - Alerts
- **Danger**: `#ef4444` (Red) - Expense, delete actions

### Neutral Colors
- **Background Dark**: `#0f172a` - Main background
- **Background Darker**: `#020617` - Footer, deep sections
- **Card Background**: `#1e293b` - Cards, modals
- **Card Hover**: `#334155` - Interactive states

### Text Colors
- **Text Primary**: `#f1f5f9` - Main text
- **Text Secondary**: `#94a3b8` - Secondary text
- **Text Muted**: `#64748b` - Disabled, placeholder

## Typography

### Font Family
- **Primary**: Inter (Google Fonts)
- **Fallback**: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif

### Font Weights
- Light: 300
- Regular: 400
- Medium: 500
- Semibold: 600
- Bold: 700
- Extrabold: 800

### Font Sizes
- **Hero**: 3.5rem (56px)
- **H1**: 2.5rem (40px)
- **H2**: 2rem (32px)
- **H3**: 1.5rem (24px)
- **Body Large**: 1.25rem (20px)
- **Body**: 1rem (16px)
- **Small**: 0.875rem (14px)

## Spacing

### Border Radius
- **Small**: 8px
- **Medium**: 12px
- **Large**: 16px
- **XLarge**: 24px
- **Full**: 50px (pills, avatars)

### Shadows
- **Small**: `0 1px 2px 0 rgba(0, 0, 0, 0.05)`
- **Medium**: `0 4px 6px -1px rgba(0, 0, 0, 0.1)`
- **Large**: `0 10px 15px -3px rgba(0, 0, 0, 0.1)`
- **XLarge**: `0 20px 25px -5px rgba(0, 0, 0, 0.1)`

## Components

### Buttons

#### Primary Button
- Background: Linear gradient (primary → secondary)
- Color: White
- Padding: 1rem 2rem
- Border radius: 12px
- Shadow: `0 4px 12px rgba(99, 102, 241, 0.3)`
- Hover: Lift effect (-2px translateY)

#### Secondary Button
- Background: Card background
- Border: 1px solid border color
- Color: Text primary
- Hover: Border changes to primary color

### Cards
- Background: `rgba(30, 41, 59, 0.8)`
- Backdrop filter: blur(20px)
- Border: 1px solid border color
- Border radius: 16px
- Padding: 1.5rem
- Hover: Lift effect + border color change

### Inputs
- Background: `rgba(15, 23, 42, 0.5)`
- Border: 1px solid border color
- Border radius: 12px
- Padding: 0.875rem 1rem
- Focus: Border changes to primary + glow effect

### Badges
- Border radius: 50px (pill shape)
- Padding: 0.25rem 0.75rem
- Font size: 0.875rem
- Background: Transparent with colored border

## Animations

### Transitions
- Default: `all 0.3s ease`
- Fast: `all 0.2s ease`
- Slow: `all 0.5s ease`

### Keyframe Animations

#### Fade In
```css
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(-20px); }
  to { opacity: 1; transform: translateY(0); }
}
```

#### Float
```css
@keyframes float {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-20px); }
}
```

#### Gradient Shift
```css
@keyframes gradientShift {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.7; }
}
```

## Layout

### Max Width
- Content: 1280px
- Dashboard: 1400px

### Breakpoints
- Mobile: < 480px
- Tablet: < 768px
- Desktop: < 1024px
- Large: > 1280px

### Grid
- Summary cards: `repeat(auto-fit, minmax(280px, 1fr))`
- Feature cards: `repeat(auto-fit, minmax(320px, 1fr))`
- Charts: `repeat(auto-fit, minmax(400px, 1fr))`

## Accessibility

### Focus States
- Visible outline with primary color
- Box shadow: `0 0 0 3px rgba(99, 102, 241, 0.1)`

### Color Contrast
- All text meets WCAG AA standards
- Minimum contrast ratio: 4.5:1

### Interactive Elements
- Minimum touch target: 44x44px
- Clear hover states
- Keyboard navigation support

## Best Practices

### Performance
- Use CSS transforms for animations (GPU accelerated)
- Backdrop filter for glassmorphism effects
- Lazy load images and heavy content

### Responsiveness
- Mobile-first approach
- Flexible grid layouts
- Touch-friendly interface

### User Experience
- Clear visual hierarchy
- Consistent spacing
- Intuitive navigation
- Immediate feedback on actions
- Loading states for async operations

## Icons
- Use inline SVG for better control
- Stroke width: 2px
- Size: 20px (small), 32px (medium), 64px (large)
- Color: currentColor for theme consistency

## Gradients

### Primary Gradient
```css
background: linear-gradient(135deg, #6366f1, #8b5cf6);
```

### Success Gradient
```css
background: linear-gradient(135deg, #10b981, #059669);
```

### Danger Gradient
```css
background: linear-gradient(135deg, #ef4444, #dc2626);
```

## Implementation Notes

1. All colors use CSS custom properties (variables)
2. Consistent spacing using rem units
3. Smooth transitions on all interactive elements
4. Glassmorphism effects with backdrop-filter
5. Animated backgrounds for visual interest
6. Progress indicators for multi-step forms
7. Empty states with helpful messaging
8. Responsive design for all screen sizes

---

**Version**: 2.0  
**Last Updated**: November 2025  
**Design System**: ExpenseFlow Modern UI
