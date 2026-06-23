<?php
/**
 * Система валидации.
 */

class Validator
{
    private array $errors = [];
    private array $data = [];
    
    public function __construct(array $data)
    {
        $this->data = $data;
    }
    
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
    
    public function minLength(string $field, int $min, string $label = ''): self
    {
        $value = $this->data[$field] ?? '';
        $value = is_string($value) ? trim($value) : '';
        
        if (!empty($value) && mb_strlen($value) < $min) {
            $label = $label ?: $field;
            $this->errors[$field][] = "Поле «{$label}» должно быть не менее {$min} символов.";
        }
        
        return $this;
    }
    
    public function maxLength(string $field, int $max, string $label = ''): self
    {
        $value = $this->data[$field] ?? '';
        $value = is_string($value) ? trim($value) : '';
        
        if (!empty($value) && mb_strlen($value) > $max) {
            $label = $label ?: $field;
            $this->errors[$field][] = "Поле «{$label}» должно быть не более {$max} символов.";
        }
        
        return $this;
    }
    
    public function regex(string $field, string $pattern, string $message, string $label = ''): self
    {
        $value = $this->data[$field] ?? '';
        $value = is_string($value) ? trim($value) : '';
        
        if (!empty($value) && !preg_match($pattern, $value)) {
            $this->errors[$field][] = $message;
        }
        
        return $this;
    }
    
    public function matches(string $field, string $matchField, string $label = ''): self
    {
        $value = $this->data[$field] ?? '';
        $matchValue = $this->data[$matchField] ?? '';
        
        if ($value !== $matchValue) {
            $this->errors[$field][] = "Поля не совпадают.";
        }
        
        return $this;
    }
    
    public function isValid(): bool
    {
        return empty($this->errors);
    }
    
    public function getErrors(): array
    {
        return $this->errors;
    }
}

function old(string $field, string $default = ''): string
{
    return isset($_POST[$field]) ? htmlspecialchars((string)$_POST[$field], ENT_QUOTES, 'UTF-8') : $default;
}