# Design System Quick Reference Guide

## 🚀 Getting Started

### Include the Design System
```html
<link rel="stylesheet" href="saas-design-system.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
```

---

## 🎨 Color Usage

### Primary Colors
```css
var(--color-primary)        /* #6366F1 - Buttons, links, accents */
var(--color-primary-hover)  /* #4F46E5 - Hover states */
var(--color-primary-light)  /* #EEF2FF - Light backgrounds */
```

### Status Colors
```css
var(--color-success)  /* #10B981 - Approved, success */
var(--color-warning)  /* #F59E0B - Pending, warnings */
var(--color-error)    /* #EF4444 - Rejected, errors */
var(--color-info)     /* #3B82F6 - Info, secondary actions */
```

### Neutral Colors
```css
var(--color-white)     /* #FFFFFF - Card surfaces */
var(--color-gray-50)   /* #F9FAFB - Page background */
var(--color-gray-200)  /* #E5E7EB - Borders */
var(--color-gray-600)  /* #4B5563 - Secondary text */
var(--color-gray-900)  /* #111827 - Primary text */
```

---

## 📏 Spacing

### Common Spacing Values
```css
var(--space-1)   /* 4px  - Micro spacing */
var(--space-2)   /* 8px  - Tight */
var(--space-3)   /* 12px - Default gap */
var(--space-4)   /* 16px - Standard */
var(--space-6)   /* 24px - Large */
var(--space-8)   /* 32px - Section */
```

---

## 📦 Components

### Buttons

#### Primary Button
```html
<button class="saas-btn saas-btn-primary">
    Apply Now
</button>
```

#### Secondary Button
```html
<button class="saas-btn saas-btn-secondary">
    Cancel
</button>
```

#### Button Sizes
```html
<button class="saas-btn saas-btn-primary saas-btn-sm">Small</button>
<button class="saas-btn saas-btn-primary">Default</button>
<button class="saas-btn saas-btn-primary saas-btn-lg">Large</button>
```

---

### Badges

#### Status Badges
```html
<span class="saas-badge saas-badge-success">Approved</span>
<span class="saas-badge saas-badge-warning">Pending</span>
<span class="saas-badge saas-badge-error">Rejected</span>
<span class="saas-badge saas-badge-info">New</span>
<span class="saas-badge saas-badge-primary">Engineering</span>
<span class="saas-badge saas-badge-gray">Draft</span>
```

---

### Cards

#### Basic Card
```html
<div class="saas-card">
    <div class="saas-card-body">
        Content here
    </div>
</div>
```

#### Card with Header and Footer
```html
<div class="saas-card">
    <div class="saas-card-header">
        <h3>Card Title</h3>
    </div>
    <div class="saas-card-body">
        Main content
    </div>
    <div class="saas-card-footer">
        Footer actions
    </div>
</div>
```

#### Interactive Card
```html
<a href="#" class="saas-card saas-card-interactive">
    <div class="saas-card-body">
        Clickable card
    </div>
</a>
```

---

### Stat Cards

```html
<div class="saas-stat-card">
    <div class="saas-stat-label">Total Jobs</div>
    <div class="saas-stat-value">42</div>
    <div class="saas-stat-trend positive">
        <span>↑</span>
        <span>12% increase</span>
    </div>
</div>
```

---

### Forms

#### Form Group
```html
<div class="saas-form-group">
    <label class="saas-form-label saas-form-label-required">
        Email Address
    </label>
    <input type="email" 
           class="saas-form-input" 
           placeholder="Enter your email">
    <span class="saas-form-hint">
        We'll never share your email
    </span>
</div>
```

#### Select Dropdown
```html
<div class="saas-form-group">
    <label class="saas-form-label">Category</label>
    <select class="saas-form-select">
        <option>Choose an option</option>
        <option>Engineering</option>
        <option>Design</option>
    </select>
</div>
```

#### Textarea
```html
<div class="saas-form-group">
    <label class="saas-form-label">Description</label>
    <textarea class="saas-form-textarea" 
              placeholder="Enter description"></textarea>
</div>
```

---

### Alerts

```html
<div class="saas-alert saas-alert-success">
    ✓ Application submitted successfully!
</div>

<div class="saas-alert saas-alert-warning">
    ⚠ Deadline approaching soon
</div>

<div class="saas-alert saas-alert-error">
    ✕ Error submitting application
</div>

<div class="saas-alert saas-alert-info">
    ℹ New jobs available
</div>
```

---

### Page Header

```html
<div class="saas-page-header">
    <div class="saas-container">
        <div class="saas-page-header-content">
            <div class="saas-page-header-text">
                <h1 class="saas-page-header-title">Page Title</h1>
                <p class="saas-page-header-subtitle">
                    Page description goes here
                </p>
            </div>
            <div class="saas-page-header-actions">
                <button class="saas-btn saas-btn-primary">
                    Action
                </button>
            </div>
        </div>
    </div>
</div>
```

---

### Modal

```html
<div class="saas-modal-overlay">
    <div class="saas-modal">
        <div class="saas-modal-header">
            <h2 class="saas-modal-title">Modal Title</h2>
        </div>
        <div class="saas-modal-body">
            Modal content here
        </div>
        <div class="saas-modal-footer">
            <button class="saas-btn saas-btn-secondary">Cancel</button>
            <button class="saas-btn saas-btn-primary">Confirm</button>
        </div>
    </div>
</div>
```

---

## 📐 Layout

### Container
```html
<div class="saas-container">
    <!-- Max width 1280px, centered -->
</div>
```

### Grid Layouts
```html
<!-- Auto-fit grid (responsive) -->
<div class="saas-grid saas-grid-auto">
    <div>Item 1</div>
    <div>Item 2</div>
    <div>Item 3</div>
</div>

<!-- Fixed columns -->
<div class="saas-grid saas-grid-2">...</div>
<div class="saas-grid saas-grid-3">...</div>
<div class="saas-grid saas-grid-4">...</div>
```

### Flex Utilities
```html
<div class="saas-flex saas-items-center saas-justify-between saas-gap-4">
    <div>Left</div>
    <div>Right</div>
</div>
```

---

## 🎯 Typography

### Headings
```html
<h1 class="saas-h1">Main Heading</h1>
<h2 class="saas-h2">Section Heading</h2>
<h3 class="saas-h3">Subsection</h3>
<h4 class="saas-h4">Small Heading</h4>
```

### Body Text
```html
<p class="saas-body">Default body text</p>
<p class="saas-body-sm">Smaller body text</p>
<p class="saas-caption">Caption or meta text</p>
```

---

## 💡 Common Patterns

### Job Card Pattern
```html
<div class="saas-card">
    <div class="saas-card-body" style="display: flex; flex-direction: column; gap: var(--space-4);">
        <!-- Header with title and badge -->
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <h3 class="saas-h4">Job Title</h3>
                <p class="saas-body-sm" style="color: var(--color-primary);">Company Name</p>
            </div>
            <span class="saas-badge saas-badge-primary">Category</span>
        </div>
        
        <!-- Meta information -->
        <div style="display: flex; flex-direction: column; gap: var(--space-2);">
            <div style="display: flex; align-items: center; gap: var(--space-2); font-size: var(--font-size-sm);">
                <span>📍</span>
                <span>Location</span>
            </div>
            <div style="display: flex; align-items: center; gap: var(--space-2); font-size: var(--font-size-sm);">
                <span>💰</span>
                <span>Salary</span>
            </div>
        </div>
        
        <!-- Description -->
        <p class="saas-body-sm">Job description...</p>
        
        <!-- Actions -->
        <div style="display: flex; gap: var(--space-3); margin-top: auto;">
            <button class="saas-btn saas-btn-primary saas-btn-sm">Apply</button>
            <button class="saas-btn saas-btn-secondary saas-btn-sm">Details</button>
        </div>
    </div>
</div>
```

### Stat Cards Grid
```html
<div class="saas-grid saas-grid-auto" style="gap: var(--space-6); margin-bottom: var(--space-8);">
    <div class="saas-stat-card">
        <div class="saas-stat-label">Metric Name</div>
        <div class="saas-stat-value">123</div>
        <div class="saas-stat-trend positive">
            <span>↑</span>
            <span>+12%</span>
        </div>
    </div>
    <!-- More stat cards... -->
</div>
```

### Filter Card
```html
<div class="saas-card" style="margin-bottom: var(--space-8);">
    <div class="saas-card-body">
        <h3 style="margin-bottom: var(--space-4);">Filters</h3>
        <form>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: var(--space-4);">
                <div class="saas-form-group">
                    <label class="saas-form-label">Search</label>
                    <input type="text" class="saas-form-input" placeholder="Search...">
                </div>
                <div class="saas-form-group">
                    <label class="saas-form-label">Category</label>
                    <select class="saas-form-select">
                        <option>All</option>
                    </select>
                </div>
                <div class="saas-form-group">
                    <label class="saas-form-label">&nbsp;</label>
                    <button type="submit" class="saas-btn saas-btn-primary" style="width: 100%;">
                        Apply
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
```

---

## 🎨 Custom Styling Tips

### Using CSS Variables
```css
/* Custom component using design system */
.my-custom-component {
    background: var(--color-white);
    border: 1px solid var(--color-gray-200);
    border-radius: var(--radius-lg);
    padding: var(--space-6);
    box-shadow: var(--shadow-sm);
}

.my-custom-component:hover {
    box-shadow: var(--shadow-md);
}
```

### Adding Custom Colors
```css
/* Add to your custom CSS file */
:root {
    --color-brand-purple: #9333EA;
}

.custom-badge {
    background: var(--color-brand-purple);
    color: white;
}
```

---

## 📱 Responsive Breakpoints

```css
/* Mobile first approach */

/* Base styles (mobile) */
.element {
    padding: var(--space-4);
}

/* Tablet and up (768px+) */
@media (min-width: 768px) {
    .element {
        padding: var(--space-6);
    }
}

/* Desktop (1024px+) */
@media (min-width: 1024px) {
    .element {
        padding: var(--space-8);
    }
}
```

---

## ✅ Best Practices

### DO ✓
- Use CSS variables for colors and spacing
- Use component classes (`saas-*`) for consistency
- Maintain spacing scale (4px increments)
- Test on mobile devices
- Use semantic HTML
- Add proper labels to forms

### DON'T ✗
- Use inline styles (except for dynamic PHP values)
- Create custom colors without variables
- Mix different spacing systems
- Use arbitrary pixel values
- Nest components too deeply
- Forget hover/focus states

---

## 🐛 Common Issues

### Issue: Button not showing correctly
**Solution**: Make sure you include both base class and variant:
```html
<!-- Wrong -->
<button class="saas-btn-primary">Button</button>

<!-- Correct -->
<button class="saas-btn saas-btn-primary">Button</button>
```

### Issue: Card not centered
**Solution**: Wrap in container:
```html
<div class="saas-container">
    <div class="saas-card">...</div>
</div>
```

### Issue: Grid not responsive
**Solution**: Use `saas-grid-auto` instead of fixed columns:
```html
<!-- Better for responsive -->
<div class="saas-grid saas-grid-auto">...</div>
```

---

## 📚 Additional Resources

- **Full Documentation**: See `DESIGN_SYSTEM_DOCUMENTATION.md`
- **Component Examples**: Review any transformed page (dashboard.php, jobs.php, etc.)
- **CSS Source**: `saas-design-system.css` has detailed comments

---

**Quick Start Checklist**:
- [ ] Include CSS file
- [ ] Include Inter font
- [ ] Use `saas-container` for page width
- [ ] Use `saas-page-header` for page titles
- [ ] Use component classes for UI elements
- [ ] Test on mobile devices
- [ ] Verify color contrast
- [ ] Add proper labels to forms

**Happy Building! 🚀**



