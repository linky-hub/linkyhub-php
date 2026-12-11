# # PagesPlanRequestBlocksInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**key** | **string** | Stable name, unique on the page; how apply matches blocks. |
**type** | **string** | A block type, e.g. LINK; GET /block-types lists them. |
**settings** | **object** | The type’s settings. Omitted keeps an existing block’s settings (defaults for a new one); a setting set to null is cleared (back to its default). | [optional]
**style** | [**\LinkyHub\Api\Model\PagesPlanRequestBlocksInnerStyle**](PagesPlanRequestBlocksInnerStyle.md) |  | [optional]
**visible** | **bool** | Default true for a new block; omitted keeps an existing block’s visibility. | [optional]
**responsive** | [**\LinkyHub\Api\Model\PagesPlanRequestBlocksInnerResponsive**](PagesPlanRequestBlocksInnerResponsive.md) |  | [optional]
**translations** | **array<string,object>** | By language: this block’s translation override. Omitted keeps the stored translations. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
