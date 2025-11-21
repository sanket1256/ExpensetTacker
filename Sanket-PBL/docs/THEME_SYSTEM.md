# Theme System Documentation - ExpenseFlow

## Overview
ExpenseFlow features a dynamic theme system with 5 beautiful color themes that users can switch between instantly. Themes are saved to localStorage and persist across sessions.

## Available Themes

### 1. 🔵 Indigo Dream (Default)
**Perfect for**: Professional, modern look
- **Primary**: Indigo (#6366f1)
- **Secondary**: Purple (#8b5cf6)
- **Accent**: Pink (#ec4899)
- **Background**: Deep Navy (#0f172a)
- **Use Case**: Default theme, professional and modern

### 2. 🌊 Ocean Blue
**Perfect for**: Calm, refreshing experience
- **Primary**: Sky Blue (#0ea5e9)
- **Secondary**: Cyan (#06b6d4)
- **Accent**: Purple (#8b5cf6)
- **Background**: Deep Ocean (#0c1e2e)
- **Use Case**: Relaxing, water-inspired theme

### 3. 🌅 Sunset Glow
**Perfect for**: Warm, energetic feel
- **Primary**: Orange (#f97316)
- **Secondary**: Light Orange (#fb923c)
- **Accent**: Rose (#f43f5e)
- **Background**: Dark Brown (#1c0f0a)
- **Use Case**: Warm, vibrant, sunset-inspired

### 4. 🌲 Forest Green
**Perfect for**: Natural, eco-friendly vibe
- **Primary**: Emerald (#10b981)
- **Secondary**: Light Green (#34d399)
- **Accent**: Teal (#14b8a6)
- **Background**: Deep Forest (#0a1f1a)
- **Use Case**: Nature-inspired, calming green

### 5. 💜 Purple Haze
**Perfect for**: Creative, artistic atmosphere
- **Primary**: Purple (#a855f7)
- **Secondary**: Light Purple (#c084fc)
- **Accent**: Fuchsia (#e879f9)
- **Background**: Deep Purple (#1a0f2e)
- **Use Case**: Creative, mystical, artistic

## Features

### 🎨 Dynamic Theme Switching
- **Instant Application**: Themes apply immediately without page reload
- **Smooth Transitions**: 300ms color transitions for smooth visual changes
- **Persistent Storage**: Theme preference saved to localStorage
- **Cross-Page Sync**: Theme applies across all pages automatically

### 🎯 User Interface
- **Floating Button**: Always accessible theme switcher button
- **Visual Preview**: See color combinations before selecting
- **Active Indicator**: Checkmark shows current theme
- **Smooth Animations**: Elegant slide-in menu with staggered item animations

### 📱 Responsive Design
- **Mobile Optimized**: Compact menu on small screens
- **Touch Friendly**: Large touch targets (44px minimum)
- **Landscape Support**: Adapts to landscape orientation
- **Accessible**: Keyboard navigation and focus indicators

## Implementation

### File Structure
```
public/
├── js/
│   └── theme-switcher.js      # Theme logic and UI
├── css/
│   └── theme-switcher.css     # Theme switcher styles
```

### Integration
Theme switcher is integrated into all pages:
- `public/index.html` - Landing page
- `public/login.html` - Login/Signup page
- `public/add-expense.html` - Add transaction page
- `Backend/dashboard.php` - Dashboard page

### CSS Variables
All themes use CSS custom properties (variables):
```css
--primary
--primary-dark
--secondary
--accent
--success
--warning
--danger
--bg-dark
--bg-darker
--bg-card
--bg-card-hover
--text-primary
--text-secondary
--text-muted
--border
```

## Usage

### For Users
1. **Open Theme Menu**: Click the floating theme button (bottom-right)
2. **Preview Themes**: See color combinations in the menu
3. **Select Theme**: Click on any theme to apply it
4. **Automatic Save**: Your choice is saved automatically

### For Developers

#### Apply Theme Programmatically
```javascript
// Apply a specific theme
window.ThemeSwitcher.applyTheme('ocean');

// Get current theme
const currentTheme = window.ThemeSwitcher.getCurrentTheme();

// Access theme data
const themes = window.ThemeSwitcher.themes;
```

#### Add New Theme
Edit `public/js/theme-switcher.js`:
```javascript
const themes = {
  // ... existing themes
  newTheme: {
    name: 'Theme Name',
    primary: '#hexcolor',
    // ... other colors
  }
};
```

#### Customize Theme Colors
Modify the theme object in `theme-switcher.js`:
```javascript
ocean: {
  name: 'Ocean Blue',
  primary: '#0ea5e9',  // Change this
  // ... other properties
}
```

## Technical Details

### Storage
- **Method**: localStorage
- **Key**: `expenseflow-theme`
- **Value**: Theme name (string)
- **Persistence**: Permanent until cleared

### Performance
- **Load Time**: < 50ms theme application
- **Transition**: 300ms smooth color change
- **Memory**: Minimal (< 1KB localStorage)
- **CPU**: Negligible impact

### Browser Support
- ✅ Chrome 90+
- ✅ Firefox 88+
- ✅ Safari 14+
- ✅ Edge 90+
- ✅ Mobile browsers (iOS Safari, Chrome Mobile)

### Accessibility
- **Keyboard Navigation**: Full support
- **Focus Indicators**: Visible outlines
- **ARIA Labels**: Proper labeling
- **Screen Readers**: Compatible
- **Color Contrast**: All themes meet WCAG AA

## Customization Guide

### Change Button Position
Edit `public/css/theme-switcher.css`:
```css
.theme-switcher {
  bottom: 5rem;  /* Change this */
  right: 2rem;   /* Change this */
}
```

### Change Button Size
```css
.theme-toggle-btn {
  width: 56px;   /* Change this */
  height: 56px;  /* Change this */
}
```

### Modify Menu Width
```css
.theme-menu {
  width: 280px;  /* Change this */
}
```

### Add Custom Animation
```css
.theme-toggle-btn {
  animation: yourAnimation 3s ease-in-out infinite;
}

@keyframes yourAnimation {
  /* Your animation keyframes */
}
```

## Best Practices

### Theme Design
1. **Maintain Contrast**: Ensure text is readable on all backgrounds
2. **Consistent Palette**: Use harmonious color combinations
3. **Test Accessibility**: Check WCAG AA compliance
4. **Consider Context**: Match theme mood to use case

### Implementation
1. **Use CSS Variables**: Always use CSS custom properties
2. **Smooth Transitions**: Add transition classes for color changes
3. **Test All Pages**: Verify theme works on every page
4. **Mobile First**: Ensure mobile experience is optimal

### User Experience
1. **Default Theme**: Choose a professional default
2. **Clear Previews**: Show accurate color representations
3. **Quick Access**: Keep theme switcher easily accessible
4. **Persist Choice**: Always save user preference

## Troubleshooting

### Theme Not Applying
**Issue**: Theme doesn't change when selected
**Solution**: 
- Check if JavaScript is enabled
- Verify CSS variables are defined
- Clear localStorage and try again

### Theme Not Persisting
**Issue**: Theme resets on page reload
**Solution**:
- Check localStorage is enabled
- Verify theme-switcher.js is loaded
- Check browser console for errors

### Colors Look Wrong
**Issue**: Theme colors don't match preview
**Solution**:
- Clear browser cache
- Check CSS variable definitions
- Verify theme object in JavaScript

### Button Not Visible
**Issue**: Theme switcher button is hidden
**Solution**:
- Check z-index conflicts
- Verify CSS file is loaded
- Check responsive breakpoints

## Future Enhancements

### Planned Features
- [ ] Custom theme creator
- [ ] Import/export themes
- [ ] Theme scheduling (auto-switch based on time)
- [ ] System theme detection (dark/light mode)
- [ ] More theme options (10+ themes)
- [ ] Theme animations and effects
- [ ] Theme sharing via URL

### Community Themes
Users can submit custom themes via:
- GitHub pull requests
- Theme configuration files
- Community theme gallery

## API Reference

### ThemeSwitcher Object
```javascript
window.ThemeSwitcher = {
  // Apply a theme by name
  applyTheme(themeName: string): void
  
  // Get current active theme
  getCurrentTheme(): string
  
  // Access all available themes
  themes: Object
}
```

### Events
```javascript
// Listen for theme changes
document.addEventListener('themeChanged', (e) => {
  console.log('New theme:', e.detail.theme);
});
```

## Support

### Resources
- **Documentation**: `/docs/THEME_SYSTEM.md`
- **Design System**: `/docs/DESIGN_SYSTEM.md`
- **CSS Variables**: `/public/css/theme-switcher.css`
- **JavaScript**: `/public/js/theme-switcher.js`

### Contact
For theme-related questions or custom theme requests, please refer to the project documentation or submit an issue.

---

**Version**: 1.0  
**Last Updated**: November 2025  
**Themes Available**: 5  
**Browser Support**: Modern browsers (2021+)
