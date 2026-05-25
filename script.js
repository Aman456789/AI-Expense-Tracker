// ========================================
// Expense Tracker System - JavaScript
// ========================================

// Dark Mode Toggle Functionality
function toggleTheme() {
    const body = document.body;
    const isDarkMode = body.classList.toggle('dark-mode');
    
    // Save preference to localStorage
    localStorage.setItem('darkMode', isDarkMode ? 'enabled' : 'disabled');
    
    // Update theme toggle button
    const themeToggle = document.querySelector('.theme-toggle');
    if (themeToggle) {
        themeToggle.textContent = isDarkMode ? '☀️' : '🌙';
    }
}

// Load theme preference on page load
document.addEventListener('DOMContentLoaded', function() {
    const darkMode = localStorage.getItem('darkMode');
    const themeToggle = document.querySelector('.theme-toggle');
    
    if (darkMode === 'enabled') {
        document.body.classList.add('dark-mode');
        if (themeToggle) {
            themeToggle.textContent = '☀️';
        }
    }
    
    // Auto-hide success/error messages after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => {
                alert.style.display = 'none';
            }, 500);
        }, 5000);
    });
    
    // Form validation for numbers
    const numberInputs = document.querySelectorAll('input[type="number"]');
    numberInputs.forEach(input => {
        input.addEventListener('input', function() {
            if (this.value < 0) {
                this.value = 0;
            }
        });
    });
    
    // Add animation to cards on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    // Observe all cards for animation
    const cards = document.querySelectorAll('.card, .summary-card');
    cards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        observer.observe(card);
    });
    
    // Mobile menu toggle (if needed in future)
    setupMobileMenu();
    
    // Form submit confirmation for delete actions
    const deleteForms = document.querySelectorAll('form[data-confirm]');
    deleteForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!confirm('Are you sure you want to delete this item?')) {
                e.preventDefault();
            }
        });
    });
    
    // Add currency symbol to amount inputs
    const amountInputs = document.querySelectorAll('input[name="amount"]');
    amountInputs.forEach(input => {
        input.addEventListener('focus', function() {
            if (this.value === '0' || this.value === '0.00') {
                this.value = '';
            }
        });
        
        input.addEventListener('blur', function() {
            if (this.value === '' || this.value === '0') {
                this.value = '0.00';
            } else {
                const value = parseFloat(this.value);
                if (!isNaN(value)) {
                    this.value = value.toFixed(2);
                }
            }
        });
    });
    
    // Enhanced transaction hover effects
    const transactionItems = document.querySelectorAll('.transaction-item');
    transactionItems.forEach(item => {
        item.addEventListener('mouseenter', function() {
            this.style.boxShadow = '0 4px 12px rgba(0, 0, 0, 0.1)';
        });
        
        item.addEventListener('mouseleave', function() {
            this.style.boxShadow = 'none';
        });
    });
    
    // Smooth scroll to top button (optional enhancement)
    createScrollToTopButton();
    
    // Initialize tooltips if any
    initializeTooltips();
});

// Mobile Menu Setup
function setupMobileMenu() {
    // This can be expanded if a hamburger menu is needed
    const navMenu = document.querySelector('.nav-menu');
    if (navMenu && window.innerWidth <= 768) {
        // Add mobile menu functionality here if needed
    }
}

// Scroll to Top Button
function createScrollToTopButton() {
    // Create button
    const scrollBtn = document.createElement('button');
    scrollBtn.innerHTML = '↑';
    scrollBtn.className = 'scroll-to-top';
    scrollBtn.style.cssText = `
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background-color: var(--primary-color);
        color: white;
        border: none;
        font-size: 1.5rem;
        cursor: pointer;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
        z-index: 1000;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    `;
    
    document.body.appendChild(scrollBtn);
    
    // Show/hide based on scroll position
    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            scrollBtn.style.opacity = '1';
            scrollBtn.style.visibility = 'visible';
        } else {
            scrollBtn.style.opacity = '0';
            scrollBtn.style.visibility = 'hidden';
        }
    });
    
    // Scroll to top on click
    scrollBtn.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
    
    // Hover effect
    scrollBtn.addEventListener('mouseenter', function() {
        this.style.transform = 'scale(1.1)';
    });
    
    scrollBtn.addEventListener('mouseleave', function() {
        this.style.transform = 'scale(1)';
    });
}

// Initialize Tooltips
function initializeTooltips() {
    const tooltipElements = document.querySelectorAll('[data-tooltip]');
    tooltipElements.forEach(element => {
        const tooltipText = element.getAttribute('data-tooltip');
        element.setAttribute('title', tooltipText);
    });
}

// Format number as Indian currency
function formatIndianCurrency(amount) {
    return '₹' + parseFloat(amount).toLocaleString('en-IN', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
}

// Validate form before submission
function validateTransactionForm(form) {
    const amount = form.querySelector('input[name="amount"]').value;
    const date = form.querySelector('input[name="expense_date"], input[name="income_date"]').value;
    const category = form.querySelector('select[name="category_id"]').value;
    
    if (!category) {
        alert('Please select a category');
        return false;
    }
    
    if (!amount || parseFloat(amount) <= 0) {
        alert('Please enter a valid amount');
        return false;
    }
    
    if (!date) {
        alert('Please select a date');
        return false;
    }
    
    return true;
}

// Add loading state to buttons
function addLoadingState(button) {
    const originalText = button.textContent;
    button.textContent = 'Processing...';
    button.disabled = true;
    
    return function() {
        button.textContent = originalText;
        button.disabled = false;
    };
}

// Animate numbers (count up effect)
function animateNumber(element, start, end, duration) {
    const range = end - start;
    const increment = range / (duration / 16);
    let current = start;
    
    const timer = setInterval(function() {
        current += increment;
        if ((increment > 0 && current >= end) || (increment < 0 && current <= end)) {
            current = end;
            clearInterval(timer);
        }
        element.textContent = formatIndianCurrency(current);
    }, 16);
}

// Export data to CSV (Optimized for Excel, Emojis, and clean formatting)
function exportToCSV(tableId, filename) {
    const table = document.getElementById(tableId);
    if (!table) return;
    
    let csv = [];
    const rows = table.querySelectorAll('tr');
    
    rows.forEach(row => {
        const cols = row.querySelectorAll('td, th');
        const csvRow = [];
        
        // Loop through columns, but skip the very last column (Actions/Delete button)
        for (let i = 0; i < cols.length - 1; i++) {
            // Replace extra spaces and new lines with a single space, then trim
            let text = cols[i].textContent.replace(/\s+/g, ' ').trim();
            csvRow.push('"' + text + '"');
        }
        csv.push(csvRow.join(','));
    });
    
    const csvContent = csv.join('\n');
    
    // '\ufeff' is a UTF-8 BOM. It forces Excel to read Emojis and the ₹ symbol correctly!
    const blob = new Blob(['\ufeff' + csvContent], { type: 'text/csv;charset=utf-8;' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = filename || 'export.csv';
    document.body.appendChild(a); // Required for Firefox support
    a.click();
    document.body.removeChild(a);
    window.URL.revokeObjectURL(url);
}

// Print current page
function printPage() {
    window.print();
}

// Confirm before leaving page if form has unsaved changes
let formChanged = false;
document.addEventListener('DOMContentLoaded', function() {
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        const inputs = form.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            input.addEventListener('change', function() {
                formChanged = true;
            });
        });
        
        form.addEventListener('submit', function() {
            formChanged = false;
        });
    });
});

window.addEventListener('beforeunload', function(e) {
    if (formChanged) {
        e.preventDefault();
        e.returnValue = '';
        return '';
    }
});

// Handle window resize
let resizeTimer;
window.addEventListener('resize', function() {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(function() {
        // Adjust layout if needed
        adjustLayout();
    }, 250);
});

function adjustLayout() {
    // Add any responsive adjustments here
    const isMobile = window.innerWidth <= 768;
    if (isMobile) {
        // Mobile-specific adjustments
    }
}

// Add keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Ctrl/Cmd + K for search
    if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
        e.preventDefault();
        const searchInput = document.querySelector('input[name="search"]');
        if (searchInput) {
            searchInput.focus();
        }
    }
    
    // Escape to close modals/alerts
    if (e.key === 'Escape') {
        // Close any open modals or alerts
    }
});


// ==========================================
// CSP Compliant Event Listeners 
// ==========================================
document.addEventListener('DOMContentLoaded', function() {
    
    // 1. Dark Mode Toggle (CSP Safe)
    const themeBtn = document.getElementById('theme-toggle-btn');
    if (themeBtn) {
        themeBtn.addEventListener('click', toggleTheme);
    }

    // 2. Export to CSV (CSP Safe) - NAYA CODE
    const exportBtn = document.getElementById('export-csv-btn');
    if (exportBtn) {
        exportBtn.addEventListener('click', function() {
            exportToCSV('transactionsTable', 'Expense_Report.csv');
        });
    }

    // 3. Toggle Password Visibility (CSP Safe)
    const toggleButtons = document.querySelectorAll('.toggle-password');
    toggleButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            const passwordInput = this.previousElementSibling;
            
            if (passwordInput && passwordInput.tagName === 'INPUT') {
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    this.textContent = '🙈'; 
                    this.setAttribute('title', 'Hide Password');
                } else {
                    passwordInput.type = 'password';
                    this.textContent = '👁️'; 
                    this.setAttribute('title', 'Show Password');
                }
            }
        });
    });

    // ==========================================
    // Floating AI Chatbot Injection & Logic
    // ==========================================
    if (document.querySelector('.user-menu')) {
        const chatHTML = `
            <div id="ai-chatbot-container" class="ai-chatbot-container">
                <div id="ai-chat-window" class="ai-chat-window hidden">
                    <div class="ai-chat-header">
                        <div class="ai-chat-title">🤖 AI Financial Advisor</div>
                        <button id="ai-chat-close" class="ai-chat-close">&times;</button>
                    </div>
                    <div id="ai-chat-messages" class="ai-chat-messages">
                        <div class="ai-message bot-message">Hi! I'm your AI advisor. Ask me anything about managing your finances!</div>
                    </div>
                    <div class="ai-chat-input-area">
                        <input type="text" id="ai-chat-input" placeholder="Ask a financial question..." autocomplete="off">
                        <button id="ai-chat-send">➤</button>
                    </div>
                </div>
                <button id="ai-chat-toggle" class="ai-chat-toggle" title="Chat with AI">🤖</button>
            </div>
        `;
        document.body.insertAdjacentHTML('beforeend', chatHTML);

        const chatToggle = document.getElementById('ai-chat-toggle');
        const chatWindow = document.getElementById('ai-chat-window');
        const chatClose = document.getElementById('ai-chat-close');
        const chatInput = document.getElementById('ai-chat-input');
        const chatSend = document.getElementById('ai-chat-send');
        const chatMessages = document.getElementById('ai-chat-messages');

        chatToggle.addEventListener('click', () => chatWindow.classList.toggle('hidden'));
        chatClose.addEventListener('click', () => chatWindow.classList.add('hidden'));

        // 1. Helper Function: Call Gemini API
        async function sendToAI(userMessage) {
            // 👇 YAHAN APNI ASLI API KEY DAALNA MAT BHOOLNA 👇
            const API_KEY = "AAPKI_GEMINI_API_KEY_YAHAN_DAALO"; 
const url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent?key=" + API_KEY;

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        contents: [{ parts: [{ text: "You are a financial advisor. Keep your response brief, direct, and actionable (maximum 2 sentences). Ask one short follow-up question. User: " + userMessage }] }]
                    })
                });

                const data = await response.json();
                
                // If API key is wrong or quota exceeded, this will catch it
                if(data.error) {
                    return "API Error: " + data.error.message;
                }

                const reply = data.candidates[0].content.parts[0].text;
                return reply.replace(/\*\*/g, '').replace(/\*/g, '');
            } catch (error) {
                return "System error: " + error.message;
            }
        }

        // 2. Main Logic: Send Message & Update UI
        const sendMessage = async () => {
            const text = chatInput.value.trim();
            if (!text) return;

            // User Message UI
            chatMessages.innerHTML += `<div class="ai-message user-message">${text}</div>`;
            chatInput.value = '';
            chatMessages.scrollTop = chatMessages.scrollHeight;

            // Loading Indicator UI
            const loadingId = 'loading-' + Date.now();
            chatMessages.innerHTML += `<div id="${loadingId}" class="ai-message bot-message">Typing...</div>`;
            chatMessages.scrollTop = chatMessages.scrollHeight;

            // Call the AI
            const aiReply = await sendToAI(text);

            // Remove Loading & Show AI Reply
            const loadingElement = document.getElementById(loadingId);
            if (loadingElement) loadingElement.remove();
            
            chatMessages.innerHTML += `<div class="ai-message bot-message">${aiReply}</div>`;
            chatMessages.scrollTop = chatMessages.scrollHeight;
        };

        chatSend.addEventListener('click', sendMessage);
        chatInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') sendMessage();
        });
    }
});