<script>
import { renderZdogScene } from '@wexample/js-zdog/Helper/ZdogScene';

// A Zdog scene drawn in an svg (js-zdog): whole in what holds it, drawn again
// when the scene changes, stopped when the component leaves.
export default {
  template: '#vue-template-wexample-symfony-zdog-bundle-vue-zdog-scene',

  props: {
    // The scene, as its schema says (@wexample/js-zdog/schema/zdog-scene.schema.json).
    scene: {
      type: Object,
      required: true
    },
    // What the scene shows, for whoever cannot see it.
    label: {
      type: String,
      default: ''
    },
    // Turned by hand — every way (true), or round its upright axis alone
    // (`horizontal`), the page still scrolling under a finger. Never over a
    // link, where the drag would be a click.
    draggable: {
      type: [Boolean, String],
      default: false
    },
    // The scene's own background; off where it is laid over a surface of its
    // own — a card's.
    background: {
      type: Boolean,
      default: true
    }
  },

  data() {
    return {
      stop: null
    };
  },

  watch: {
    scene() {
      this.draw();
    }
  },

  mounted() {
    this.draw();
  },

  beforeUnmount() {
    this.stop?.();
  },

  methods: {
    draw() {
      this.stop?.();
      this.$refs.svg.replaceChildren();
      this.stop = renderZdogScene(this.$refs.svg, this.scene, {
        draggable: this.draggable,
        background: this.background
      });
    }
  }
};
</script>
