<?php
namespace Framework;

class Validator
{
    private $data;
    private $rules;
    private $errors = [];

    public static function make($data, $rules)
    {
        return new self($data, $rules);
    }

    public function __construct($data, $rules)
    {
        $this->data = $data;
        $this->rules = $rules;
    }

    public function validate()
    {
        foreach ($this->rules as $field => $ruleString) {
            $rules = explode('|', $ruleString);
            $value = $this->data[$field] ?? null;

            foreach ($rules as $rule) {
                if ($rule === 'required') {
                    if ($value === null || $value === '') {
                        $this->errors[$field][] = "El campo $field es obligatorio.";
                    }
                } elseif ($rule === 'numeric') {
                    if ($value !== null && $value !== '' && !is_numeric($value)) {
                        $this->errors[$field][] = "El campo $field debe ser numérico.";
                    }
                } elseif (strpos($rule, 'min:') === 0) {
                    $min = (int) substr($rule, 4);
                    if ($value !== null && $value !== '' && mb_strlen($value) < $min) {
                        $this->errors[$field][] = "El campo $field debe tener al menos $min caracteres.";
                    }
                } elseif (strpos($rule, 'max:') === 0) {
                    $max = (int) substr($rule, 4);
                    if ($value !== null && $value !== '' && mb_strlen($value) > $max) {
                        $this->errors[$field][] = "El campo $field debe tener como máximo $max caracteres.";
                    }
                }
            }
        }

        if (!empty($this->errors)) {
            SessionManager::flash('errors', $this->errors);
            SessionManager::flash('old', $this->data);

            $referer = $_SERVER['HTTP_REFERER'] ?? '/';
            header('Location: ' . $referer);
            exit;
        }
    }
}
