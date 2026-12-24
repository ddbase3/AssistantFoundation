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

/**
 * Interface for storing and retrieving memory during agent execution.
 * Supports chat history per node and runtime memory prioritization.
 */
interface IAgentMemory extends IBase {

	/**
	 * Returns the chat history associated with a specific node.
	 *
	 * @param string $nodeId ID of the node.
	 * @return array Array of message objects (each typically including id, role, content, timestamp, feedback).
	 */
	public function loadNodeHistory(string $nodeId): array;

	/**
	 * Appends a complete message object to the chat history of a given node.
	 *
	 * @param string $nodeId  ID of the node.
	 * @param array  $message Message object containing at least:
	 *                        - id        (string) Unique message ID
	 *                        - role      (string) Sender role, e.g. 'user' or 'assistant'
	 *                        - content   (string) Message content
	 *                        - timestamp (string) ISO 8601 timestamp
	 *                        - feedback  (?string) Optional feedback
	 */
	public function appendNodeHistory(string $nodeId, array $message): void;

	/**
	 * Sets or clears feedback for a specific message in a node's history.
	 *
	 * @param string  $nodeId    ID of the node.
	 * @param string  $messageId ID of the message within the node's history.
	 * @param ?string $feedback  Text feedback, or null to reset.
	 * @return bool True if the message was found and updated, false otherwise.
	 */
	public function setFeedback(string $nodeId, string $messageId, ?string $feedback): bool;

	/**
	 * Clears the chat history for a specific node.
	 *
	 * @param string $nodeId ID of the node to reset.
	 */
	public function resetNodeHistory(string $nodeId): void;

	/**
	 * Defines the priority for this memory instance.
	 *
	 * Lower numbers indicate higher priority (executed earlier).
	 *
	 * @return int
	 */
	public function getPriority(): int;
}
