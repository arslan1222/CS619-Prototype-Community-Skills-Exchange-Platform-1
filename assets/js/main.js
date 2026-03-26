// Form validation
document.addEventListener('DOMContentLoaded', function() {
    // Password confirmation validation
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirm_password');
    
    if (confirmPassword) {
        confirmPassword.addEventListener('input', function() {
            if (password.value !== confirmPassword.value) {
                confirmPassword.setCustomValidity('Passwords do not match');
            } else {
                confirmPassword.setCustomValidity('');
            }
        });
    }
    
    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(function() {
                alert.remove();
            }, 500);
        }, 5000);
    });
});

// Search functionality
function searchSkills() {
    const searchInput = document.getElementById('searchInput');
    const categoryFilter = document.getElementById('categoryFilter');
    const levelFilter = document.getElementById('levelFilter');
    
    if (searchInput) {
        searchInput.addEventListener('keyup', filterSkills);
    }
    
    if (categoryFilter) {
        categoryFilter.addEventListener('change', filterSkills);
    }
    
    if (levelFilter) {
        levelFilter.addEventListener('change', filterSkills);
    }
}

function filterSkills() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const category = document.getElementById('categoryFilter').value;
    const level = document.getElementById('levelFilter').value;
    
    const skillCards = document.querySelectorAll('.skill-card');
    
    skillCards.forEach(function(card) {
        const title = card.querySelector('.card-title').textContent.toLowerCase();
        const description = card.querySelector('.card-text').textContent.toLowerCase();
        const cardCategory = card.dataset.category;
        const cardLevel = card.dataset.level;
        
        let matchesSearch = title.includes(searchTerm) || description.includes(searchTerm);
        let matchesCategory = !category || cardCategory === category;
        let matchesLevel = !level || cardLevel === level;
        
        if (matchesSearch && matchesCategory && matchesLevel) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}

// Rating system
function initializeRating() {
    const ratingStars = document.querySelectorAll('.rating-star');
    
    ratingStars.forEach(function(star) {
        star.addEventListener('mouseover', function() {
            const rating = this.dataset.rating;
            highlightStars(rating);
        });
        
        star.addEventListener('mouseout', function() {
            const currentRating = document.getElementById('current_rating').value;
            highlightStars(currentRating);
        });
        
        star.addEventListener('click', function() {
            const rating = this.dataset.rating;
            document.getElementById('current_rating').value = rating;
            highlightStars(rating);
        });
    });
}

function highlightStars(rating) {
    const stars = document.querySelectorAll('.rating-star');
    stars.forEach(function(star, index) {
        if (index < rating) {
            star.classList.add('active');
        } else {
            star.classList.remove('active');
        }
    });
}

// Booking confirmation
function confirmBooking(bookingId) {
    if (confirm('Are you sure you want to confirm this booking?')) {
        window.location.href = 'confirm-booking.php?id=' + bookingId;
    }
}

function cancelBooking(bookingId) {
    if (confirm('Are you sure you want to cancel this booking?')) {
        window.location.href = 'cancel-booking.php?id=' + bookingId;
    }
}

// Load more functionality
let currentPage = 1;

function loadMoreSkills() {
    currentPage++;
    
    fetch(`load-skills.php?page=${currentPage}`)
        .then(response => response.json())
        .then(data => {
            if (data.skills.length > 0) {
                appendSkills(data.skills);
            } else {
                document.getElementById('loadMoreBtn').style.display = 'none';
            }
        })
        .catch(error => console.error('Error:', error));
}

function appendSkills(skills) {
    const container = document.getElementById('skillsContainer');
    
    skills.forEach(function(skill) {
        const html = createSkillCard(skill);
        container.insertAdjacentHTML('beforeend', html);
    });
}

function createSkillCard(skill) {
    return `
        <div class="col-md-4 mb-4">
            <div class="card skill-card" data-category="${skill.category_id}" data-level="${skill.level}">
                <div class="card-body">
                    <h5 class="card-title">${skill.title}</h5>
                    <p class="card-text">${skill.description.substring(0, 100)}...</p>
                    <p><strong>Category:</strong> ${skill.category_name}</p>
                    <p><strong>Level:</strong> ${skill.level}</p>
                    <p><strong>Provider:</strong> ${skill.provider}</p>
                    <a href="skill-detail.php?id=${skill.id}" class="btn btn-primary">View Details</a>
                </div>
            </div>
        </div>
    `;
}

// Initialize tooltips
function initializeTooltips() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

// Handle AJAX form submissions
function handleFormSubmit(formId, callback) {
    const form = document.getElementById(formId);
    
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(form);
            
            fetch(form.action, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (callback) {
                    callback(data);
                }
            })
            .catch(error => console.error('Error:', error));
        });
    }
}

// Notification system
function checkNotifications() {
    fetch('get-notifications.php')
        .then(response => response.json())
        .then(data => {
            if (data.count > 0) {
                updateNotificationBadge(data.count);
                showNotificationToast(data.latest);
            }
        });
}

function updateNotificationBadge(count) {
    const badge = document.getElementById('notificationBadge');
    if (badge) {
        badge.textContent = count;
        badge.style.display = count > 0 ? 'inline' : 'none';
    }
}

function showNotificationToast(notification) {
    const toastContainer = document.getElementById('toastContainer');
    
    const toastHtml = `
        <div class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <strong class="me-auto">${notification.type}</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body">
                ${notification.message}
            </div>
        </div>
    `;
    
    toastContainer.insertAdjacentHTML('beforeend', toastHtml);
    
    const toastElement = toastContainer.lastElementChild;
    const toast = new bootstrap.Toast(toastElement);
    toast.show();
}

// Initialize all functions
document.addEventListener('DOMContentLoaded', function() {
    searchSkills();
    initializeRating();
    initializeTooltips();
    
    // Check notifications every 30 seconds if user is logged in
    if (document.getElementById('notificationBadge')) {
        checkNotifications();
        setInterval(checkNotifications, 30000);
    }
});

// Export functions for use in HTML
window.confirmBooking = confirmBooking;
window.cancelBooking = cancelBooking;
window.loadMoreSkills = loadMoreSkills;