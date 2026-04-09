<?php declare(strict_types=1);

namespace Manticoresearch\Buddy\Plugin\ShowIndexer;

use Manticoresearch\Buddy\Core\Plugin\BaseHandler;
use Manticoresearch\Buddy\Core\Task\Column;
use Manticoresearch\Buddy\Core\Task\Task;
use Manticoresearch\Buddy\Core\Task\TaskResult;

final class Handler extends BaseHandler {

	/**
	 * Конструктор (пустой, т.к. Payload не содержит параметров)
	 */
	public function __construct(public Payload $payload) {
	}

	/**
	 * Основной метод обработки запроса
	 */
	public function run(): Task {
		$taskFn = static function (): TaskResult {
			$indexerPath = '/usr/bin/indexer';
			
			// Проверка наличия бинарника
			if (!file_exists($indexerPath)) {
				return TaskResult::withError("Indexer binary not found at {$indexerPath}");
			}

			// Формируем команду: --all переиндексирует всё, --rotate уведомляет searchd
			// 2>&1 перенаправляет ошибки в стандартный вывод
			$command = escapeshellcmd($indexerPath) . ' --all --rotate 2>&1';

			$output = [];
			$returnCode = 0;
			exec($command, $output, $returnCode);
			$outputStr = implode("\n", $output);

			// Если команда завершилась с ошибкой
			if ($returnCode !== 0) {
				return TaskResult::withError(
					"Indexer failed with code {$returnCode}: " . substr($outputStr, 0, 500)
				);
			}

			// Формируем успешный ответ
			// Возвращаем краткий статус и полный вывод в отдельной колонке
			$row = [
				'status' => 'OK',
				'command' => 'indexer --all --rotate',
				'message' => 'Rotation completed',
				'output' => $outputStr ?: 'No output',
			];

			return TaskResult::withRow($row)
				->column('status', Column::String)
				->column('command', Column::String)
				->column('message', Column::String)
				->column('output', Column::String);
		};

		// Создаём и запускаем задачу
		// Пустой массив [] — параметры для сериализации (не нужны, т.к. всё в замыкании)
		return Task::create($taskFn, [])->run();
	}

	/**
	 * Возвращает свойства хендлера для фреймворка
	 */
	public function getProps(): array {
		return [];
	}
}
