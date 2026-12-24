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

use Base3\AssistantFoundation\Dto\AgentConversationRequest;

/**
 * Optional conversation capability of the configured runtime.
 */
interface IAgentConversationWorkspaceService {

	/**
	 * Optional trusted per-execution context entry for host artifact download links.
	 * Value: Closure(string $artifactId, string $etag): string, bound by the
	 * host to the current conversation and configuration. It is not a permission
	 * grant, not model input, and must not be persisted or reconstructed from JSON.
	 * The runtime may invoke it only for artifacts returned by its authorized
	 * workspace operations. The returned host link must reauthorize on access.
	 * Hosts without a download endpoint omit the context entry.
	 */
	public const ARTIFACT_DOWNLOAD_LINK_CONTEXT_KEY = 'host_workspace_artifact_download_link';

	/**
	 * Perform one explicitly requested operation on the current actor's existing conversation.
	 * The implementation owns provider identity, permissions and durable references. Never accept
	 * a provider, sandbox, workspace, owner or authorization decision from the caller.
	 *
	 * @param AgentConversationRequest $request Trusted host-created request with effective settings.
	 * @param string $conversationId Existing conversation identity within the trusted channel.
	 * @param string $action One of list, upload, download, delete, install, install_artifact;
	 * release is reserved for the trusted host session lifecycle.
	 * @param array<string,mixed> $arguments Action-specific file name/length, artifact ID, SHA-256, ETag or cursor.
	 * For list/download, optional area "input" selects input files (canonical input/ path and exact ETag
	 * for download); omitted area or "output" selects published immutable artifacts. Independent cursors
	 * are scoped to their listing. No raw work/ or output/ path is accessible through host downloads.
	 * Delete MUST explicitly select area "input" and a canonical non-root input/ file path with
	 * its exact listed strong ETag. It MUST reauthorize the current actor for write access,
	 * delete only that regular file through the existing provider (not recursively), and MUST NOT
	 * allocate a workspace, delete a replacement revision, or expose work/output deletion.
	 * @param resource|null $stream Caller-owned input stream for upload/install, output stream for download;
	 * null for deletion.
	 * @return array<string,mixed> Operation metadata; no credentials or provider routing references.
	 * An input listing returns items with canonical path, display filename relative to input/,
	 * size_bytes and ETag, a next_cursor (null when complete) and limit. Directories are not
	 * downloadable items. A download returns the attachment name and verified size_bytes.
	 * A delete returns ['deleted' => true, 'path' => the canonical path] only after provider confirmation.
	 * @throws \Throwable Denial, unsupported capability, invalid arguments, missing file,
	 * stale revision or provider failure. Downloads and deletion never allocate;
	 * partial download streams must be discarded on failure.
	 */
	public function workspaceAction(AgentConversationRequest $request, string $conversationId, string $action, array $arguments = [], mixed $stream = null): array;
}
