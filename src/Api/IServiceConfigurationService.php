<?php declare(strict_types=1);

namespace Base3\AssistantFoundation\Api;

/** Owns effective provider service records in the existing service-<type> groups. */
interface IServiceConfigurationService {

	/**
	 * @param string $group Existing provider settings group.
	 * @return array<string,mixed> Records keyed by ID; fixed records carry authoritative
	 *         fixed/editable metadata. Includes disabled records, but excludes unavailable
	 *         definitions and their stored overrides. No automatic seeding.
	 * @throws \Throwable On storage failure or invalid/duplicate definitions.
	 * @sideEffects Reads only.
	 */
	public function getServices(string $group): array;

	/**
	 * @param string $group Existing provider settings group.
	 * @param string $id Exact record ID.
	 * @return array<string,mixed>|null Effective record or null if absent/excluded.
	 * @throws \Throwable On storage failure or invalid/duplicate definitions.
	 * @sideEffects Reads only.
	 */
	public function getService(string $group, string $id): ?array;

	/**
	 * @param string $group Existing provider settings group.
	 * @param string $id Exact record ID.
	 * @return bool Whether the ID is reserved by a fixed definition, including excluded ones.
	 * @throws \Throwable On invalid/duplicate definitions.
	 * @sideEffects Reads only.
	 */
	public function isFixed(string $group, string $id): bool;

	/**
	 * @param array<string,mixed> $settings An effective service record.
	 * @return bool True only if the service and its effective referenced connection
	 *         are enabled. This is not a connectivity, credential or permission test.
	 * @throws \Throwable On configuration lookup failure.
	 * @sideEffects Reads only; does not change or persist activation flags.
	 */
	public function isEnabled(array $settings): bool;

	/**
	 * @param string $group Existing provider settings group.
	 * @param string $id Exact record ID.
	 * @param array<string,mixed> $settings Complete settings, not a partial update.
	 * @param bool|null $creating Explicit create/edit intent; null retains legacy upsert.
	 * @return void
	 * @throws \InvalidArgumentException On identity conflict or protected fixed record.
	 * @throws \Throwable On storage failure or invalid/duplicate definitions.
	 * @sideEffects Persists only the addressed settings record, without ownership metadata.
	 */
	public function saveService(string $group, string $id, array $settings, ?bool $creating = null): void;

	/**
	 * @param string $group Existing provider settings group.
	 * @param string $id Exact record ID.
	 * @return void
	 * @throws \InvalidArgumentException For any reserved fixed ID, even if excluded.
	 * @throws \Throwable On storage failure or invalid/duplicate definitions.
	 * @sideEffects Removes and saves the addressed ordinary record.
	 */
	public function deleteService(string $group, string $id): void;
}
