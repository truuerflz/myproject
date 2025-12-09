<?php

namespace App;

class PasswordGenerator
{
    /**
     * Генерирует случайный пароль
     * 
     * @param int $length Длина пароля (по умолчанию 12)
     * @param bool $useSpecialChars Использовать специальные символи
     * @return string Сгенерированный пароль
     */
    public function generate($length = 12, $useSpecialChars = false)
    {

        if ($length <= 0) {
            throw new \InvalidArgumentException("Длина пароля должна быть больше 0");
        }
        
        if ($length > 100) {
            throw new \InvalidArgumentException("Длина пароля не может превышать 100 символов");
        }


        $lowercase = 'abcdefghijklmnopqrstuvwxyz';
        $uppercase = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $numbers = '0123456789';
        $special = '!@#$%^&*()-_=+[]{}|;:,.<>?';
        

        $characters = $lowercase . $uppercase . $numbers;
        
        if ($useSpecialChars) {
            $characters .= $special;
        }
        

        $password = '';
        $charCount = strlen($characters);
        
        for ($i = 0; $i < $length; $i++) {
            $password .= $characters[random_int(0, $charCount - 1)];
        }
        
        return $password;
    }
    
    /**
     * Проверяет надежность пароля
     * 
     * @param string $password Пароль для проверки
     * @return bool true если пароль надежный
     */
    public function isStrong($password)
    {
        if (strlen($password) < 8) {
            return false;
        }
        
        // Проверка на наличие разных типов символов
        $hasLowercase = preg_match('/[a-z]/', $password);
        $hasUppercase = preg_match('/[A-Z]/', $password);
        $hasNumbers = preg_match('/[0-9]/', $password);
        $hasSpecial = preg_match('/[!@#$%^&*()\-_=+\[\]{}|;:,.<>?]/', $password);
        
        $typesCount = (int)$hasLowercase + (int)$hasUppercase + (int)$hasNumbers + (int)$hasSpecial;
        
        return $typesCount >= 3;
    }
}