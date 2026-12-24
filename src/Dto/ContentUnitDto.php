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

namespace Base3\AssistantFoundation\Dto;

/**
 * ContentUnitDto
 *
 * Normalized content unit record emitted by providers.
 */
final class ContentUnitDto {

	public function __construct(
		public readonly string $sourceSystem,
		public readonly string $sourceKind,
		public readonly string $sourceLocator,
		public readonly ?int $containerObjId,
		public readonly ?int $sourceIntId,
		public readonly ?string $title,
		public readonly ?string $description,
		public readonly ?string $contentUpdatedAt,
		public readonly ?string $contentVersionToken
	) {}
}
