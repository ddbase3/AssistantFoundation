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

use Base3\AssistantFoundation\Api\IImageGenerationModel;
use Base3\CoreFoundation\Api\IBase;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;

final class IImageGenerationModelTest extends TestCase {

	public function testImageModelIsDiscoverable(): void {
		$this->assertTrue(is_subclass_of(IImageGenerationModel::class, IBase::class));
	}

	public function testImageModelReturnsNormalizedResult(): void {
		$this->assertSame(
			'Base3\AssistantFoundation\\Dto\\AiImageResult',
			(string)(new ReflectionMethod(IImageGenerationModel::class, 'generateResult'))->getReturnType()
		);
	}

	public function testImageModelContainsExpectedOperations(): void {
		$this->assertTrue(method_exists(IImageGenerationModel::class, 'generate'));
		$this->assertTrue(method_exists(IImageGenerationModel::class, 'setOptions'));
		$this->assertTrue(method_exists(IImageGenerationModel::class, 'getOptions'));
	}
}
