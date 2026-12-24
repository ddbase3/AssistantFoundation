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

use Base3\AssistantFoundation\Dto\AgentActionReview;
use PHPUnit\Framework\TestCase;

final class AgentActionReviewTest extends TestCase {

	public function testReviewRoundTripRetainsUserFacingSummary(): void {
		$review = AgentActionReview::fromArray(['title' => ' Delete user ', 'message' => ' Confirm carefully ', 'summary' => ['user' => 'one']]);
		$this->assertSame('Delete user', $review->getTitle());
		$this->assertSame('Confirm carefully', $review->getMessage());
		$this->assertSame(['user' => 'one'], $review->getSummary());
		$this->assertSame($review->toArray(), AgentActionReview::fromArray($review->toArray())->toArray());
		$this->assertSame([], AgentActionReview::fromArray(['title' => 'Action', 'message' => 'Message', 'summary' => 'unexpected'])->getSummary());
	}

	public function testMissingTitleOrMessageIsRejected(): void {
		foreach ([['title' => '', 'message' => 'message'], ['title' => 'Title', 'message' => ' ']] as $data) {
			try {
				AgentActionReview::fromArray($data);
				$this->fail('Missing action review text accepted.');
			} catch (\InvalidArgumentException) {
				$this->addToAssertionCount(1);
			}
		}
	}
}
