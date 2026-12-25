# Zdog scenes in a page

The vue component drawing a Zdog scene — its format and its drawing are
`@wexample/js-zdog`'s, which the application installs beside this bundle.

```twig
{{ vue(render_pass, '@WexampleSymfonyZdogBundle/vue/zdog-scene', { scene: project.cover, label: project.title }) }}
```

In another vue component, required by its template and named among its
components:

```twig
{{- vue_require(render_pass, '@WexampleSymfonyZdogBundle/vue/zdog-scene') -}}
```

```js
import ZdogScene from '@wexample/symfony-zdog/vue/zdog-scene.vue';
```

| Prop | | |
|---|---|---|
| `scene` | object | The scene, as `@wexample/js-zdog/schema/zdog-scene.schema.json` says. |
| `label` | string | What it shows, for whoever cannot see it. |
| `draggable` | bool, `horizontal` | Turned by hand — every way, or round its upright axis alone (`horizontal`), the page still scrolling under a finger. Never over a link, where the drag would be a click. |
| `background` | bool, `true` | The scene's own background; `false` where it is laid over a surface of its own — a card's. |

The svg fills what holds it, the scene drawn whole in it.

## Kept on an entity

An entity whose picture is drawn rather than shown keeps its scene as JSON
with `ZdogCoverEntityTrait` (`zdogCover`, column `zdog_cover`), and says so with
`ZdogCoverEntityInterface`:

```php
class Article extends AbstractArticle implements ZdogCoverEntityInterface
{
    use ZdogCoverEntityTrait;
}
```

```twig
{{ vue(render_pass, '@WexampleSymfonyZdogBundle/vue/zdog-scene', { scene: article.zdogCover }) }}
```
