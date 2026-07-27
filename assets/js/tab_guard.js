// assets/js/tab_guard.js

// Step 1: Check if sessionStorage flag exists
if (!sessionStorage.getItem("aslb-tab-open")) {
    // No ASLB tabs are currently open → this is a fresh visit after all tabs closed
    window.location.href = "/ASLB/auth/logout.php?tab_expired=1";
}

// Step 2: (Re)Set session flag
sessionStorage.setItem("aslb-tab-open", "true");
