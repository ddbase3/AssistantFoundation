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

use Base3\AssistantFoundation\Api\IAgentStage;

final class AgentStageMount {

	public function __construct(
		private string $slot,
		private IAgentStage $stage,
		private int $order = 0
	) {
		$this->slot = AgentStageSlot::assert($this->slot);
	}

	public function getSlot(): string {
		return $this->slot;
	}

	public function getStage(): IAgentStage {
		return $this->stage;
	}

	public function getOrder(): int {
		return $this->order;
	}
}
