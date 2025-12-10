// BrowserSync configuration for Laragon/XAMPP
// This file is optional - defaults work for most setups

module.exports = {
  // Default proxy (works for most Laragon/XAMPP setups)
  proxy: "http://localhost",
  
  // For XAMPP with project in subfolder, use:
  // proxy: "http://localhost/project-name",
  
  // For Laragon with custom domain, use:
  // proxy: "http://project-name.test",
  
  port: 3000,
  ui: {
    port: 3001,
  },
  files: [
    "assets/css/compiled/min/**/*.css",
    "assets/css/edit.css",
    "assets/js/**/*.js",
    "src/**/*.php",
    "index.php",
    "thankyou.php",
    "includes/**/*.php",
  ],
  watchOptions: {
    ignoreInitial: true,
  },
  notify: false,
  open: false,
  reloadOnRestart: true,
  injectChanges: true, // Inject CSS without full page reload
};

