# # PagesApplyRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**spec** | [**\LinkyHub\Api\Model\PagesApplyRequestSpec**](PagesApplyRequestSpec.md) |  |
**prune** | **bool** | Remove blocks that have no key. Default false: they are left alone and listed as unmanaged. | [optional]
**prune_fields** | **bool** | Clear block settings the live block has but the spec leaves out (default false: omitted settings are kept). null on a setting always clears it. | [optional]
**allow_empty** | **bool** | Allow new blocks whose required content is empty. | [optional]
**draft** | **bool** | Compare with (plan) or write to (apply) the page’s draft instead of the live page. | [optional]
**publish** | **bool** | Default true: publish the page if it is not live yet. Ignored with draft. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
