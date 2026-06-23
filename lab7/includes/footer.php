        </main>
        
        <footer class="main-footer">
            <p>© <?= date('Y') ?> Лабораторная работа №6 | CRUD с JSON | Все права защищены</p>
        </footer>
    </div>
    <script>
// Клиентская валидация (дополняет серверную)
document.addEventListener('DOMContentLoaded', function() {
    // Счётчик символов для textarea
    const textareas = document.querySelectorAll('textarea[maxlength], textarea[data-maxlength]');
    textareas.forEach(function(textarea) {
        const maxLength = textarea.getAttribute('maxlength') || textarea.getAttribute('data-maxlength');
        if (!maxLength) return;
        
        // Создаём счётчик, если его нет
        let counter = textarea.parentElement.querySelector('.char-counter');
        if (!counter) {
            counter = document.createElement('div');
            counter.className = 'char-counter';
            counter.innerHTML = '<span class="char-count">0</span>/' + maxLength;
            textarea.parentElement.appendChild(counter);
        }
        
        const countSpan = counter.querySelector('.char-count');
        
        textarea.addEventListener('input', function() {
            const length = this.value.length;
            countSpan.textContent = length;
            
            counter.classList.remove('near-limit', 'over-limit');
            if (length > maxLength * 0.9) {
                counter.classList.add('near-limit');
            }
            if (length > maxLength) {
                counter.classList.add('over-limit');
            }
        });
        
        // Инициализация
        const event = new Event('input');
        textarea.dispatchEvent(event);
    });
    
    // Автоматически скрывать alert-сообщения через 5 секунд
    const alerts = document.querySelectorAll('.alert-success');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(function() {
                alert.style.display = 'none';
            }, 500);
        }, 5000);
    });
});
</script>
</body>
</html>