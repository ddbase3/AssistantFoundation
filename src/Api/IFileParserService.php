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

use Base3\AssistantFoundation\Dto\ParserFileRequest;
use Base3\AssistantFoundation\Dto\ParserServiceResult;
use Base3\CoreFoundation\Api\IBase;

/**
 * Shared contract for parser services that accept concrete files.
 *
 * Implementations may be local or remote. The contract deliberately exposes
 * both normalized text and a structured/native result so consumers can choose
 * the representation that best fits their next processing stage.
 */
interface IFileParserService extends IBase {

	/**
	 * @param array<string,mixed> $options
	 */
	public function setOptions(array $options): void;

	/**
	 * @return array<string,mixed>
	 */
	public function getOptions(): array;

	public function getPriority(): int;

	public function supportsFile(ParserFileRequest $request): bool;

	public function parseFile(ParserFileRequest $request): ParserServiceResult;
}
