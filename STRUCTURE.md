# Project Structure

## Clean, Professional Folder Organization

```
boilerplate-final-tw/
├── assets/
│   ├── css/
│   │   ├── src/                    # ✏️ SOURCE FILES (edit these)
│   │   │   ├── style.css          # Main file (imports everything)
│   │   │   ├── reset.css          # CSS reset
│   │   │   ├── fonts.css          # Font definitions
│   │   │   ├── custom.css         # Custom styles (Tailwind @apply)
│   │   │   ├── critical.css       # Critical CSS
│   │   │   └── responsive.css     # Responsive breakpoints
│   │   ├── style.css              # ✅ Compiled main CSS
│   │   ├── reset.css              # ✅ Compiled reset (for inline)
│   │   ├── fonts.css              # ✅ Compiled fonts (for inline)
│   │   ├── critical.css           # ✅ Compiled critical (for inline)
│   │   ├── responsive.css         # ✅ Compiled responsive
│   │   └── min/                   # ✅ Minified versions
│   │       ├── style.min.css
│   │       ├── reset.min.css
│   │       ├── fonts.min.css
│   │       ├── critical.min.css
│   │       └── responsive.min.css
│   ├── js/
│   │   ├── script.js              # Main JavaScript
│   │   └── edit.js                # Standalone (not compiled)
│   ├── fonts/                      # Font files
│   ├── images/                     # Images
│   └── vendor/                     # Third-party libraries
├── src/                            # PHP templates (unchanged)
│   ├── header.php
│   ├── main.php
│   ├── footer.php
│   └── form.php
├── includes/                       # PHP includes (unchanged)
├── data/                           # PHP data (unchanged)
├── build.js                        # Build script
├── tailwind.config.js              # Tailwind configuration
├── postcss.config.js               # PostCSS configuration
└── package.json                    # Dependencies

```

## File Organization

### Source Files (`assets/css/src/`)
- **Edit these files** - they are your source of truth
- All support **PostCSS nesting** (SCSS-like syntax)
- `style.css` imports everything automatically

### Compiled Files (`assets/css/`)
- **Don't edit these** - they are auto-generated
- `style.css` - Main compiled CSS (includes everything)
- `reset.css`, `fonts.css`, `critical.css` - For inline critical CSS
- `responsive.css` - Separate responsive file

### Minified Files (`assets/css/min/`)
- Production-ready minified versions
- Used in `header.php` for performance

## Workflow

1. **Edit source files** in `assets/css/src/`
2. **Run `npm run dev`** - watches and auto-compiles
3. **Compiled files** appear in `assets/css/`
4. **PHP files** remain completely unchanged

## Key Features

✅ **One main file** - `style.css` includes everything  
✅ **Clean structure** - Source separated from compiled  
✅ **PostCSS nesting** - Write CSS with SCSS-like syntax  
✅ **Tailwind support** - Full Tailwind + `@apply`  
✅ **Separate compilation** - Critical files compile independently  
✅ **Production ready** - Minified and optimized  

