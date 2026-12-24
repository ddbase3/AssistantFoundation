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

namespace Base3\AssistantFoundation\Api;

use Base3\AssistantFoundation\Dto\AiImageResult;
use Base3\CoreFoundation\Api\IBase;

/**
 * Provider-neutral image generation model contract.
 */
interface IImageGenerationModel extends IBase {

	/**
	 * Generates images and returns normalized provider and usage metadata.
	 *
	 * @param array<string,mixed> $options
	 */
	public function generateResult(string $prompt, array $options = []): AiImageResult;

	/**
	 * @param array<string,mixed> $options
	 */
	public function setOptions(array $options): void;

	/**
	 * @return array<string,mixed>
	 */
	public function getOptions(): array;

	/**
	 * @param array<string,mixed> $options
	 * @return array<int,array<string,mixed>>
	 */
	public function generate(string $prompt, array $options = []): array;
}
