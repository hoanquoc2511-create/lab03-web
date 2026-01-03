// Chờ DOM load xong
document.addEventListener('DOMContentLoaded', function() {
    
    // Thêm hiệu ứng smooth scroll 
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    });
    
    // Validate form trước khi submit
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const inputs = this.querySelectorAll('input[required]');
            let isValid = true;
            
            inputs.forEach(input => {
                if (!input.value.trim()) {
                    isValid = false;
                    input.style.borderColor = '#dc3545';
                } else {
                    input.style.borderColor = '#ddd';
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Vui lòng điền đầy đủ thông tin!');
            }
        });
    });
    
    // Thêm animation cho result box
    const resultBoxes = document.querySelectorAll('.result');
    resultBoxes.forEach((box, index) => {
        setTimeout(() => {
            box.style.opacity = '0';
            box.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                box.style.transition = 'all 0.5s ease';
                box.style.opacity = '1';
                box.style.transform = 'translateY(0)';
            }, 100);
        }, index * 100);
    });
    
    // Highlight active menu
    const currentPage = window.location.pathname.split('/').pop();
    const menuLinks = document.querySelectorAll('.menu a, .lab-section a');
    
    menuLinks.forEach(link => {
        if (link.getAttribute('href').includes(currentPage)) {
            link.style.backgroundColor = '#28a745';
        }
    });
    
    // Auto-hide notification sau 5 giây
    const notifications = document.querySelectorAll('.notification');
    notifications.forEach(notif => {
        setTimeout(() => {
            notif.style.opacity = '0';
            setTimeout(() => notif.remove(), 500);
        }, 5000);
    });
    
});

// Hàm validate số
function validateNumber(input, min = null, max = null) {
    const value = parseFloat(input.value);
    
    if (isNaN(value)) {
        input.style.borderColor = '#dc3545';
        return false;
    }
    
    if (min !== null && value < min) {
        input.style.borderColor = '#dc3545';
        return false;
    }
    
    if (max !== null && value > max) {
        input.style.borderColor = '#dc3545';
        return false;
    }
    
    input.style.borderColor = '#28a745';
    return true;
}

// Hàm hiển thị loading
function showLoading() {
    const loader = document.createElement('div');
    loader.className = 'loader';
    loader.innerHTML = '<div class="spinner"></div>';
    document.body.appendChild(loader);
}

// Hàm ẩn loading
function hideLoading() {
    const loader = document.querySelector('.loader');
    if (loader) {
        loader.remove();
    }
}

// Thêm CSS cho loader
const style = document.createElement('style');
style.textContent = `
    .loader {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
    }
    
    .spinner {
        width: 50px;
        height: 50px;
        border: 5px solid #f3f3f3;
        border-top: 5px solid #4CAF50;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
`;
document.head.appendChild(style);