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

use Base3\AssistantFoundation\Dto\AgentExecutionRequest;
use Base3\CoreFoundation\Api\IBase;

/**
 * Owns storage and materialization of one namespace of tool profiles.
 */
interface IAgentToolProfileProvider extends IBase {

	public static function getProviderId(): string;

	/**
	 * @return array<int,array<string,mixed>>
	 */
	public function getOptions(): array;

	public function hasProfile(string $profileId): bool;

	/**
	 * @param array<int,string> $profileIds
	 */
	public function resolve(array $profileIds, AgentExecutionRequest $request): IAgentToolSet;
}
