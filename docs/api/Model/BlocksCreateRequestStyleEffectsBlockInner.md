# # BlocksCreateRequestStyleEffectsBlockInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**kind** | **string** |  |
**trigger** | **string** | Default depends on the kind (spin: hover, float: loop, blurIn: inView, spark: click). Pointer-follow kinds (tilt3d, magnet, spotlight) always follow the pointer. | [optional]
**duration** | **int** | ms; default depends on the kind. | [optional]
**delay** | **int** | ms | [optional]
**intensity** | **float** | 1 is the default strength; for spin and flips it is the number of turns. | [optional]
**easing** | **string** |  | [optional]
**repeat** | **int** |  | [optional]
**direction** | **string** | reverse spins counter-clockwise. | [optional]
**color** | **string** | For glow, shine, beams, rings, sparks and text effects; default the theme accent. | [optional]
**emoji** | **string** | emoji kind: what bursts out; default 🎉. | [optional]
**separator** | **string** | rotatingWords: splits the text into the words that take turns; default ·. | [optional]
**swap** | **string** | rotatingWords: how each word comes in; default fade. | [optional]
**order** | **string** | rotatingWords: take turns in order or at random; default sequence. | [optional]
**pause_on_hover** | **bool** | rotatingWords: hold the current word while the pointer is over it; default false. | [optional]
**locale** | **string** |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
