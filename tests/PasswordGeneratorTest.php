<?php

use PHPUnit\Framework\TestCase;
use App\PasswordGenerator;

class PasswordGeneratorTest extends TestCase
{
    private $passwordGenerator;
    
    protected function setUp(): void
    {
        $this->passwordGenerator = new PasswordGenerator();
    }
    
    /**
     * Тест 1: Проверка генерации пароля стандартной длины
     */
    public function testGenerateDefaultLength()
    {
        $password = $this->passwordGenerator->generate();
        
        $this->assertEquals(13, strlen($password));
        
        $this->assertNotEmpty($password);
    }
    
    /**
     * Тест 2: Генерация пароля определенной длины
     */
    public function testGenerateCustomLength()
    {
        $length = 15;
        $password = $this->passwordGenerator->generate($length);
        
        $this->assertEquals($length, strlen($password));
    }
    
    /**
     * Тест 3: Генерация пароля без специальных символов
     */
    public function testGenerateWithoutSpecialChars()
    {
        $password = $this->passwordGenerator->generate(20, false);
        
        $this->assertEquals(1, preg_match('/^[a-zA-Z0-9]+$/', $password));
    }
    
    /**
     * Тест 4: Генерация пароля со специальными символами
     */
    public function testGenerateWithSpecialChars()
    {
        $password = $this->passwordGenerator->generate(20, true);
        
        $this->assertEquals(0, preg_match('/^[a-zA-Z0-9]+$/', $password));
    }
    
    /**
     * Тест 5: Проверка на неправильную длину (отрицательная)
     */
    public function testGenerateWithNegativeLength()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage("Длина пароля должна быть больше 0");
        
        $this->passwordGenerator->generate(-5);
    }
    
    /**
     * Тест 6: Проверка на слишком большую длину
     */
    public function testGenerateWithTooLongPassword()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage("Длина пароля не может превышать 100 символов");
        
        $this->passwordGenerator->generate(150);
    }
    
    /**
     * Тест 7: Проверка надежности пароля
     */
    public function testIsStrongPassword()
    {
        // Слабые пароли
        $this->assertFalse($this->passwordGenerator->isStrong('short'));
        $this->assertFalse($this->passwordGenerator->isStrong('onlylowercaseletters'));
        
        // Сильные пароли
        $this->assertTrue($this->passwordGenerator->isStrong('StrongPass123'));
        $this->assertTrue($this->passwordGenerator->isStrong('Strong@Pass123'));
    }
    
    /**
     * Тест 8: Проверка уникальности паролей
     * (два сгенерированных пароля не должны быть одинаковыми)
     */
    public function testPasswordUniqueness()
    {
        $password1 = $this->passwordGenerator->generate(12, true);
        $password2 = $this->passwordGenerator->generate(12, true);
        
        $this->assertNotEquals($password1, $password2);
    }
    
    /**
     * Тест 9: Проверка состава символов в пароле
     */
    public function testPasswordCharacterSet()
    {
        $password = $this->passwordGenerator->generate(50, true);
        
        $chars = str_split($password);
        $validChars = array_merge(
            range('a', 'z'),
            range('A', 'Z'),
            ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
            str_split('!@#$%^&*()-_=+[]{}|;:,.<>?')
        );
        
        foreach ($chars as $char) {
            $this->assertContains($char, $validChars, "Пароль содержит недопустимый символ: $char");
        }
    }
    
    /**
     * Тест 10: Генерация очень короткого пароля
     */
    public function testGenerateMinimalLength()
    {
        $password = $this->passwordGenerator->generate(1);
        $this->assertEquals(1, strlen($password));
    }
}