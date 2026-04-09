<?php declare(strict_types=1);

namespace Manticoresearch\Buddy\Plugin\ShowIndexer;

use Manticoresearch\Buddy\Core\Network\Request;
use Manticoresearch\Buddy\Core\Plugin\BasePayload;

final class Payload extends BasePayload {
	
	/**
	 * Проверяем, соответствует ли запрос нашему плагину
	 * Регистронезависимое сравнение с 'show indexer'
	 */
	public static function hasMatch(Request $request): bool {
		// Приводим к верхнему регистру и ищем точное совпадение команды
		$normalized = strtoupper(trim($request->payload));
		return $normalized === 'SHOW INDEXER' || str_starts_with($normalized, 'SHOW INDEXER ');
	}

	/**
	 * Создаём экземпляр плейлоада
	 * Для этой задачи нам не нужно извлекать дополнительные параметры
	 */
	public static function fromRequest(Request $request): static {
		return new static();
	}

	/**
	 * Возвращаем пустой массив свойств (нет параметров для отладки)
	 */
	public function getProps(): array {
		return [];
	}
}
