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

namespace Base3\AssistantFoundation\Test\Api;

use Base3\AssistantFoundation\Api\IServiceDriverDefinition;
use Base3\CoreFoundation\Api\IBase;
use PHPUnit\Framework\TestCase;

final class IServiceDriverDefinitionTest extends TestCase {

	public function testDefinitionIsDiscoverableBaseComponent(): void {
		$this->assertTrue(is_subclass_of(IServiceDriverDefinition::class, IBase::class));
	}

	public function testDefinitionContainsImplementationMapping(): void {
		$this->assertTrue(method_exists(IServiceDriverDefinition::class, 'getImplementationInterface'));
		$this->assertTrue(method_exists(IServiceDriverDefinition::class, 'getImplementationName'));
	}
}
