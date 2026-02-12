<?php
echo "--- CRM UNIT TEST START ---\n";

// 1. Подключаем реальный файл сервиса
$servicePath = '/var/www/html/components/com_crm/src/Service/StageManager.php';

if (file_exists($servicePath)) {
	require_once $servicePath;
} else {
	die("❌ КРИТИЧЕСКАЯ ОШИБКА: Файл сервиса не найден по пути $servicePath\n");
}

// 2. Универсальная функция проверки
function assertEquals($expected, $actual, $testName)
{
	if ($expected === $actual) {
		echo "✅ PASS: $testName (Result: $actual)\n";
		return true;
	} else {
		echo "❌ FAIL: $testName (Expected: $expected, Got: $actual)\n";
		return false;
	}
}

// 3. Инициализация сервиса (из твоего namespace)
$manager = new \Joomla\Component\Crm\Site\Service\StageManager();

echo "Running Stage Transition Tests...\n";

// ---------------------------------------------------------
// ШАГ ДЛЯ ТЗ: Тестируем переход Ice -> Contact Attempt
// ---------------------------------------------------------
$testName = "Test Stage Transition: Ice to Contact Attempt";
$expected = 'contact_attempt';
$actual   = $manager->getNextStage('ice');

assertEquals($expected, $actual, $testName);

echo "\n--- TEST FINISHED ---\n";
