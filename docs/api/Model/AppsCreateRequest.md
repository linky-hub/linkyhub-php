# # AppsCreateRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**slug** | **string** | Lowercase letters, numbers and single hyphens. Fixed once registered. |
**name** | **string** |  |
**tagline** | **string** |  | [optional]
**description** | **string** |  | [optional]
**homepage_url** | **string** | https, on a public host. |
**widget_url** | **string** | Framed on pages that connect the app. Omit for an API-only app. | [optional]
**redirect_uris** | **string[]** | Matched exactly. Public clients may also use http://127.0.0.1:&lt;port&gt; or com.example.app:/callback. |
**category** | **string** |  | [optional]
**scopes** | **string[]** | Catalogue scopes the app will ask creators for. |
**is_public** | **bool** | No secret: mobile, desktop and CLI apps (PKCE and the device flow). Fixed once registered. | [optional]
**accept_terms** | **mixed** |  |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
