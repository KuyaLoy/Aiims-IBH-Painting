# Build System - Professional Boilerplate

Modern CSS build system using **Tailwind CSS** + **PostCSS** (with nesting support). Clean, organized structure perfect for team development.

## Quick Start

1. **Install dependencies:**

   ```bash
   npm install
   ```

2. **Development mode (watch for changes + auto-refresh):**

   ```bash
   npm run dev
   ```

   This will:

   - ✅ Watch for file changes and auto-compile CSS
   - ✅ Auto-refresh browser on save (like React!)
   - ✅ Start BrowserSync proxy at `http://localhost:3000`

   **⚠️ IMPORTANT:**

   - You MUST open `http://localhost:3000` in your browser (BrowserSync's proxy URL)
   - Do NOT use your Laragon URL directly (e.g., `http://boilerplate-final-tw.test`)
   - BrowserSync proxies your Laragon/XAMPP server through port 3000
   - This is how auto-refresh works - BrowserSync injects a script that watches for changes

   **For Laragon/XAMPP:**

   - **Laragon with .test domain:** Auto-detects `http://project-name.test` (uses folder name)
   - **XAMPP subfolder:** Auto-detects `http://localhost/project-name` (uses folder name)
   - **Custom URL:** Override with `LOCAL_URL=http://your-site.test npm run dev`
   - **XAMPP root:** Use `LOCAL_URL=http://localhost npm run dev`
   - **Custom Port:** Add `LOCAL_PORT=8080` if not using port 80

   **Examples:**

   ```bash
   # Laragon: http://boilerplate-final-tw.test (auto-detected from folder name)
   npm run dev

   # XAMPP root
   LOCAL_URL=http://localhost npm run dev

   # Custom Laragon domain (e.g., samplesite.test)
   LOCAL_URL=http://samplesite.test npm run dev

   # XAMPP custom subfolder (e.g., localhost/samplesite)
   LOCAL_URL=http://localhost PROJECT_PATH=/samplesite npm run dev
   ```

3. **Production build (for deployment):**
   ```bash
   npm run build
   ```

**Note:** The system always uses minified CSS/JS files for optimal performance. Just upload everything to your live server - no special configuration needed!

## Folder Structure

```
assets/
├── css/
│   ├── dev/                   # ✏️ EDITABLE SOURCE FILES (edit these)
│   │   ├── style.css         # Main file (imports everything + Tailwind)
│   │   ├── reset.css         # CSS reset
│   │   ├── fonts.css         # Font definitions
│   │   ├── custom.css        # Custom styles (with Tailwind @apply)
│   │   ├── critical.css      # Critical CSS
│   │   └── responsive.css    # Responsive breakpoints
│   ├── compiled/             # ✅ COMPILED OUTPUT (auto-generated)
│   │   └── min/              # Minified CSS files (always optimized)
│   │       ├── style.min.css
│   │       ├── reset.min.css
│   │       ├── fonts.min.css
│   │       ├── critical.min.css
│   │       └── responsive.min.css
│   ├── edit.css              # Standalone (not compiled) - for live edits
│   └── vendor/               # Third-party CSS libraries
└── js/
    ├── script.js             # Main JavaScript
    └── edit.js               # Standalone (not compiled)
```

## How It Works

### Main Style File (`src/style.css`)

One main file that imports everything:

```css
/* Tailwind directives */
@tailwind base;
@tailwind components;
@tailwind utilities;

/* Imports (automatically inlined during build) */
@import "./reset.css";
@import "./fonts.css";
@import "./critical.css";
@import "./responsive.css";
@import "./custom.css";
```

**Build process:**

1. Reads `style.css`
2. Replaces `@import` statements with actual file contents
3. Processes with PostCSS (nesting + Tailwind + autoprefixer)
4. Outputs compiled `style.css` with everything included

### Custom Styles (`dev/custom.css`)

Add custom styles that can't be done with Tailwind utilities:

```css
.header {
  @apply !bg-blue-500; /* Tailwind with ! prefix */
  padding: 2rem;

  /* Nesting works! */
  .logo {
    width: 100px;
  }

  nav ul li a:hover {
    color: #333;
  }
}
```

### Separate Files

- **`dev/critical.css`** - Compiles separately (with Tailwind for @apply)
- **`dev/responsive.css`** - Compiles separately (PostCSS only, no Tailwind)
- **`dev/reset.css`** - Compiles separately (for inline critical CSS)
- **`dev/fonts.css`** - Compiles separately (for inline critical CSS)

These are used for inline critical CSS in your HTML head.

## Features

✅ **One main file** - `style.css` imports everything  
✅ **PostCSS nesting** - SCSS-like syntax in CSS  
✅ **Tailwind support** - Full Tailwind + `@apply` directive  
✅ **Clean structure** - Source files in `dev/`, compiled output in `compiled/`  
✅ **Separate compilation** - Critical files compile independently  
✅ **Always optimized** - Always uses minified CSS/JS for best performance  
✅ **Watch mode** - Auto-rebuilds on save  
✅ **Simple deployment** - Just upload everything, no configuration needed

## Standalone Files (Not Compiled)

### `edit.css` - Live Custom CSS

Located at `assets/css/edit.css` - **NOT processed by build system**

- ✅ Perfect for **live/production quick fixes**
- ✅ Add custom CSS **without rebuilding**
- ✅ **Never overwritten** by build process
- ✅ Automatically included if file exists and has content
- ✅ Works just like `edit.js` for JavaScript

**Use cases:**

- Quick style fixes on live site
- Client-requested custom styles
- Temporary overrides
- A/B testing styles

### `edit.js` - Live Custom JavaScript

Located at `assets/js/edit.js` - **NOT processed by build system**

Same concept as `edit.css` but for JavaScript.

## Default Styles (in `critical.css`)

**Container Variants** - Pre-built container classes:

- **`.container`** - Default (1140px max-width)
- **`.container-lg`** - Large (1280px max-width)
- **`.container-xl`** - Extra large (1440px max-width)
- **`.container-wide`** - Wide (1600px max-width)
- **`.container-full`** - Full width (100%, no max-width)

All containers have responsive padding that scales with viewport size.

**Color Variables** - CSS custom properties:

- **`--color-primary`** - Primary brand color (default: blue)
- **`--color-secondary`** - Secondary brand color (default: purple)
- **`--color-text`** - Main text color (default: dark gray)
- **`--color-accent`** - Accent/highlight color (default: amber)

**Note:** Default containers, colors, and base styles are in `critical.css`. Use `custom.css` for your exclusive custom code only.

**Usage in CSS:**

```css
.my-element {
  color: var(--color-primary);
  background: var(--color-accent);
  border: 2px solid var(--color-secondary);
}
```

**Usage with Tailwind:**

```html
<div class="bg-primary text-white">Primary background</div>
<div class="text-secondary">Secondary text</div>
<div class="bg-accent">Accent background</div>
```

**Usage in PHP/HTML:**

```html
<!-- Default container (1140px) -->
<div class="container">Content here</div>

<!-- Large container (1280px) -->
<div class="container-lg">Wider content</div>

<!-- Extra large container (1440px) -->
<div class="container-xl">Even wider</div>

<!-- Wide container (1600px) -->
<div class="container-wide">Very wide content</div>

<!-- Full width (100%) -->
<div class="container-full">Full width with padding</div>
```

**To customize colors**, edit `dev/custom.css`:

```css
:root {
  --color-primary: #your-color;
  --color-secondary: #your-color;
  --color-text: #your-color;
  --color-accent: #your-color;
}
```

## Best Practices

1. **Main styles** → Add to `dev/custom.css`
2. **Critical styles** → Add to `dev/critical.css`
3. **Responsive styles** → Add to `dev/responsive.css`
4. **Live quick fixes** → Add to `assets/css/edit.css` (standalone)
5. **Use Tailwind utilities** in HTML/PHP when possible
6. **Use `@apply`** in `custom.css` for reusable components
7. **Use nesting** for complex component styles
8. **Configure colors** in `dev/custom.css` `:root` variables

## Configuration

- **`tailwind.config.js`** - Tailwind configuration
- **`postcss.config.js`** - PostCSS plugins
- **`build.js`** - Build script

## Deployment

**Super simple workflow:**

### Step 1: Build Once (on your local machine)

```bash
npm run build
```

This generates all minified CSS files in `assets/css/compiled/min/`

### Step 2: Upload to Server

Upload everything **EXCEPT** `node_modules/`:

- ✅ **Upload:** All PHP files, `assets/` folder (with `compiled/min/`), `includes/`, `src/`, etc.
- ❌ **Don't upload:** `node_modules/` (not needed on server - it's huge!)

### Step 3: Done! ✅

The server only needs the **built files** in `compiled/min/` - no Node.js or npm required!

**Key Points:**

- ✅ You **DO need to build** before uploading (to generate minified files)
- ✅ **OR** if `compiled/min/` files already exist, you can skip building (but not recommended)
- ✅ You **DON'T need** `node_modules/` on the server
- ✅ The server only uses the built CSS files, not the source files
- ✅ After building, you can delete `node_modules/` if you want (just reinstall with `npm install` when needed)

**Can you skip building?**

- ✅ **YES** - If `assets/css/compiled/min/*.min.css` files already exist (from previous build)
- ❌ **NO** - If those files don't exist, your site will have **no CSS**!
- 💡 **Best practice:** Always build before deploying to ensure latest changes are included

**For future developers:**

1. Clone/download the project
2. Run `npm install` (to get dependencies)
3. Run `npm run dev` to start editing
4. Edit files in `assets/css/dev/`
5. Changes auto-compile to `assets/css/compiled/min/`
6. **Before deploying:** Run `npm run build`, then upload (without `node_modules/`)

## Notes

- All CSS files support **nesting** (SCSS-like syntax)
- **Tailwind `@apply`** works in `dev/custom.css` and `dev/critical.css`
- **Separate files** (`dev/responsive.css`) compiles with PostCSS only (no Tailwind)
- **Always uses minified files** - CSS and JS are always optimized
- **Source maps** generated in development mode (for debugging)
- **PHP structure** remains completely intact
- **Simple deployment** - just upload everything, works everywhere
