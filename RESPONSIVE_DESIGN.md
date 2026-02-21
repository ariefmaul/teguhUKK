# Responsive Design - Sidebar Navigation

## 📱 Overview

Aplikasi POS Sekolah kini memiliki responsive design yang menyesuaikan dengan ukuran layar:
- **Desktop (lg+)**: Sidebar tetap visible, konten menggunakan full width
- **Mobile (<lg)**: Sidebar collapse, hamburger menu (≡) untuk toggle

---

## 🎯 Fitur Responsive

### 1. **Hamburger Menu (Mobile)**
- Tombol hamburger muncul di header mobile (lg:hidden)
- Icon 3 garis (≡) untuk membuka sidebar
- Click backdrop untuk menutup sidebar

### 2. **Sidebar Behavior**
| Ukuran | Behavior |
|--------|----------|
| Desktop (lg+) | Selalu visible, fixed position |
| Mobile (<lg) | Hidden by default, slide from left saat toggle |
| Transition | 300ms smooth animation |

### 3. **Header Mobile**
- Tombol hamburger di kiri
- Logo "POS Sekolah" di tengah
- Profil icon di kanan
- Hanya muncul pada mobile

### 4. **Backdrop**
- Semi-transparent black overlay
- Click untuk menutup sidebar
- Smooth opacity transition
- Z-index management untuk layer proper

---

## 🔧 Implementasi Technical

### Alpine.js State Management
```blade
x-data="{ sidebarOpen: false }"
```
- `sidebarOpen`: Boolean untuk track sidebar visibility

### Responsive Classes
```tailwind
lg:hidden           - Element hanya visible di mobile
lg:translate-x-0    - Desktop positioning
-translate-x-full   - Mobile off-screen (hidden)
translate-x-0       - Mobile on-screen (visible)
```

### Layout Structure
```
<div class="flex h-screen">
  <aside> <!-- Sidebar: fixed position, toggle via Alpine -->
  
  <div class="flex-1 flex flex-col">
    <div lg:hidden> <!-- Mobile Header -->
      <button @click="sidebarOpen = true"> <!-- Hamburger -->
    
    <main> <!-- Page Content -->
```

---

## 📋 File Changes

### 1. `sidebar.blade.php` - Updated
```blade
x-data="{ sidebarOpen: false }"
:class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
```
- Alpine data binding untuk toggle state
- Conditional close button di header sidebar
- @click handlers untuk semua links
- Responsive text truncation dengan `truncate` class

### 2. `app.blade.php` - Updated
```blade
<div x-data="{ sidebarOpen: false }" class="flex h-screen">
  <div class="bg-white lg:hidden"> <!-- Mobile Header -->
    <button @click="sidebarOpen = true"> <!-- Hamburger -->
```
- Mobile header dengan hamburger button
- Profile icon link
- Proper Alpine integration

### 3. `super.blade.php` - Updated
- Same responsive pattern sebagai `app.blade.php`
- Consistent user experience across layouts

---

## 🎨 Mobile Header UI

```
┌─ ≡ ── POS Sekolah ── 👤 ─┐
└─────────────────────────┘
```

- **≡** (Hamburger): Buka sidebar
- **POS Sekolah**: Logo/title
- **👤** (Profile): Link ke profile edit

---

## 🎭 Sidebar Toggle Flow

### Mobile User
1. User buka halaman di mobile
2. Sidebar hidden (off-screen)
3. User click hamburger (≡)
4. Sidebar slide dari kiri dengan animation
5. User click menu item → sidebar auto-close
6. User click backdrop → sidebar close

### Desktop User
1. Sidebar selalu visible
2. Hamburger button tidak muncul
3. Full-width navigation experience

---

## 🔗 Alpine.js Integration

### Sidebar
```blade
<aside x-data="{ sidebarOpen: false }"
       :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">
  
  <!-- Close button -->
  <button @click="sidebarOpen = false" class="lg:hidden">
  
  <!-- Links auto-close -->
  <a @click="sidebarOpen = false" href="...">
```

### Backdrop
```blade
<div x-show="sidebarOpen"
     @click="sidebarOpen = false"
     :class="sidebarOpen ? 'opacity-100' : 'opacity-0 pointer-events-none'">
```

---

## 📐 Breakpoints

- **Mobile**: < 1024px (lg)
- **Desktop**: ≥ 1024px (lg)

Tailwind's `lg:` prefix = 1024px breakpoint

---

## ✅ Responsive Features Checklist

- [x] Hamburger menu untuk mobile
- [x] Sidebar toggle animation
- [x] Backdrop overlay
- [x] Mobile header dengan logo
- [x] Profile icon di header
- [x] Auto-close sidebar saat navigate
- [x] Smooth transitions
- [x] Proper z-index layering
- [x] Text truncation di mobile
- [x] Icons untuk visual clarity
- [x] No layout shift saat toggle

---

## 🚀 Testing Responsive Design

### Browser DevTools
```
1. Open browser DevTools (F12)
2. Click mobile device icon (Toggle device toolbar)
3. Test dengan ukuran:
   - iPhone SE (375px)
   - iPhone 12 (390px)
   - iPad (768px)
   - iPad Pro (1024px+)
```

### Manual Testing
- Buka aplikasi di smartphone
- Test hamburger button functionality
- Test link navigation closes sidebar
- Test backdrop overlay interaction

---

## 🎯 User Experience Goals

1. **Mobile-First**: Sempurna di smartphone
2. **Smooth Animations**: 300ms transitions
3. **Accessible**: Proper color contrast, touch targets
4. **Performant**: No layout thrashing, GPU acceleration
5. **Intuitive**: Standard mobile patterns (hamburger menu)

---

## 📚 Reference

- **Alpine.js**: https://alpinejs.dev/
- **Tailwind CSS**: https://tailwindcss.com/docs/responsive-design
- **Flex Layout**: https://tailwindcss.com/docs/display#flex

---

**Last Updated**: February 21, 2026
**Status**: ✅ Production Ready
