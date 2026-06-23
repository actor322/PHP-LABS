<?php
/**
 * Система серверной валидации данных.
 * Лабораторная работа №7.
 */

class Validator
{
    private array $errors = [];
    private array $data = [];
    
    /**
     * Конструктор принимает массив данных для проверки (обычно $_POST).
     */
    public function __construct(array $data)
    {
        $this->data = $data;
    }
    
    /**
     * Проверка: поле обязательно для заполнения.
     */
    public function required(string $field, string $label = ''): self
    {
        $value = $this->data[$field] ?? '';
        $value = is_string($value) ? trim($value) : '';
        
        if (empty($value)) {
            $label = $label ?: $field;
            $this->errors[$field][] = "Поле «{$label}» обязательно для заполнения.";
        }
        
        return $this;
    }
    
    /**
     * Проверка минимальной длины строки.
     */
    public function minLength(string $field, int $min, string $label = ''): self
    {
        $value = $this->data[$field] ?? '';
        $value = is_string($value) ? trim($value) : '';
        
        if (!empty($value) && mb_strlen($value) < $min) {
            $label = $label ?: $field;
            $this->errors[$field][] = "Поле «{$label}» должно содержать не менее {$min} символов.";
        }
        
        return $this;
    }
    
    /**
     * Проверка максимальной длины строки.
     */
    public function maxLength(string $field, int $max, string $label = ''): self
    {
        $value = $this->data[$field] ?? '';
        $value = is_string($value) ? trim($value) : '';
        
        if (!empty($value) && mb_strlen($value) > $max) {
            $label = $label ?: $field;
            $this->errors[$field][] = "Поле «{$label}» должно содержать не более {$max} символов.";
        }
        
        return $this;
    }
    
    /**
     * Проверка на соответствие регулярному выражению.
     */
    public function regex(string $field, string $pattern, string $message, string $label = ''): self
    {
        $value = $this->data[$field] ?? '';
        $value = is_string($value) ? trim($value) : '';
        
        if (!empty($value) && !preg_match($pattern, $value)) {
            $label = $label ?: $field;
            $this->errors[$field][] = $message;
        }
        
        return $this;
    }
    
    /**
     * Проверка совпадения двух полей (например, пароль и подтверждение).
     */
    public function matches(string $field, string $matchField, string $label = ''): self
    {
        $value = $this->data[$field] ?? '';
        $matchValue = $this->data[$matchField] ?? '';
        
        if ($value !== $matchValue) {
            $label = $label ?: $field;
            $this->errors[$field][] = "Поля не совпадают.";
        }
        
        return $this;
    }
    
    /**
     * Пользовательская функция проверки.
     */
    public function custom(string $field, callable $callback, string $message): self
    {
        $value = $this->data[$field] ?? '';
        
        if (!empty($value) && !$callback($value)) {
            $this->errors[$field][] = $message;
        }
        
        return $this;
    }
    
    /**
     * Возвращает true, если ошибок нет.
     */
    public function isValid(): bool
    {
        return empty($this->errors);
    }
    
    /**
     * Возвращает массив ошибок.
     */
    public function getErrors(): array
    {
        return $this->errors;
    }
    
    /**
     * Возвращает ошибки для конкретного поля (для отображения).
     */
    public function getFieldErrors(string $field): array
    {
        return $this->errors[$field] ?? [];
    }
    
    /**
     * Возвращает первую ошибку для поля.
     */
    public function getFirstError(string $field): string
    {
        return $this->errors[$field][0] ?? '';
    }
    
    /**
     * Проверяет, есть ли ошибка у поля.
     */
    public function hasError(string $field): bool
    {
        return !empty($this->errors[$field]);
    }
}

/**
 * Вспомогательная функция для получения старого значения поля формы.
 */
function old(string $field, string $default = ''): string
{
    return isset($_POST[$field]) ? htmlspecialchars((string)$_POST[$field], ENT_QUOTES, 'UTF-8') : $default;
}