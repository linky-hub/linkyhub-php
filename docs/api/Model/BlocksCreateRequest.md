# # BlocksCreateRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**type** | **string** | A block type, e.g. LINK, TEXT, PRODUCT. |
**after_block_id** | **string** |  | [optional]
**settings** | **object** | Checked against the block type’s schema. | [optional]
**style** | [**\LinkyHub\Api\Model\BlocksCreateRequestStyle**](BlocksCreateRequestStyle.md) |  | [optional]
**dry_run** | **bool** | Validate only: returns the settings as they would be saved, and creates nothing. | [optional]
**allow_empty** | **bool** | Allow a block whose required content (e.g. SOCIAL items, GALLERY images) is empty. Off by default: such blocks render nothing. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
