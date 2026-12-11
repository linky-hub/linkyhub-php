# # DraftsSaveRequestBlocksInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | An existing block id to keep (with its clicks and product); omit for a new block. | [optional]
**key** | **string** | Stable name from a page spec; unique per page. | [optional]
**type** | **string** |  |
**settings** | **object** |  | [optional]
**style** | [**\LinkyHub\Api\Model\DraftsSaveRequestBlocksInnerStyle**](DraftsSaveRequestBlocksInnerStyle.md) |  | [optional]
**hidden** | **bool** |  | [optional]
**locales** | **array<string,object>** | By language: this block’s translation override (text, swapped media, list items, _hidden). Omitted keeps what the live page has. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
