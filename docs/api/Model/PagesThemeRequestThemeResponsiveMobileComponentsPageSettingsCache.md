# # PagesThemeRequestThemeResponsiveMobileComponentsPageSettingsCache

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**cdn** | **bool** | Let CDNs (yours or ours) cache this page when nothing on it varies per visitor. Default false. | [optional]
**s_max_age** | **int** | Seconds a CDN may serve its copy. Default 300. | [optional]
**stale_while_revalidate** | **int** | Seconds a CDN may serve a stale copy while it refetches. Default 3600. | [optional]
**cloudflare_purge** | **bool** | Purge your own Cloudflare zone (Integrations → Cloudflare) when the page changes. Default false. | [optional]
**cloudflare_purge_mode** | **string** | files: every URL of the page (base, each language, ?lang&#x3D;), any plan. prefixes: also purge by path prefix (Cloudflare Enterprise). Default files. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
