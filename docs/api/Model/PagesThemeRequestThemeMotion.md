# # PagesThemeRequestThemeMotion

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**level** | **string** | none turns every effect off; visitors who prefer reduced motion always get none. | [optional]
**reveal** | [**\LinkyHub\Api\Model\PagesThemeRequestThemeMotionReveal**](PagesThemeRequestThemeMotionReveal.md) |  | [optional]
**progress_bar** | **bool** | A thin bar at the top that fills as the visitor scrolls. | [optional]
**progress** | [**\LinkyHub\Api\Model\PagesThemeRequestThemeMotionProgress**](PagesThemeRequestThemeMotionProgress.md) |  | [optional]
**intro** | **string** | A skippable opening: the avatar (logo) or the display name, once per visit. | [optional]
**intro_skip** | **string** | The skip control: a themed pill button, a plain text link, or none (tapping anywhere or any key still skips). | [optional]
**intro_skip_label** | **string** |  | [optional]
**intro_skip_position** | **string** |  | [optional]
**intro_duration_ms** | **int** | How long the intro shows before fading out. | [optional]
**intro_repeat** | **string** | session: once per visit; always: on every page load. | [optional]
**intro_style** | [**\LinkyHub\Api\Model\PagesThemeRequestThemeMotionIntroStyle**](PagesThemeRequestThemeMotionIntroStyle.md) |  | [optional]
**cursor** | **string** | Desktop only; the system cursor stays usable. | [optional]
**cursor_emoji** | **string** |  | [optional]
**cursor_style** | [**\LinkyHub\Api\Model\PagesThemeRequestThemeMotionCursorStyle**](PagesThemeRequestThemeMotionCursorStyle.md) |  | [optional]
**cursor_trail** | **bool** | Fading dots behind the pointer; full level only. | [optional]
**trail** | [**\LinkyHub\Api\Model\PagesThemeRequestThemeMotionTrail**](PagesThemeRequestThemeMotionTrail.md) |  | [optional]
**effects** | **bool** | Global switch for effects (page defaults and every block style.effects); false turns them all off. | [optional]
**effects_preset** | **string** | A ready-made set of effects for the whole page (avatar, name, buttons, cards…). A block&#39;s own style.effects for a target wins there. | [optional]
**effects_defaults** | [**\LinkyHub\Api\Model\PagesThemeRequestThemeMotionEffectsDefaults**](PagesThemeRequestThemeMotionEffectsDefaults.md) |  | [optional]
**effects_intensity** | **float** | Multiplies every effect&#39;s intensity; 0 turns them off. | [optional]
**effects_speed** | **float** | Speeds every effect up (2 &#x3D; twice as fast) or down (0.5 &#x3D; half speed). | [optional]
**color_scheme_toggle** | **bool** | Legacy: same as scheme.toggle.enabled. | [optional]
**scheme** | [**\LinkyHub\Api\Model\PagesThemeRequestThemeMotionScheme**](PagesThemeRequestThemeMotionScheme.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
