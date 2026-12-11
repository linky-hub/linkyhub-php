# # PagesPlanRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**username** | **string** | A guard: apply refuses when it is not the page owner’s username. | [optional]
**profile** | [**\LinkyHub\Api\Model\PagesPlanRequestProfile**](PagesPlanRequestProfile.md) |  | [optional]
**theme** | [**\LinkyHub\Api\Model\PagesPlanRequestTheme**](PagesPlanRequestTheme.md) |  | [optional]
**seo** | [**\LinkyHub\Api\Model\PagesPlanRequestSeo**](PagesPlanRequestSeo.md) |  | [optional]
**hide_branding** | **bool** |  | [optional]
**site** | **string** | Where the page lives on your own site (Pro); null clears it. See /site. | [optional]
**link_settings** | [**\LinkyHub\Api\Model\PagesPlanRequestLinkSettings**](PagesPlanRequestLinkSettings.md) |  | [optional]
**blocks** | [**\LinkyHub\Api\Model\PagesPlanRequestBlocksInner[]**](PagesPlanRequestBlocksInner.md) |  |
**prune** | **bool** | Remove blocks that have no key. Default false: they are left alone and listed as unmanaged. | [optional]
**prune_fields** | **bool** | Clear block settings the live block has but the spec leaves out (default false: omitted settings are kept). null on a setting always clears it. | [optional]
**allow_empty** | **bool** | Allow new blocks whose required content is empty. | [optional]
**draft** | **bool** | Compare with (plan) or write to (apply) the page’s draft instead of the live page. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
