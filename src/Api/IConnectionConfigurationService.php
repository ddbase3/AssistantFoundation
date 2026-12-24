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

/**
 * Owns effective provider connection records in the existing "connection" group.
 * Returned settings are internal and may include secrets: callers must use the
 * existing safe display/export projection before returning data to a client.
 * Discovery and composition do not create or delete persistent records.
 */
interface IConnectionConfigurationService {

	/**
	 * @return array<string,mixed> Effective settings keyed by ID; available fixed
	 * records carry authoritative fixed and editable metadata. Excluded fixed
	 * IDs and their stored overrides are omitted. No records are seeded.
	 * @throws \Throwable On invalid or duplicate definitions or storage failure.
	 * @sideEffects Reads only.
	 */
	public function getConnections(): array;

	/**
	 * @param string $id Exact connection ID.
	 * @return array<string,mixed>|null Effective record or null if absent/excluded.
	 * @throws \Throwable On invalid or duplicate definitions or storage failure.
	 * @sideEffects Reads only.
	 */
	public function getConnection(string $id): ?array;

	/**
	 * @param string $id Exact connection ID.
	 * @return bool True if this identity is reserved by a discovered fixed definition,
	 *              including composition-excluded definitions.
	 * @throws \Throwable On invalid or duplicate definitions.
	 * @sideEffects Reads only.
	 */
	public function isFixed(string $id): bool;

	/**
	 * @param string $id Exact connection ID.
	 * @param array<string,mixed> $settings Complete connection settings, without
	 *                           trusting client-supplied ownership metadata.
	 * @param bool|null $creating True for create, false for edit, null for upsert
	 *                           as supported by the legacy administration API.
	 * @return void
	 * @throws \InvalidArgumentException For invalid settings, protected fixed
	 *         identity, unavailable/read-only definition or conflicting creation.
	 * @throws \Throwable On invalid or duplicate definitions or storage failure.
	 * @sideEffects Persists the supplied connection only, never its definition.
	 */
	public function saveConnection(string $id, array $settings, ?bool $creating = null): void;

	/**
	 * @param string $id Exact connection ID.
	 * @return void
	 * @throws \InvalidArgumentException For any fixed identity, even if excluded.
	 * @throws \Throwable On invalid or duplicate definitions or storage failure.
	 * @sideEffects Removes and saves only the ordinary stored record.
	 */
	public function deleteConnection(string $id): void;
}
