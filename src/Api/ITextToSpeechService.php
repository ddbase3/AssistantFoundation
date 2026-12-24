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

use Base3\AssistantFoundation\Dto\TextToSpeechRequest;
use Base3\AssistantFoundation\Dto\TextToSpeechResult;

interface ITextToSpeechService {

	/**
	 * Synthesizes the complete audio payload before returning.
	 */
	public function synthesize(TextToSpeechRequest $request): TextToSpeechResult;

	/**
	 * Streams audio chunks while synthesis is running.
	 *
	 * Implementations must not buffer the complete audio payload solely to
	 * populate the returned result. The stream is the authoritative audio
	 * transport for this operation.
	 */
	public function stream(
		TextToSpeechRequest $request,
		ITextToSpeechStream $stream
	): TextToSpeechResult;
}
