<?php declare(strict_types=1);

namespace Base3\AssistantFoundation\Api;

use Base3\CoreFoundation\Settings\Api\IFixedSettingsDefinition;

/** Code-owned provider service settings, not a driver or runtime instance. */
interface IServiceDefinition extends IFixedSettingsDefinition {

	/**
	 * @return string Stable lowercase provider service type matching [a-z0-9._-]+;
	 *                determines the existing service-<type> settings group.
	 * @sideEffects None.
	 */
	public function getServiceType(): string;

	/**
	 * @return string Stable nonempty ID matching [a-z0-9._-]+, unique within its group.
	 * @sideEffects None.
	 */
	public function getId(): string;

	/**
	 * @return string Nonempty immutable display name.
	 * @sideEffects None.
	 */
	public function getLabel(): string;

	/**
	 * @return bool Whether operators may edit settings, excluding ID, name and type.
	 * @sideEffects None.
	 */
	public function isEditable(): bool;

	/**
	 * Supplies existing service settings (connection, driver, model, enabled, options).
	 * The owning service enforces ID, name and type. No credentials, storage writes,
	 * network requests or runtime lookups. Editable stored fields replace whole
	 * top-level defaults. Enabled is the service's own activation preference;
	 * the referenced connection must also be available and enabled for runtime use.
	 *
	 * @return array<string,mixed> Deterministic settings defaults.
	 * @sideEffects None.
	 */
	public function getDefaultSettings(): array;
}
