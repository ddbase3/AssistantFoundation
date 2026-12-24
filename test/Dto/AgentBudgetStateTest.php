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

namespace Base3\AssistantFoundation\Test\Dto;

use Base3\AssistantFoundation\Dto\AgentBudgetState;
use PHPUnit\Framework\TestCase;

final class AgentBudgetStateTest extends TestCase {

	public function testConstructedValuePreservesItsTransportData(): void {
		$budget = \Base3\AssistantFoundation\Dto\AgentBudget::unlimited();
		$dto = new AgentBudgetState($budget, [$budget, 'raw']);
		$this->assertSame($budget, $dto->getBudget());
		$this->assertSame([$budget, 'raw'], $dto->getAssessments());
		$this->assertSame($budget->toArray(), $dto->toArray()['budget']);
		$this->assertSame([$budget->toArray(), 'raw'], $dto->toArray()['assessments']);
		$this->assertSame(['budget' => null, 'assessments' => []], (new AgentBudgetState())->toArray());
	}
}
