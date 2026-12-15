<?php declare(strict_types=1);

namespace Base3\AssistantFoundation\Api;

use Base3\CoreFoundation\Settings\Api\IFixedSettingsDefinition;

/**
 * Declares a permanent, reusable provider connection in the "connection" group.
 * This is a settings definition, not an IConnectionDriverDefinition or a client.
 * The owning configuration service merges editable settings and enforces identity.
 */
interface IConnectionDefinition extends IFixedSettingsDefinition {

	/**
	 * @return string Stable unique connection ID matching [a-z0-9._-]+.
	 * @sideEffects None.
	 */
	public function getId(): string;

	/**
	 * @return string Nonempty code-owned display name; immutable in administration.
	 * @sideEffects None.
	 */
	public function getLabel(): string;

	/**
	 * @return bool Whether operators may change the configuration, excluding ID and name.
	 * @sideEffects None.
	 */
	public function isEditable(): bool;

	/**
	 * Supplies settings in the existing connection schema (type, driver, baseUrl,
	 * auth, timeoutSeconds, scope, enabled, options). ID and name are enforced by
	 * the service. No credential values, runtime lookups or storage operations.
	 * Authenticated connections without provisioned credentials must default to
	 * enabled=false. Stored editable settings replace whole top-level fields.
	 *
	 * @return array<string,mixed> Deterministic connection defaults.
	 * @sideEffects None.
	 */
	public function getDefaultSettings(): array;
}
