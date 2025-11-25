// ===== تهيئة الصفحة =====
document.addEventListener('DOMContentLoaded', function() {
    initializeMenuToggle();
    initializeHeaderScroll();
    initializeFormValidation();
    initializeFileUpload();
    initializeNotifications();
    initializeTooltips();
});

// ===== تبديل القائمة =====
function initializeMenuToggle() {
    const menuToggle = document.getElementById('menuToggle');
    const navMenu = document.getElementById('navMenu');

    if (menuToggle && navMenu) {
        menuToggle.addEventListener('click', function() {
            navMenu.classList.toggle('active');
            menuToggle.classList.toggle('active');
        });

        // إغلاق القائمة عند النقر على رابط
        navMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function() {
                navMenu.classList.remove('active');
                menuToggle.classList.remove('active');
            });
        });

        // إغلاق القائمة عند النقر خارجها
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.header')) {
                navMenu.classList.remove('active');
                menuToggle.classList.remove('active');
            }
        });
    }
}

// ===== تأثير الرأس عند التمرير =====
function initializeHeaderScroll() {
    const header = document.querySelector('.header');
    
    if (header) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
    }
}

// ===== التحقق من صحة النموذج =====
function initializeFormValidation() {
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
            }
        });

        // التحقق الفوري من المدخلات
        const inputs = form.querySelectorAll('input, textarea, select');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                validateField(this);
            });
        });
    });
}

function validateForm(form) {
    let isValid = true;
    const inputs = form.querySelectorAll('[required]');

    inputs.forEach(input => {
        if (!validateField(input)) {
            isValid = false;
        }
    });

    return isValid;
}

function validateField(field) {
    const value = field.value.trim();
    let isValid = true;
    let errorMessage = '';

    // التحقق من عدم ترك الحقل فارغاً
    if (field.hasAttribute('required') && !value) {
        isValid = false;
        errorMessage = 'هذا الحقل مطلوب';
    }

    // التحقق من البريد الإلكتروني
    if (field.type === 'email' && value) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(value)) {
            isValid = false;
            errorMessage = 'البريد الإلكتروني غير صحيح';
        }
    }

    // التحقق من كلمة المرور
    if (field.type === 'password' && value) {
        if (value.length < 6) {
            isValid = false;
            errorMessage = 'كلمة المرور يجب أن تكون 6 أحرف على الأقل';
        }
    }

    // التحقق من رقم الهاتف
    if (field.type === 'tel' && value) {
        const phoneRegex = /^[\d\s\-\+\(\)]{10,}$/;
        if (!phoneRegex.test(value)) {
            isValid = false;
            errorMessage = 'رقم الهاتف غير صحيح';
        }
    }

    // عرض/إخفاء رسالة الخطأ
    let errorElement = field.parentElement.querySelector('.form-error');
    if (!isValid) {
        if (!errorElement) {
            errorElement = document.createElement('div');
            errorElement.className = 'form-error';
            field.parentElement.appendChild(errorElement);
        }
        errorElement.textContent = errorMessage;
        field.style.borderColor = 'var(--error)';
    } else {
        if (errorElement) {
            errorElement.remove();
        }
        field.style.borderColor = '';
    }

    return isValid;
}

// ===== رفع الملفات =====
function initializeFileUpload() {
    const fileInputs = document.querySelectorAll('input[type="file"]');
    
    fileInputs.forEach(input => {
        input.addEventListener('change', function() {
            validateFile(this);
        });
    });
}

function validateFile(fileInput) {
    const file = fileInput.files[0];
    if (!file) return;

    const maxSize = 52428800; // 50MB
    const allowedExtensions = ['pdf', 'doc', 'docx', 'zip', 'rar', 'txt', 'pptx', 'xlsx', 'jpg', 'png', 'jpeg', 'gif'];
    
    // التحقق من حجم الملف
    if (file.size > maxSize) {
        showError('حجم الملف يتجاوز 50 ميجابايت');
        fileInput.value = '';
        return;
    }

    // التحقق من نوع الملف
    const ext = file.name.split('.').pop().toLowerCase();
    if (!allowedExtensions.includes(ext)) {
        showError('نوع الملف غير مدعوم');
        fileInput.value = '';
        return;
    }

    // عرض معلومات الملف
    const fileInfo = document.createElement('div');
    fileInfo.className = 'file-info';
    fileInfo.innerHTML = `
        <p><strong>الملف:</strong> ${file.name}</p>
        <p><strong>الحجم:</strong> ${formatFileSize(file.size)}</p>
    `;
    
    const existingInfo = fileInput.parentElement.querySelector('.file-info');
    if (existingInfo) {
        existingInfo.remove();
    }
    fileInput.parentElement.appendChild(fileInfo);
}

function formatFileSize(bytes) {
    const units = ['B', 'KB', 'MB', 'GB'];
    let size = bytes;
    let unitIndex = 0;

    while (size >= 1024 && unitIndex < units.length - 1) {
        size /= 1024;
        unitIndex++;
    }

    return size.toFixed(2) + ' ' + units[unitIndex];
}

// ===== الإشعارات =====
function initializeNotifications() {
    const notificationBell = document.getElementById('notificationBell');
    const notificationPanel = document.getElementById('notificationPanel');

    if (notificationBell && notificationPanel) {
        notificationBell.addEventListener('click', function() {
            notificationPanel.classList.toggle('active');
        });

        // إغلاق الإشعارات عند النقر خارجها
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.notification-container')) {
                notificationPanel.classList.remove('active');
            }
        });

        // تحديث الإشعارات كل 30 ثانية
        setInterval(updateNotifications, 30000);
    }
}

function updateNotifications() {
    fetch('api/notifications.php?action=get')
        .then(response => response.json())
        .then(data => {
            const notificationPanel = document.getElementById('notificationPanel');
            if (notificationPanel && data.notifications) {
                notificationPanel.innerHTML = '';
                data.notifications.forEach(notification => {
                    const notifElement = createNotificationElement(notification);
                    notificationPanel.appendChild(notifElement);
                });
            }
        })
        .catch(error => console.error('خطأ في تحديث الإشعارات:', error));
}

function createNotificationElement(notification) {
    const div = document.createElement('div');
    div.className = `notification-item notification-${notification.type}`;
    div.innerHTML = `
        <div class="notification-header">
            <h4>${notification.title}</h4>
            <span class="notification-time">${formatTime(notification.created_at)}</span>
        </div>
        <p>${notification.message}</p>
    `;
    return div;
}

function formatTime(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const diff = now - date;
    const minutes = Math.floor(diff / 60000);
    const hours = Math.floor(diff / 3600000);
    const days = Math.floor(diff / 86400000);

    if (minutes < 1) return 'الآن';
    if (minutes < 60) return `قبل ${minutes} دقيقة`;
    if (hours < 24) return `قبل ${hours} ساعة`;
    if (days < 7) return `قبل ${days} يوم`;
    
    return date.toLocaleDateString('ar-SA');
}

// ===== التلميحات =====
function initializeTooltips() {
    const tooltips = document.querySelectorAll('[data-tooltip]');
    
    tooltips.forEach(element => {
        element.addEventListener('mouseenter', function() {
            const tooltip = document.createElement('div');
            tooltip.className = 'tooltip';
            tooltip.textContent = this.getAttribute('data-tooltip');
            
            document.body.appendChild(tooltip);
            
            const rect = this.getBoundingClientRect();
            tooltip.style.top = (rect.top - tooltip.offsetHeight - 10) + 'px';
            tooltip.style.left = (rect.left + rect.width / 2 - tooltip.offsetWidth / 2) + 'px';
        });

        element.addEventListener('mouseleave', function() {
            const tooltip = document.querySelector('.tooltip');
            if (tooltip) {
                tooltip.remove();
            }
        });
    });
}

// ===== الرسائل =====
function showSuccess(message) {
    showMessage(message, 'success');
}

function showError(message) {
    showMessage(message, 'error');
}

function showWarning(message) {
    showMessage(message, 'warning');
}

function showInfo(message) {
    showMessage(message, 'info');
}

function showMessage(message, type = 'info') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} animate-slide-in-down`;
    alertDiv.innerHTML = `
        <span class="alert-icon">
            ${type === 'success' ? '✓' : type === 'error' ? '✕' : type === 'warning' ? '⚠' : 'ℹ'}
        </span>
        <span>${message}</span>
    `;

    const container = document.querySelector('.container') || document.body;
    container.insertBefore(alertDiv, container.firstChild);

    setTimeout(() => {
        alertDiv.style.animation = 'fadeOut 0.3s ease-out';
        setTimeout(() => alertDiv.remove(), 300);
    }, 5000);
}

// ===== تأكيد الحذف =====
function confirmDelete(message = 'هل أنت متأكد من حذف هذا العنصر؟') {
    return confirm(message);
}

// ===== معالجة النماذج بـ AJAX =====
function submitFormAjax(form, callback) {
    const formData = new FormData(form);
    const method = form.method.toUpperCase();
    const action = form.action;

    fetch(action, {
        method: method,
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showSuccess(data.message || 'تمت العملية بنجاح');
            if (callback) callback(data);
        } else {
            showError(data.message || 'حدث خطأ');
        }
    })
    .catch(error => {
        console.error('خطأ:', error);
        showError('حدث خطأ في الاتصال');
    });
}

// ===== تحميل المزيد =====
function loadMore(url, container) {
    fetch(url)
        .then(response => response.text())
        .then(html => {
            container.insertAdjacentHTML('beforeend', html);
        })
        .catch(error => {
            console.error('خطأ:', error);
            showError('فشل تحميل المزيد');
        });
}

// ===== البحث الفوري =====
function setupInstantSearch(inputSelector, resultsSelector, searchUrl) {
    const input = document.querySelector(inputSelector);
    const resultsContainer = document.querySelector(resultsSelector);

    if (!input) return;

    let searchTimeout;
    input.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        const query = this.value.trim();

        if (query.length < 2) {
            resultsContainer.innerHTML = '';
            return;
        }

        searchTimeout = setTimeout(() => {
            fetch(`${searchUrl}?q=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(data => {
                    resultsContainer.innerHTML = '';
                    if (data.results && data.results.length > 0) {
                        data.results.forEach(item => {
                            const div = document.createElement('div');
                            div.className = 'search-result';
                            div.innerHTML = `<a href="${item.url}">${item.title}</a>`;
                            resultsContainer.appendChild(div);
                        });
                    } else {
                        resultsContainer.innerHTML = '<p class="no-results">لا توجد نتائج</p>';
                    }
                })
                .catch(error => console.error('خطأ في البحث:', error));
        }, 300);
    });
}

// ===== التصدير إلى CSV =====
function exportToCSV(tableId, filename) {
    const table = document.getElementById(tableId);
    if (!table) return;

    let csv = [];
    const rows = table.querySelectorAll('tr');

    rows.forEach(row => {
        const cols = row.querySelectorAll('td, th');
        const csvRow = [];
        cols.forEach(col => {
            csvRow.push('"' + col.textContent.trim().replace(/"/g, '""') + '"');
        });
        csv.push(csvRow.join(','));
    });

    downloadCSV(csv.join('\n'), filename);
}

function downloadCSV(csv, filename) {
    const link = document.createElement('a');
    link.href = 'data:text/csv;charset=utf-8,' + encodeURIComponent(csv);
    link.download = filename;
    link.click();
}

// ===== الطباعة =====
function printElement(elementId) {
    const element = document.getElementById(elementId);
    if (!element) return;

    const printWindow = window.open('', '', 'height=600,width=800');
    printWindow.document.write(element.innerHTML);
    printWindow.document.close();
    printWindow.print();
}

// ===== التنسيق المشروط =====
function formatGrade(grade) {
    if (grade >= 90) return '<span style="color: var(--success);">ممتاز</span>';
    if (grade >= 80) return '<span style="color: var(--success);">جيد جداً</span>';
    if (grade >= 70) return '<span style="color: var(--warning);">جيد</span>';
    if (grade >= 60) return '<span style="color: var(--warning);">مقبول</span>';
    return '<span style="color: var(--error);">ضعيف</span>';
}

// ===== الدعم للتخزين المحلي =====
function saveToLocalStorage(key, value) {
    try {
        localStorage.setItem(key, JSON.stringify(value));
    } catch (e) {
        console.error('خطأ في حفظ البيانات:', e);
    }
}

function getFromLocalStorage(key) {
    try {
        const item = localStorage.getItem(key);
        return item ? JSON.parse(item) : null;
    } catch (e) {
        console.error('خطأ في استرجاع البيانات:', e);
        return null;
    }
}

function removeFromLocalStorage(key) {
    try {
        localStorage.removeItem(key);
    } catch (e) {
        console.error('خطأ في حذف البيانات:', e);
    }
}

// script.js

document.addEventListener('DOMContentLoaded', function() {
    const menuToggle = document.getElementById('menuToggle');
    const navMenu = document.getElementById('navMenu');

    if (menuToggle && navMenu) {
        menuToggle.addEventListener('click', function() {
            navMenu.classList.toggle('active');
        });
    }

    // (اختياري) إضافة ظل للرأس عند التمرير
    const header = document.querySelector('.header');
    if(header) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 10) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
    }
});

