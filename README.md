# AssistantFoundation

## Purpose

AssistantFoundation is the shared contract package for assistant, agent, AI service, retrieval, parser, speech, and response-extension integrations in BASE3.

The package deliberately contains stable interfaces and provider-neutral data transfer objects. It does not select final providers and it does not own MissionBay orchestration internals.

The architectural rule is:

```text
consumer plugin
    -> AssistantFoundation contract
    -> runtime or implementation plugin
```

A reusable consumer should not need to import a concrete MissionBay, OpenAI, Mistral, Qdrant, parser, or speech implementation merely to express what it needs.

## Package boundary

AssistantFoundation is the correct home when a type is intended to cross plugin boundaries and one or more of the following are true:

* another runtime may implement the same behavior;
* a consumer should depend on a stable interface rather than an implementation plugin;
* a discoverable extension point must be shared by several plugins;
* a DTO is exchanged between runtime routers, agent implementations, UIs, jobs, or integrations;
* a provider-neutral AI, retrieval, parser, or speech result needs a common representation.

MissionBay-specific factories, flow nodes, resource factories, profile repositories, orchestration helpers, and internal state access remain in `Base3\MissionBay\Api` or MissionBay implementation namespaces.

Shared concrete routing and runtime composition belongs in AssistantRuntime.

## Directory structure

```text
AssistantFoundation/
├── docs/
├── src/
│   ├── Api/
│   ├── Dto/
│   ├── Event/
│   ├── Exception/
│   └── AssistantFoundationPlugin.php
├── test/
├── tpl/
└── VERSION
```

`AssistantFoundationPlugin` only registers the plugin object as a replaceable shared service. It intentionally does not perform runtime composition.

## Contract families

### Agent execution and runtime routing

The runtime-neutral execution surface is built around:

* `IAgentExecutionService`
* `IAgentRuntimeService`
* `IAgentRuntimeRegistry`
* `IAgentRuntimeSelector`
* `IAgentConversationService`
* `IAgentConversationRuntimeService`
* `IAgentTextTaskService`
* `IAgentTextTaskRuntimeService`
* `IAgentConfigFormService`
* `IAgentRuntimeConfigFormService`
* `IAgentEventSink`

These contracts allow a host such as Chatbot or a scheduled job to execute an agent without importing the concrete runtime implementation.

### Agent composition and orchestration extensions

MissionBay and other runtimes can expose discoverable components through:

* `IAgentStage`
* `IAgentActionPolicy`
* `IAgentCapabilityProvider`
* `IAgentCapabilitySelector`
* `IAgentModule`
* `IAgentContextContributor`
* `IAgentContextProfileProvider`
* `IAgentContextProfileService`
* `IAgentToolProfileProvider`
* `IAgentToolProfileService`
* `IAgentToolSet`
* `IAgentConfirmableToolSet`
* `IAgentSuspensionRepository`
* `IAgentToolResultCache`

The corresponding DTOs carry typed execution state, capability catalogs, action decisions, suspension data, tool results, validation records, budgets, and context-window assessments.

### AI model and provider adapters

Provider-neutral AI contracts include:

* `IAiChatModel`
* `IAiEmbeddingModel`
* `IImageGenerationModel`
* `IAiProvider`
* `IAiResult`
* `IAiModelConfigurationProvider`
* `IAiServiceTester`

Model implementations return typed result DTOs such as `AiChatResult`, `AiEmbeddingResult`, `AiImageResult`, `AiResultMetadata`, `AiUsage`, and `AiToolCall`.

### Configured service drivers

Service and connection discovery is expressed by:

* `IServiceDriverDefinition`
* `IConnectionDriverDefinition`

The definitions describe service types, implementation interfaces, implementation names, configuration schemas, defaults, supported connection types, and health-check metadata. They do not themselves choose active runtime records.

### Retrieval

The retrieval boundary consists of:

* `IRetrievalIndex`
* `IRetrievalCollectionDefinition`
* `IRetrievalFilterProvider`
* `IRetrievalIndexInspector`
* `IVectorSearch`
* `IConfigurableVectorSearch`
* `IPhoneticEncoder`

A domain-owned collection definition controls physical collection mapping, index schema, payload schema, agent-filter allowlists, context projection, validation, and optional phonetic representation selection.

### Parsing

`IFileParserService` is the provider-neutral configured parser-service contract. Parser requests and results use `ParserFileRequest`, `ParserServiceDefinition`, `ParserServiceResult`, `ParsedDocument`, and `ParsedDocumentBlock`.

### Speech

Speech integrations use:

* `ISpeechToTextService`
* `IRealtimeSpeechToTextSessionService`
* `ITextToSpeechService`
* `ITextToSpeechStream`

Complete STT and TTS operations are intentionally separate from realtime-session creation and TTS chunk streaming.

### Assistant response extensions

`IAssistantResponseExtension` allows a configured component to contribute runtime instructions plus an optional client plugin description without tying the host UI to one implementation plugin.

`IAssistantResponseExtensionExamples` may provide example prompts for UIs or diagnostics.

## DTO design

DTOs in `src/Dto` are provider-neutral values. Most are immutable and expose explicit getters plus `toArray()` and, where useful, `fromArray()`.

Important groups include:

* execution request and result DTOs;
* conversation and conversation-scope DTOs;
* typed agent state sections;
* capability catalog and selection DTOs;
* action review, approval, and resume DTOs;
* suspension DTOs;
* tool result, cache, and contract-validation DTOs;
* AI result and usage DTOs;
* parser DTOs;
* retrieval DTOs;
* speech DTOs;
* assistant response client-plugin DTOs.

Consumers should prefer these DTOs over undocumented arrays when the data crosses plugin boundaries.

## Runtime composition

AssistantFoundation does not wire the active runtime. `AssistantRuntime` provides the default shared registry, selector, routers, profile aggregation, suspension repository, and form composition. Runtime implementations such as MissionBay register named runtime services discoverable through the class map.

```mermaid
flowchart LR
    C[Consumer] --> E[IAgentExecutionService]
    E --> AR[AssistantRuntime router]
    AR --> R[Named runtime]
    R --> AF[AssistantFoundation DTOs and contracts]
```

## Documentation

* [FAQ](docs/faq.md)
* [Privacy and data processing](PRIVACY.md)

Start with:

* [overview](docs/overview.md)
* [architecture and boundary](docs/architecture-and-boundary.md)
* [agent runtime contracts](docs/agent-runtime-contracts.md)
* [agent state and DTOs](docs/agent-state-and-dtos.md)
* [AI model and provider contracts](docs/ai-model-and-provider-contracts.md)
* [retrieval contracts](docs/retrieval-contracts.md)
* [parser and speech contracts](docs/parser-and-speech-contracts.md)
* [assistant response extensions](docs/response-extensions.md)
* [service and connection drivers](docs/service-and-connection-drivers.md)
* [extension points](docs/extension-points.md)
* [API reference](docs/api-reference.md)
* [DTO reference](docs/dto-reference.md)

## Dependency direction

Reusable plugins should depend on AssistantFoundation interfaces and DTOs, not on MissionBay implementation classes, when replacement is expected.

Implementation plugins may depend on AssistantFoundation and implement its slots.

Project plugins or host bootstraps select final implementations.

## License

GPL-3.0.

## Typed conversation ownership (contract revision)

`AgentConversationScope` now carries `owner_type` (`user` or `session`) and `owner_id` rather than only an opaque owner hash. For authenticated owners, `owner_id` is the unchanged host-native ID provided through BASE3 `IUsermanager`; for session owners, the DTO provides `ownerIdForSession()` which derives an opaque identifier rather than retaining the authentication token. The `IAgentConversationMemory` lifecycle method is now `deleteConversationsByOwner(ownerType, ownerId)`; implementations and host deletion adapters must update together. Normal conversation use remains limited to the authenticated/current-session scope; authorized deletion of a previously deleted user's records does not depend on a current login. The storage policy, migration and encryption are implemented by plugins such as MissionBay, not by this Foundation.


### Discoverable fixed agent definitions

`IAgentDefinition` lets any plugin declare stable agent identities by classmap.
`IAgentConfigurationService` resolves these identities together with the
ordinary editable `agent` SettingsStore records. Implementations own storage
and configuration management; agent execution remains behind
`IAgentExecutionService`. See [agent runtime contracts](docs/agent-runtime-contracts.md).

## Public HITL request serialization and verified actor scopes (phase 2)

`AgentInteractionRequest::toArray()` preserves internal metadata for server-side orchestration, and `toPublicArray()` deliberately removes that metadata while retaining the request, action details, fingerprint and risk required for an informed human decision. A UI or external API must not expose a persisted suspension's internal resume/commit data. The existing DTO and repository contracts remain authoritative.

`AgentSuspensionScope::forConversation(channelId, conversationId, subjectKey)` accepts an optional, **server-verified** subject key to isolate active suspensions between users sharing a channel and conversation ID. Calls omitting `subjectKey` retain their original exact hash. This is a scope isolation detail, not a second authorization service or conversation store. The runtime owner remains responsible for validating and consuming the opaque resume handle.

## Code-owned orchestration profiles

`IAgentOrchestratorProfile` extends `IBase` and defines discoverable code-owned orchestration configuration. `getName()` is the lowercase unqualified class name, `getRuntimeId()` is static and matches the consuming runtime, `getId()` is the stable profile ID within that runtime, and `getSettings()` returns runtime-specific configuration without secrets or per-execution state. The owning runtime discovers, validates and materializes settings; the contract provides no engine, registry or persistence. Presentation labels may be localized by the owning plugin. No MissionBay DTO is part of the Foundation contract.

`IEmbeddingFilterCriterion` defines discoverable source-owned indexing selection. `EmbeddingSourceReference` carries a stable source identity and optional native container/item identifiers. Implementations should extend `AbstractEmbeddingFilterCriterion`. Matching failures must propagate rather than authorize exclusion; the existing inventory owner performs queue reconciliation.

### Embedding content inventory

`IEmbeddingContentProvider`, `AbstractEmbeddingContentProvider`, `ContentCursorDto`, `ContentUnitDto` and `ContentBatchDto` define a source-neutral complete inventory. Stable locators are required; numeric native IDs are optional. The Foundation owns contracts and DTOs only.

### Targeted inventory lookup

`IEmbeddingContentLookup` extends the existing `IEmbeddingContentProvider` with `fetchUnitBySourceIntId(int): ?ContentUnitDto`. Only providers with stable positive native numeric IDs implement this optional capability. The current unit uses the same identity and version semantics as `fetchChanged()`. `null` means authoritative absence; read failures throw. The inventory owner applies the same configured selection and fingerprint logic to both scan and point lookup. Providers continue to extend `AbstractEmbeddingContentProvider`; no separate lookup base or execution service is needed.

Collection diagnostics use the existing `IRetrievalIndex::getInfo()` operation: explicit confirmed existence or absence, optional counts and schema/status metadata. Backend failures remain errors. No extra lifecycle or inspection interface is required.

`IEmbeddingSelectionAwareContentProvider` optionally extends the existing page enumeration with the inventory owner's normalized criteria. It restricts the native candidate query before pagination, without changing source identities, cursor semantics or the authoritative matching and reconciliation path. Providers without this capability retain their existing enumeration contract.

## Code-owned configurations

`IAgentDefinition`, `IAgentOrchestratorProfile` (including its auto-selectable specialization) and the provider settings contracts `IConnectionDefinition` and `IServiceDefinition` extend CoreFoundation's `IFixedSettingsDefinition`. Implementations normally extend `AbstractFixedSettingsDefinition`; direct implementers must supply `isAvailableByDefault()`. `IConnectionConfigurationService` and `IServiceConfigurationService` own effective connection and provider service settings, respectively; they are separate from driver discovery. Effective provider activation requires both the service and its referenced connection to be enabled, without altering either stored flag. See [service and connection drivers](docs/service-and-connection-drivers.md).

## Optional workspace capability

`IAgentConversationWorkspaceService` is an additive optional capability exposed
by supporting conversation runtime services; existing conversation/memory
interfaces remain unchanged. The configured host and runtime own scope,
authorization and provider access. Implementations must not treat a string
conversation ID as authorization.

The optional `ARTIFACT_DOWNLOAD_LINK_CONTEXT_KEY` on this interface identifies
an in-process host callback in the existing execution context. Its arguments
are the artifact ID and exact ETag returned by an authorized workspace
operation. The host binds the callback to the current conversation and
configuration. It is not serialized, stored, accepted from the browser/model,
or used to grant permissions. A host without a download endpoint omits it.
A runtime may expose the resulting host link as artifact metadata, not a
provider URL. Actual downloads always require a fresh authorization check.

The optional workspace action arguments distinguish `area=input` (paginated
input file metadata, revision-bound path download and explicitly authorized
deletion) from the default `area=output` (published immutable artifacts).
The `delete` action requires `area=input`, a canonical non-root input file path
and the exact listed strong ETag. It reauthorizes write access, does not allocate
a workspace, and never deletes directories or work/output contents. The same
interface and host endpoint are used; method signatures are unchanged.
