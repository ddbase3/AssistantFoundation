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

use Base3\AssistantFoundation\Dto\AiChatResult;

interface IAiChatModel {

	/**
	 * Executes a non-streaming chat completion and returns a normalized,
	 * provider-independent result including tool calls and usage metadata.
	 *
	 * @param array $messages
	 * @param array $tools
	 */
	public function complete(array $messages, array $tools = []): AiChatResult;

	/**
	 * Sends a message list to the assistant model and returns its response.
	 *
	 * @param array $messages List of messages:
	 *  [['role' => 'user', 'content' => 'Hi'], ...]
	 * @return string Assistant reply
	 */
	public function chat(array $messages): string;

	/**
	 * Returns the raw model response (full object).
	 * Can include tool calls if $tools are passed.
	 *
	 * @param array $messages
	 * @param array $tools Optional tool definitions
	 * @return mixed Raw result from API
	 */
	public function raw(array $messages, array $tools = []): mixed;

	/**
	 * Streams a chat completion and returns the normalized final result.
	 *
	 * Existing callbacks remain the live transport boundary. The returned
	 * result collects the final content and all metadata exposed by the
	 * provider stream.
	 *
	 * @param array $messages
	 * @param array $tools
	 * @param callable $onData function(string $delta): void
	 * @param ?callable $onMeta function(array $meta): void
	 */
	public function streamResult(
		array $messages,
		array $tools,
		callable $onData,
		?callable $onMeta = null
	): AiChatResult;

	/**
	 * Streams a chat completion in real-time.
	 * The model implementation MUST:
	 * - call $onData(string $deltaChunk) for every incremental content piece
	 * - call $onMeta(array $metaChunk) for finish_reason, ids, etc (optional)
	 * - stop streaming when the model signals completion
	 *
	 * @param array $messages   List of rich message objects
	 * @param array $tools      Tool definitions (optional)
	 * @param callable $onData  function(string $delta) : void
	 * @param callable $onMeta  function(array $meta) : void    // optional metadata
	 * @return void
	 */
	public function stream( array $messages, array $tools, callable $onData, ?callable $onMeta = null): void;

	/**
	 * Sets options like model, temperature, etc.
	 *
	 * @param array $options
	 * @return void
	 */
	public function setOptions(array $options): void;

	/**
	 * Optional: get options for debugging/logging.
	 */
	public function getOptions(): array;
}
