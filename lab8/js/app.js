/**
 * Клиентская логика веб-приложения.
 * Лабораторная работа №8.
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // Инициализация счётчиков символов
    initCharCounters();
    
    // Автоматическое скрытие уведомлений
    autoHideAlerts();
    
    // Подтверждение удаления
    initConfirmDelete();
    
    // Маски ввода
    initInputMasks();
});

/**
 * Инициализация счётчиков символов для textarea.
 */
function initCharCounters() {
    const textareas = document.querySelectorAll('textarea');
    
    textareas.forEach(function(textarea) {
        const maxLength = 1000;
        
        // Ищем или создаём счётчик
        let counter = textarea.parentElement.querySelector('.char-counter');
        if (!counter) {
            counter = document.createElement('div');
            counter.className = 'char-counter';
            counter.innerHTML = '<span class="char-count">0</span>/' + maxLength;
            textarea.parentElement.appendChild(counter);
        }
        
        const countSpan = counter.querySelector('.char-count');
        
        // Обновление счётчика при вводе
        textarea.addEventListener('input', function() {
            const length = this.value.length;
            countSpan.textContent = length;
            
            // Цветовая индикация
            counter.classList.remove('near-limit', 'over-limit');
            if (length > maxLength * 0.8) {
                counter.classList.add('near-limit');
            }
            if (length > maxLength) {
                counter.classList.add('over-limit');
            }
        });
        
        // Инициализация начального значения
        textarea.dispatchEvent(new Event('input'));
    });
}

/**
 * Автоматическое скрытие уведомлений через 5 секунд.
 */
function autoHideAlerts() {
    const alerts = document.querySelectorAll('.alert-success');
    
    alerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(function() {
                if (alert.parentElement) {
                    alert.style.display = 'none';
                }
            }, 500);
        }, 5000);
    });
}

/**
 * Подтверждение удаления.
 */
function initConfirmDelete() {
    const deleteButtons = document.querySelectorAll('.btn-delete');
    
    deleteButtons.forEach(function(button) {
        if (!button.hasAttribute('data-confirmed')) {
            button.setAttribute('data-confirmed', 'true');
            button.addEventListener('click', function(e) {
                if (!confirm('Вы уверены, что хотите удалить это сообщение?')) {
                    e.preventDefault();
                }
            });
        }
    });
}

/**
 * Маски ввода.
 */
function initInputMasks() {
    // Автоматический перевод логина в нижний регистр
    const usernameInputs = document.querySelectorAll('input[name="username"]:not([readonly])');
    
    usernameInputs.forEach(function(input) {
        input.addEventListener('input', function() {
            this.value = this.value.toLowerCase();
        });
    });
}