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

use Base3\CoreFoundation\Api\IBase;

interface IAgentRuntimeRegistry extends IBase {

	/**
	 * @return array<int,string>
	 */
	public function getRuntimeIds(): array;

	/**
	 * @return array<int,array<string,mixed>>
	 */
	public function getRuntimeOptions(): array;

	public function hasRuntime(string $runtimeId): bool;

	public function getExecutionService(string $runtimeId): IAgentRuntimeService;

	public function getConfigFormService(string $runtimeId): IAgentRuntimeConfigFormService;

	public function getConversationService(string $runtimeId): IAgentConversationRuntimeService;

	public function getTextTaskService(string $runtimeId): IAgentTextTaskRuntimeService;
}
