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

final class SpeechToTextRequest {

	/**
	 * @param array<string,mixed> $options
	 */
	public function __construct(
		private readonly string $serviceId,
		private readonly string $audio,
		private readonly string $mimeType = 'audio/wav',
		private readonly string $language = '',
		private readonly array $options = []
	) {}

	public function getServiceId(): string {
		return $this->serviceId;
	}

	public function getAudio(): string {
		return $this->audio;
	}

	public function getMimeType(): string {
		return $this->mimeType;
	}

	public function getLanguage(): string {
		return $this->language;
	}

	/**
	 * @return array<string,mixed>
	 */
	public function getOptions(): array {
		return $this->options;
	}
}
