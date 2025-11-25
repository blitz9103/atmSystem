document.addEventListener("DOMContentLoaded", function () {
  // Sidebar toggle
  const sidebarCollapse = document.getElementById("sidebarCollapse");
  const sidebar = document.getElementById("sidebar");
  const content = document.querySelector(".content");

  if (sidebarCollapse) {
    sidebarCollapse.addEventListener("click", function () {
      sidebar.classList.toggle("active");
      content.classList.toggle("active");
    });
  }

  // Auto-hide alerts after 5 seconds
  const alerts = document.querySelectorAll(".alert");
  alerts.forEach(function (alert) {
    setTimeout(function () {
      alert.style.transition = "opacity 0.5s";
      alert.style.opacity = "0";
      setTimeout(function () {
        alert.remove();
      }, 500);
    }, 5000);
  });

  // Confirm delete
  const deleteButtons = document.querySelectorAll(".btn-delete");
  deleteButtons.forEach(function (button) {
    button.addEventListener("click", function (e) {
      if (!confirm("Are you sure you want to delete this student?")) {
        e.preventDefault();
      }
    });
  });
});
// Sidebar functionality
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const sidebarCollapse = document.getElementById('sidebarCollapse');
    const content = document.getElementById('content');
    
    // Toggle sidebar
    sidebarCollapse.addEventListener('click', function() {
        sidebar.classList.toggle('collapsed');
        if (content) {
            content.classList.toggle('expanded');
        }
        
        // Update button icon
        const icon = this.querySelector('i');
        if (sidebar.classList.contains('collapsed')) {
            icon.classList.remove('fa-bars');
            icon.classList.add('fa-chevron-right');
        } else {
            icon.classList.remove('fa-chevron-right');
            icon.classList.add('fa-bars');
        }
    });
    
    // Mobile menu functionality
    function initMobileMenu() {
        if (window.innerWidth <= 768) {
            sidebar.classList.add('collapsed');
            if (content) content.classList.add('expanded');
            
            // Create backdrop for mobile
            let backdrop = document.createElement('div');
            backdrop.className = 'sidebar-backdrop';
            document.body.appendChild(backdrop);
            
            backdrop.addEventListener('click', function() {
                sidebar.classList.add('collapsed');
                backdrop.classList.remove('show');
            });
            
            sidebarCollapse.addEventListener('click', function() {
                if (sidebar.classList.contains('collapsed')) {
                    sidebar.classList.remove('collapsed');
                    backdrop.classList.add('show');
                } else {
                    sidebar.classList.add('collapsed');
                    backdrop.classList.remove('show');
                }
            });
        }
    }
    
    // Initialize and handle resize
    initMobileMenu();
    window.addEventListener('resize', initMobileMenu);
    
    // Add active state animation
    const navLinks = document.querySelectorAll('.sidebar .nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            navLinks.forEach(l => l.classList.remove('active'));
            this.classList.add('active');
        });
    });
});
// ===== SIDEBAR FUNCTIONALITY =====
class SidebarManager {
    constructor() {
        this.sidebar = document.getElementById('sidebar');
        this.sidebarCollapse = document.getElementById('sidebarCollapse');
        this.content = document.getElementById('content');
        this.backdrop = null;
        this.isMobile = window.innerWidth <= 768;
        this.isCollapsed = false;
        
        this.init();
    }
    
    init() {
        this.createBackdrop();
        this.bindEvents();
        this.setupMobile();
        this.setInitialState();
    }
    
    createBackdrop() {
        this.backdrop = document.createElement('div');
        this.backdrop.className = 'sidebar-backdrop';
        document.body.appendChild(this.backdrop);
    }
    
    bindEvents() {
        // Sidebar toggle
        this.sidebarCollapse.addEventListener('click', () => this.toggleSidebar());
        
        // Backdrop click
        this.backdrop.addEventListener('click', () => this.hideSidebar());
        
        // Navigation link clicks
        this.bindNavigationEvents();
        
        // Window resize
        window.addEventListener('resize', () => this.handleResize());
        
        // Keyboard events
        document.addEventListener('keydown', (e) => this.handleKeydown(e));
    }
    
    bindNavigationEvents() {
        const navLinks = document.querySelectorAll('.sidebar .nav-link');
        navLinks.forEach(link => {
            link.addEventListener('click', (e) => this.handleNavigation(e, link));
        });
    }
    
    toggleSidebar() {
        if (this.isMobile) {
            this.toggleMobileSidebar();
        } else {
            this.toggleDesktopSidebar();
        }
        
        this.updateButtonIcon();
        this.saveState();
    }
    
    toggleMobileSidebar() {
        if (this.sidebar.classList.contains('mobile-open')) {
            this.hideSidebar();
        } else {
            this.showSidebar();
        }
    }
    
    toggleDesktopSidebar() {
        this.isCollapsed = !this.isCollapsed;
        
        if (this.isCollapsed) {
            this.sidebar.classList.add('collapsed');
            if (this.content) this.content.classList.add('expanded');
        } else {
            this.sidebar.classList.remove('collapsed');
            if (this.content) this.content.classList.remove('expanded');
        }
    }
    
    showSidebar() {
        this.sidebar.classList.add('mobile-open');
        this.backdrop.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
    
    hideSidebar() {
        this.sidebar.classList.remove('mobile-open');
        this.backdrop.classList.remove('show');
        document.body.style.overflow = '';
    }
    
    updateButtonIcon() {
        const icon = this.sidebarCollapse.querySelector('i');
        const isOpen = this.sidebar.classList.contains('mobile-open') || 
                      (!this.isMobile && !this.isCollapsed);
        
        if (isOpen) {
            icon.classList.remove('fa-chevron-right', 'fa-bars');
            icon.classList.add('fa-times');
        } else {
            icon.classList.remove('fa-times');
            if (this.isMobile) {
                icon.classList.add('fa-bars');
            } else {
                icon.classList.add('fa-chevron-right');
            }
        }
    }
    
    handleNavigation(e, link) {
        // Add loading state
        this.setLoadingState(link, true);
        
        // Simulate navigation delay (remove this in production)
        setTimeout(() => {
            this.setLoadingState(link, false);
            
            // Update active state
            this.updateActiveState(link);
            
            // Close sidebar on mobile after navigation
            if (this.isMobile) {
                this.hideSidebar();
            }
        }, 500);
    }
    
    setLoadingState(link, isLoading) {
        if (isLoading) {
            link.classList.add('loading');
            const icon = link.querySelector('i:last-child');
            icon.classList.remove('fa-chevron-right');
            icon.classList.add('fa-spinner');
        } else {
            link.classList.remove('loading');
            const icon = link.querySelector('i:last-child');
            icon.classList.remove('fa-spinner');
            icon.classList.add('fa-chevron-right');
        }
    }
    
    updateActiveState(activeLink) {
        const navLinks = document.querySelectorAll('.sidebar .nav-link');
        navLinks.forEach(link => link.classList.remove('active'));
        activeLink.classList.add('active');
    }
    
    handleResize() {
        const wasMobile = this.isMobile;
        this.isMobile = window.innerWidth <= 768;
        
        if (wasMobile !== this.isMobile) {
            this.setupMobile();
        }
    }
    
    setupMobile() {
        if (this.isMobile) {
            this.sidebar.classList.add('collapsed');
            if (this.content) this.content.classList.add('expanded');
            this.hideSidebar();
        } else {
            this.sidebar.classList.remove('mobile-open');
            this.backdrop.classList.remove('show');
            document.body.style.overflow = '';
            
            // Restore desktop state
            if (this.isCollapsed) {
                this.sidebar.classList.add('collapsed');
                if (this.content) this.content.classList.add('expanded');
            } else {
                this.sidebar.classList.remove('collapsed');
                if (this.content) this.content.classList.remove('expanded');
            }
        }
        
        this.updateButtonIcon();
    }
    
    handleKeydown(e) {
        // Close sidebar on ESC key
        if (e.key === 'Escape' && this.isMobile && this.sidebar.classList.contains('mobile-open')) {
            this.hideSidebar();
        }
        
        // Toggle sidebar with Ctrl+B (optional)
        if (e.ctrlKey && e.key === 'b') {
            e.preventDefault();
            this.toggleSidebar();
        }
    }
    
    saveState() {
        if (!this.isMobile) {
            localStorage.setItem('sidebarCollapsed', this.isCollapsed);
        }
    }
    
    setInitialState() {
        if (!this.isMobile) {
            const savedState = localStorage.getItem('sidebarCollapsed');
            if (savedState === 'true') {
                this.isCollapsed = true;
                this.sidebar.classList.add('collapsed');
                if (this.content) this.content.classList.add('expanded');
            }
        }
        this.updateButtonIcon();
    }
    
    // Public methods
    open() {
        if (this.isMobile) {
            this.showSidebar();
        } else {
            this.isCollapsed = false;
            this.sidebar.classList.remove('collapsed');
            if (this.content) this.content.classList.remove('expanded');
        }
        this.updateButtonIcon();
        this.saveState();
    }
    
    close() {
        if (this.isMobile) {
            this.hideSidebar();
        } else {
            this.isCollapsed = true;
            this.sidebar.classList.add('collapsed');
            if (this.content) this.content.classList.add('expanded');
        }
        this.updateButtonIcon();
        this.saveState();
    }
}

// ===== INITIALIZATION =====
document.addEventListener('DOMContentLoaded', function() {
    // Initialize sidebar manager
    const sidebarManager = new SidebarManager();
    
    // Make sidebar manager globally available (optional)
    window.sidebarManager = sidebarManager;
    
    // Add any additional initialization here
    console.log('ATM System initialized');
});

// ===== UTILITY FUNCTIONS =====
function showNotification(message, type = 'info') {
    // Simple notification function
    const notification = document.createElement('div');
    notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    notification.style.cssText = 'top: 20px; right: 20px; z-index: 1060; min-width: 300px;';
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(notification);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.parentNode.removeChild(notification);
        }
    }, 5000);
}

// ===== PAGE SPECIFIC FUNCTIONALITY =====
function handlePageLoad() {
    // Add any page-specific initialization here
    const currentPage = window.location.pathname.split('/').pop();
    console.log(`Current page: ${currentPage}`);
    
    // Update document title based on current page
    updatePageTitle(currentPage);
}

function updatePageTitle(page) {
    const pageTitles = {
        'balance.php': 'Account Balance - ATM System',
        'deposit.php': 'Deposit Funds - ATM System',
        'withdraw.php': 'Withdraw Funds - ATM System',
        'transfer.php': 'Transfer Funds - ATM System',
        'transactions.php': 'Transaction History - ATM System'
    };
    
    document.title = pageTitles[page] || 'ATM System';
}

// Call page load handler
document.addEventListener('DOMContentLoaded', handlePageLoad);