# # BlocksUpdateRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**settings** | **object** | The full settings; checked against the block type’s schema. | [optional]
**hidden** | **bool** |  | [optional]
**style** | [**\LinkyHub\Api\Model\BlocksUpdateRequestStyle**](BlocksUpdateRequestStyle.md) |  | [optional]
**visible_from** | **\DateTime** |  | [optional]
**visible_until** | **\DateTime** |  | [optional]
**dry_run** | **bool** | Validate the settings only; changes nothing. | [optional]
**allow_empty** | **bool** | Allow emptying the type’s required content (see blocks.create). | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
