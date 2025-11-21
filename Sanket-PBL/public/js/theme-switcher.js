// Theme Switcher for ExpenseFlow
// 5 Beautiful Color Themes

const themes = {
  default: {
    name: 'Indigo Dream',
    primary: '#6366f1',
    primaryDark: '#4f46e5',
    secondary: '#8b5cf6',
    accent: '#ec4899',
    success: '#10b981',
    warning: '#f59e0b',
    danger: '#ef4444',
    bgDark: '#0f172a',
    bgDarker: '#020617',
    bgCard: '#1e293b',
    bgCardHover: '#334155',
    textPrimary: '#f1f5f9',
    textSecondary: '#94a3b8',
    textMuted: '#64748b',
    border: 'rgba(148, 163, 184, 0.1)'
  },
  ocean: {
    name: 'Ocean Blue',
    primary: '#0ea5e9',
    primaryDark: '#0284c7',
    secondary: '#06b6d4',
    accent: '#8b5cf6',
    success: '#10b981',
    warning: '#f59e0b',
    danger: '#ef4444',
    bgDark: '#0c1e2e',
    bgDarker: '#020a12',
    bgCard: '#1a2f3f',
    bgCardHover: '#2a4555',
    textPrimary: '#e0f2fe',
    textSecondary: '#7dd3fc',
    textMuted: '#38bdf8',
    border: 'rgba(125, 211, 252, 0.1)'
  },
  sunset: {
    name: 'Sunset Glow',
    primary: '#f97316',
    primaryDark: '#ea580c',
    secondary: '#fb923c',
    accent: '#f43f5e',
    success: '#10b981',
    warning: '#fbbf24',
    danger: '#dc2626',
    bgDark: '#1c0f0a',
    bgDarker: '#0a0402',
    bgCard: '#2d1810',
    bgCardHover: '#3d2418',
    textPrimary: '#fed7aa',
    textSecondary: '#fdba74',
    textMuted: '#fb923c',
    border: 'rgba(253, 186, 116, 0.1)'
  },
  forest: {
    name: 'Forest Green',
    primary: '#10b981',
    primaryDark: '#059669',
    secondary: '#34d399',
    accent: '#14b8a6',
    success: '#22c55e',
    warning: '#f59e0b',
    danger: '#ef4444',
    bgDark: '#0a1f1a',
    bgDarker: '#020a08',
    bgCard: '#142b23',
    bgCardHover: '#1e3a30',
    textPrimary: '#d1fae5',
    textSecondary: '#6ee7b7',
    textMuted: '#34d399',
    border: 'rgba(110, 231, 183, 0.1)'
  },
  purple: {
    name: 'Purple Haze',
    primary: '#a855f7',
    primaryDark: '#9333ea',
    secondary: '#c084fc',
    accent: '#e879f9',
    success: '#10b981',
    warning: '#f59e0b',
    danger: '#ef4444',
    bgDark: '#1a0f2e',
    bgDarker: '#0a0412',
    bgCard: '#2a1a3f',
    bgCardHover: '#3a2555',
    textPrimary: '#f3e8ff',
    textSecondary: '#d8b4fe',
    textMuted: '#c084fc',
    border: 'rgba(216, 180, 254, 0.1)'
  }
};

// Get current theme from localStorage or default
function getCurrentTheme() {
  return localStorage.getItem('expenseflow-theme') || 'default';
}

// Apply theme to page
function applyTheme(themeName) {
  const theme = themes[themeName];
  if (!theme) return;

  const root = document.documentElement;
  
  // Apply CSS variables
  root.style.setProperty('--primary', theme.primary);
  root.style.setProperty('--primary-dark', theme.primaryDark);
  root.style.setProperty('--secondary', theme.secondary);
  root.style.setProperty('--accent', theme.accent);
  root.style.setProperty('--success', theme.success);
  root.style.setProperty('--warning', theme.warning);
  root.style.setProperty('--danger', theme.danger);
  root.style.setProperty('--bg-dark', theme.bgDark);
  root.style.setProperty('--bg-darker', theme.bgDarker);
  root.style.setProperty('--bg-card', theme.bgCard);
  root.style.setProperty('--bg-card-hover', theme.bgCardHover);
  root.style.setProperty('--text-primary', theme.textPrimary);
  root.style.setProperty('--text-secondary', theme.textSecondary);
  root.style.setProperty('--text-muted', theme.textMuted);
  root.style.setProperty('--border', theme.border);

  // Save to localStorage
  localStorage.setItem('expenseflow-theme', themeName);

  // Update active state in theme selector
  updateThemeSelector(themeName);

  // Add transition class for smooth color change
  document.body.classList.add('theme-transitioning');
  setTimeout(() => {
    document.body.classList.remove('theme-transitioning');
  }, 300);
}

// Update theme selector active state
function updateThemeSelector(themeName) {
  const themeOptions = document.querySelectorAll('.theme-option');
  themeOptions.forEach(option => {
    if (option.dataset.theme === themeName) {
      option.classList.add('active');
    } else {
      option.classList.remove('active');
    }
  });
}

// Initialize theme switcher
function initThemeSwitcher() {
  // Apply saved theme on page load
  const currentTheme = getCurrentTheme();
  applyTheme(currentTheme);

  // Create theme switcher button
  createThemeSwitcher();
}

// Create theme switcher UI
function createThemeSwitcher() {
  // Check if already exists
  if (document.getElementById('theme-switcher')) return;

  const themeSwitcher = document.createElement('div');
  themeSwitcher.id = 'theme-switcher';
  themeSwitcher.className = 'theme-switcher';
  
  themeSwitcher.innerHTML = `
    <button class="theme-toggle-btn" id="themeToggleBtn" aria-label="Change theme">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <circle cx="12" cy="12" r="4"/>
        <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/>
      </svg>
    </button>
    <div class="theme-menu" id="themeMenu">
      <div class="theme-menu-header">
        <span>Choose Theme</span>
        <button class="theme-menu-close" id="themeMenuClose">
          <svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M5 5L15 15M5 15L15 5"/>
          </svg>
        </button>
      </div>
      <div class="theme-options">
        ${Object.entries(themes).map(([key, theme]) => `
          <button class="theme-option ${key === getCurrentTheme() ? 'active' : ''}" data-theme="${key}">
            <div class="theme-preview">
              <span class="theme-color" style="background: ${theme.primary}"></span>
              <span class="theme-color" style="background: ${theme.secondary}"></span>
              <span class="theme-color" style="background: ${theme.accent}"></span>
            </div>
            <span class="theme-name">${theme.name}</span>
            <svg class="theme-check" width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M5 10L8 13L15 6"/>
            </svg>
          </button>
        `).join('')}
      </div>
    </div>
  `;

  document.body.appendChild(themeSwitcher);

  // Add event listeners
  const toggleBtn = document.getElementById('themeToggleBtn');
  const themeMenu = document.getElementById('themeMenu');
  const closeBtn = document.getElementById('themeMenuClose');
  const themeOptions = document.querySelectorAll('.theme-option');

  toggleBtn.addEventListener('click', () => {
    themeMenu.classList.toggle('show');
  });

  closeBtn.addEventListener('click', () => {
    themeMenu.classList.remove('show');
  });

  // Close menu when clicking outside
  document.addEventListener('click', (e) => {
    if (!themeSwitcher.contains(e.target)) {
      themeMenu.classList.remove('show');
    }
  });

  // Theme option click handlers
  themeOptions.forEach(option => {
    option.addEventListener('click', () => {
      const themeName = option.dataset.theme;
      applyTheme(themeName);
      themeMenu.classList.remove('show');
    });
  });
}

// Initialize on DOM load
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initThemeSwitcher);
} else {
  initThemeSwitcher();
}

// Export for use in other scripts
window.ThemeSwitcher = {
  applyTheme,
  getCurrentTheme,
  themes
};
