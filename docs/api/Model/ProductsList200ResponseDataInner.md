# # ProductsList200ResponseDataInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  |
**block_id** | **string** |  |
**kind** | **string** |  |
**name** | **string** |  |
**description** | **string** |  |
**images** | [**\LinkyHub\Api\Model\ProductsList200ResponseDataInnerImagesInner[]**](ProductsList200ResponseDataInnerImagesInner.md) |  |
**price_cents** | **int** |  |
**compare_at_cents** | **int** |  |
**currency** | **string** |  |
**is_active** | **bool** |  |
**is_physical** | **bool** |  |
**sold_out** | **bool** |  |
**inventory** | **int** |  |
**variants** | [**\LinkyHub\Api\Model\ProductsList200ResponseDataInnerVariantsInner[]**](ProductsList200ResponseDataInnerVariantsInner.md) |  |
**sales_count** | **int** |  |
**source** | **string** |  |
**editable_in_place** | **bool** |  |
**external_id** | **string** | Your own id for the product, as you set it. Other apps never see it. |
**url** | **string** | The product on the creator’s public page; null when no block sells it. |
**updated_at** | **\DateTime** | The latest change to the product or any of its variants. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
