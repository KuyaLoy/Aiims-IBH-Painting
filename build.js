const fs = require("fs");
const path = require("path");
const postcss = require("postcss");
const tailwindcss = require("tailwindcss");
const autoprefixer = require("autoprefixer");
const postcssNested = require("postcss-nested");
const cssnano = require("cssnano");
const chokidar = require("chokidar");
const browserSync = require("browser-sync").create();
const net = require("net");

// Paths - Clean structure: dev/ for editable source, compiled/min/ for minified output
const srcDir = path.join(__dirname, "assets", "css", "dev");
const cssMinDir = path.join(__dirname, "assets", "css", "compiled", "min");

// Ensure directories exist
[srcDir, cssMinDir].forEach((dir) => {
  if (!fs.existsSync(dir)) {
    fs.mkdirSync(dir, { recursive: true });
  }
});

// Environment detection
function isDevelopment() {
  if (process.env.NODE_ENV === "production") return false;
  if (process.env.NODE_ENV === "development") return true;
  if (process.argv.includes("--dev")) return true;
  if (process.argv.includes("--prod")) return false;
  if (process.argv.includes("--watch")) return true;
  return false;
}

const isDev = isDevelopment();

// Main CSS file that imports everything
const mainFile = "style.css";

// Import order for main file
const importOrder = [
  "reset.css",
  "fonts.css",
  "critical.css",
  "responsive.css",
  "custom.css",
];

// Separate files that compile independently
// critical.css gets Tailwind support (for @apply), responsive.css doesn't
const separateFiles = ["critical.css", "responsive.css"];

// Files that need Tailwind support (for @apply directives)
const filesWithTailwind = ["critical.css"];

// Files to compile separately for inline critical CSS (reset, fonts)
const criticalFiles = ["reset.css", "fonts.css"];

// Build main CSS by concatenating imports
function buildMainCSS() {
  const stylePath = path.join(srcDir, mainFile);
  let mainContent = fs.readFileSync(stylePath, "utf8");

  // Replace @import statements with actual file contents
  importOrder.forEach((importFile) => {
    const importPath = path.join(srcDir, importFile);
    if (fs.existsSync(importPath)) {
      const importContent = fs.readFileSync(importPath, "utf8");
      const importPattern = new RegExp(
        `@import\\s+["']\\./${importFile.replace(".", "\\.")}["'];?\\s*`,
        "g"
      );
      mainContent = mainContent.replace(
        importPattern,
        `\n/* ========== ${importFile
          .toUpperCase()
          .replace(".CSS", "")} ========== */\n${importContent}\n`
      );
    }
  });

  return mainContent;
}

async function compileFile(file, isMain = false) {
  const sourcePath = path.join(srcDir, file);
  // Only generate minified files (we always use minified)
  const cssMinPath = path.join(cssMinDir, file.replace(".css", ".min.css"));

  if (!fs.existsSync(sourcePath)) {
    return false;
  }

  try {
    // Get CSS content (build main file with imports, or read directly)
    let cssContent;
    if (isMain) {
      cssContent = buildMainCSS();
    } else {
      cssContent = fs.readFileSync(sourcePath, "utf8");
    }

    // Build PostCSS plugins array - ORDER MATTERS!
    const postcssPlugins = [];

    // Step 1: Nesting support
    postcssPlugins.push(postcssNested());

    // Step 2: Tailwind (for main file and critical.css which uses @apply)
    if (isMain || file === "critical.css") {
      const tailwindConfig = require(path.join(
        __dirname,
        "tailwind.config.js"
      ));
      postcssPlugins.push(tailwindcss(tailwindConfig));
    }

    // Step 3: Autoprefixer
    postcssPlugins.push(autoprefixer());

    // Step 4: Always minify (we only use minified files)
    postcssPlugins.push(cssnano({ preset: "default" }));

    // Process CSS with PostCSS (directly to minified)
    const result = await postcss(postcssPlugins).process(cssContent, {
      from: sourcePath,
      to: cssMinPath,
      map: isDev ? { inline: false } : false,
    });

    // Write minified CSS file
    fs.writeFileSync(cssMinPath, result.css);

    // Generate source map for debugging in development
    if (result.map && isDev) {
      fs.writeFileSync(cssMinPath + ".map", result.map.toString());
    }

    const mode = isDev ? "development" : "production";
    const fileSize = (fs.statSync(cssMinPath).size / 1024).toFixed(2);
    console.log(
      `✓ Compiled ${file} → ${path.basename(
        cssMinPath
      )} (${mode} mode) - ${fileSize} KB`
    );
    return true;
  } catch (error) {
    console.error(`✗ Error compiling ${file}:`);
    console.error(`  ${error.message}`);
    if (error.formatted) console.error(`  ${error.formatted}`);
    if (error.stack) {
      const stackLines = error.stack.split("\n").slice(0, 5);
      stackLines.forEach((line) => console.error(`  ${line}`));
    }
    return false;
  }
}

async function buildAll() {
  // Build main file (with Tailwind and imports)
  const mainResult = await compileFile(mainFile, true);

  // Build separate files (PostCSS only, no Tailwind)
  const separateResults = await Promise.all(
    separateFiles.map(async (file) => ({
      file,
      success: await compileFile(file, false),
    }))
  );

  // Build critical files for inline CSS (reset, fonts)
  const criticalResults = await Promise.all(
    criticalFiles.map(async (file) => ({
      file,
      success: await compileFile(file, false),
    }))
  );

  const allResults = [
    { file: mainFile, success: mainResult },
    ...separateResults,
    ...criticalResults,
  ];

  const successCount = allResults.filter((r) => r.success).length;
  const failCount = allResults.filter((r) => !r.success).length;

  return { successCount, failCount };
}

// Watch mode
const watchMode = process.argv.includes("--watch");

if (watchMode) {
  const mode = isDev ? "development" : "production";
  console.log(`👀 Watching files for changes... (${mode} mode)\n`);
  console.log(
    "Watching: CSS source files + PHP files (for Tailwind classes)\n"
  );
  console.log("Press Ctrl+C to stop.\n");

  // Watch patterns
  const watchPaths = [
    path.join(srcDir, "**", "*.css"),
    path.join(__dirname, "src", "**", "*.php"),
    path.join(__dirname, "index.php"),
    path.join(__dirname, "thankyou.php"),
    path.join(__dirname, "includes", "**", "*.php"),
    path.join(__dirname, "data", "**", "*.php"),
  ];

  const watcher = chokidar.watch(watchPaths, {
    ignored: [path.join(__dirname, "assets", "css", "edit.css")],
    ignoreInitial: true,
  });

  watcher.on("change", async (filePath) => {
    const relativePath = path.relative(__dirname, filePath);
    console.log(`\n📝 File changed: ${relativePath}`);

    if (filePath.endsWith(".css") && filePath.startsWith(srcDir)) {
      const fileName = path.basename(filePath);

      // If main file or any imported file changes, rebuild main
      if (
        fileName === mainFile ||
        importOrder.includes(fileName) ||
        fileName === "custom.css"
      ) {
        await compileFile(mainFile, true);
        // Trigger BrowserSync reload after compilation
        if (browserSync && isDev) {
          setTimeout(() => browserSync.reload("*.css"), 300);
        }
      }
      // If separate file changes, rebuild that file
      if (
        separateFiles.includes(fileName) ||
        criticalFiles.includes(fileName)
      ) {
        await compileFile(fileName, false);
        // Trigger BrowserSync reload after compilation
        if (isDev) {
          setTimeout(() => browserSync.reload("*.css"), 300);
        }
      }
    } else if (filePath.endsWith(".php")) {
      // PHP file changed - rebuild main file to rescan Tailwind classes
      console.log("Rebuilding main file to rescan Tailwind classes...");
      await compileFile(mainFile, true);
      // Trigger BrowserSync full reload for PHP changes
      if (isDev) {
        setTimeout(() => browserSync.reload(), 300);
      }
    }
  });

  // Initial build
  console.log("Running initial build...\n");
  buildAll().then(async ({ successCount, failCount }) => {
    console.log(`\n${"=".repeat(50)}`);
    if (failCount === 0) {
      console.log(`✅ Initial build complete! (${mode} mode)`);
      console.log(`   ✓ ${successCount} file(s) compiled successfully`);
    } else {
      console.log(`⚠️  Build completed with errors (${mode} mode)`);
      console.log(`   ✓ ${successCount} file(s) compiled`);
      console.log(`   ✗ ${failCount} file(s) failed`);
    }
    console.log(`${"=".repeat(50)}\n`);
    console.log("✅ Watching for changes...\n");

    // Start BrowserSync for auto-refresh (only in dev mode)
    if (isDev) {
      // Function to check if port is available
      function isPortAvailable(port) {
        return new Promise((resolve) => {
          const server = net.createServer();
          server.listen(port, () => {
            server.once("close", () => resolve(true));
            server.close();
          });
          server.on("error", () => resolve(false));
        });
      }

      // Function to find available port starting from 3000
      async function findAvailablePort(startPort = 3000, maxAttempts = 10) {
        for (let i = 0; i < maxAttempts; i++) {
          const port = startPort + i;
          const available = await isPortAvailable(port);
          if (available) {
            return port;
          }
        }
        return startPort; // Fallback to start port if all are taken
      }

      // Auto-detect project name from directory (for Laragon .test domains)
      const projectName = path.basename(__dirname);

      // Detect local server URL (Laragon, XAMPP, etc.)
      let proxyUrl;

      if (process.env.LOCAL_URL) {
        // Custom URL provided
        const localUrl = process.env.LOCAL_URL;
        const localPort = process.env.LOCAL_PORT || "";
        const projectPath = process.env.PROJECT_PATH || "";
        proxyUrl = localPort ? `${localUrl}:${localPort}` : localUrl;
        if (projectPath) {
          proxyUrl = `${proxyUrl}${projectPath}`;
        }
      } else {
        // Auto-detect: Try Laragon .test domain first, then XAMPP subfolder
        // Laragon: http://project-name.test (uses folder name)
        // XAMPP: http://localhost/project-name (uses folder name)
        const laragonUrl = `http://${projectName}.test`;
        const xamppUrl = `http://localhost/${projectName}`;

        // Default to Laragon .test domain (most common for Laragon)
        // User can override with LOCAL_URL env var
        proxyUrl = laragonUrl;

        console.log(`   💡 Auto-detected URLs:`);
        console.log(`      Laragon (.test): ${laragonUrl}`);
        console.log(`      XAMPP (subfolder): ${xamppUrl}`);
        console.log(`      Using: ${proxyUrl}`);
        console.log(
          `      (Override with: LOCAL_URL=http://your-url npm run dev)\n`
        );
      }

      console.log(`🌐 Starting BrowserSync for auto-refresh...`);
      console.log(`   Proxying: ${proxyUrl}`);
      console.log(`   Finding available port (starting from 3000)...`);

      // Find available port (start from 3000, try next if taken)
      const bsPort = await findAvailablePort(3000);
      const uiPort = bsPort + 1;

      if (bsPort !== 3000) {
        console.log(`   ⚠️  Port 3000 is in use, using port ${bsPort} instead`);
      }

      console.log(`   BrowserSync URL: http://localhost:${bsPort}`);
      console.log(
        `   Auto-refresh enabled - browser will reload on file changes\n`
      );

      browserSync.init({
        proxy: proxyUrl,
        port: bsPort,
        ui: {
          port: uiPort,
        },
        files: [
          path.join(
            __dirname,
            "assets",
            "css",
            "compiled",
            "min",
            "**",
            "*.css"
          ),
          path.join(__dirname, "assets", "css", "edit.css"),
          path.join(__dirname, "assets", "js", "**", "*.js"),
          path.join(__dirname, "src", "**", "*.php"),
          path.join(__dirname, "index.php"),
          path.join(__dirname, "thankyou.php"),
          path.join(__dirname, "includes", "**", "*.php"),
        ],
        watchOptions: {
          ignoreInitial: true,
          awaitWriteFinish: {
            stabilityThreshold: 100,
            pollInterval: 100,
          },
        },
        notify: false,
        open: true, // Auto-open browser at BrowserSync URL
        reloadOnRestart: true,
        // Inject CSS without full page reload (faster for CSS changes)
        injectChanges: true,
        // Watch for changes in source files too (will trigger reload after compilation)
        watch: true,
        // Reload delay to ensure files are written
        reloadDelay: 100,
      });

      console.log(`✅ BrowserSync started!`);
      console.log(`   🌐 Browser will auto-open at http://localhost:${bsPort}`);
      console.log(`   📌 Proxying: ${proxyUrl} → http://localhost:${bsPort}`);
      console.log(
        `   📌 Auto-refresh enabled - edit files and see changes instantly!\n`
      );
    }
  });
} else {
  // One-time build
  const mode = isDev ? "development" : "production";
  console.log(`Building in ${mode} mode...\n`);

  buildAll().then(({ successCount, failCount }) => {
    console.log(`\n${"=".repeat(50)}`);
    if (failCount === 0) {
      console.log(`✅ Build complete! (${mode} mode)`);
      console.log(`   ✓ ${successCount} file(s) compiled successfully`);
    } else {
      console.log(`⚠️  Build completed with errors (${mode} mode)`);
      console.log(`   ✓ ${successCount} file(s) compiled`);
      console.log(`   ✗ ${failCount} file(s) failed`);
      process.exit(1);
    }
    console.log(`${"=".repeat(50)}\n`);
  });
}
