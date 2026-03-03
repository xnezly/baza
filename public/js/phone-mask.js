/**
 * Маска для ввода телефона в формате +7 (___) ___-__-__
 * Подключается к input с type="tel" и data-атрибутом
 */

document.addEventListener('DOMContentLoaded', function() {
    // Находим все поля с атрибутом data-phone-mask
    const phoneInputs = document.querySelectorAll('[data-phone-mask]');

    phoneInputs.forEach(function(input) {
        initPhoneMask(input);
    });
});

/**
 * Инициализация маски на конкретном поле
 */
function initPhoneMask(input) {
    const maskPhone = (value) => {
        // Оставляем только цифры
        let cleaned = ('' + value).replace(/\D/g, '');

        // Если начинается с 8, заменяем на 7
        if (cleaned.startsWith('8')) {
            cleaned = '7' + cleaned.slice(1);
        }

        // Если не начинается с 7, добавляем 7
        if (!cleaned.startsWith('7')) {
            cleaned = '7' + cleaned;
        }

        // Ограничиваем длину (код страны + 10 цифр)
        cleaned = cleaned.slice(0, 11);

        // Формируем строку +7 (XXX) XXX-XX-XX
        let formatted = '+7';
        if (cleaned.length > 1) {
            formatted += ' (' + cleaned.substring(1, 4);
        }
        if (cleaned.length >= 5) {
            formatted += ') ' + cleaned.substring(4, 7);
        }
        if (cleaned.length >= 8) {
            formatted += '-' + cleaned.substring(7, 9);
        }
        if (cleaned.length >= 10) {
            formatted += '-' + cleaned.substring(9, 11);
        }

        return formatted;
    };

    // Обработчик ввода
    input.addEventListener('input', function(e) {
        const formatted = maskPhone(e.target.value);
        e.target.value = formatted;
    });

    // Обработчик вставки (paste)
    input.addEventListener('paste', function(e) {
        e.preventDefault();
        const pasted = e.clipboardData.getData('text');
        this.value = maskPhone(pasted);
        this.dispatchEvent(new Event('input'));
    });

    // Очистка при фокусе, если поле пустое или только +7
    input.addEventListener('focus', function() {
        if (this.value === '+7' || this.value === '') {
            this.value = '';
        }
    });

    // Восстановление маски при потере фокуса
    input.addEventListener('blur', function() {
        if (this.value) {
            this.value = maskPhone(this.value);
        }
    });
}
