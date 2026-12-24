<?php declare(strict_types=1);

/***********************************************************************
 * This file is part of AssistantFoundation for BASE3 Framework.
 *
 * AssistantFoundation extends the BASE3 framework with a unified API
 * foundation for assistants, chatbots, and agent-based systems.
 * It provides shared interfaces for modular AI integration.
 *
 * Developed by Daniel Dahme
 * Licensed under GPL-3.0-or-later
 * https://www.gnu.org/licenses/gpl-3.0.en.html
 *
 * https://base3.de/v/assistantfoundation
 * https://github.com/ddbase3/AssistantFoundation
 **********************************************************************/

namespace Base3\AssistantFoundation\Base;

use Base3\AssistantFoundation\Api\IEmbeddingFilterCriterion;
use Base3\AssistantFoundation\Dto\EmbeddingSourceReference;

/**
 * Neutral shared validation for concrete embedding inclusion criteria.
 */
abstract class AbstractEmbeddingFilterCriterion implements IEmbeddingFilterCriterion {

	public function acceptsSourceKind(string $sourceKind, array $config): bool {
		return true;
	}

	protected function assertSource(EmbeddingSourceReference $source): void {
		if ($source->sourceSystem !== $this->getSourceSystem()) {
			throw new \InvalidArgumentException('Embedding criterion does not support the source system.');
		}
	}

	/**
	 * @return string[] Canonical list of nonempty strings.
	 */
	protected function normalizeValues(array $config, bool $allowEmpty = false): array {
		if (array_keys($config) !== ['values'] || !is_array($config['values']) || !array_is_list($config['values'])) {
			throw new \InvalidArgumentException('Embedding criterion requires a values list.');
		}
		$values = [];
		foreach ($config['values'] as $value) {
			if (!is_string($value) || trim($value) === '') {
				throw new \InvalidArgumentException('Embedding criterion values must be nonempty strings.');
			}
			$values[] = trim($value);
		}
		$values = array_values(array_unique($values));
		sort($values, SORT_STRING);
		if (!$allowEmpty && $values === []) {
			throw new \InvalidArgumentException('Embedding criterion requires at least one value.');
		}
		return $values;
	}
}
