<script setup lang="ts">
import { computed, ref, onMounted, onUnmounted } from 'vue';
import { Vue3ColorPicker } from '@cyhnkckali/vue3-color-picker';
import '@cyhnkckali/vue3-color-picker/dist/style.css'
import IconEyeDropper from "@/IconEyeDropper.vue";

const props = defineProps<{
  id: string;
  name: string;
  value?: string | null;
  defaultValue: string;
}>()

const currentValue = ref(props.value ?? props.defaultValue);

const preparedValue = computed(() => {
  return currentValue.value;
});


const pickerOpen = ref(false);

const lvl51ColorPicker = ref<HTMLElement | null>();

function handleClick(event: MouseEvent) {
  if (pickerOpen.value
    && lvl51ColorPicker.value
    && event.target
    && !lvl51ColorPicker.value.contains(event.target as Node)) {
    pickerOpen.value = false;
  }
}

onMounted(() => {
  document.addEventListener('click', handleClick);
});

onUnmounted(() => {
  document.removeEventListener('click', handleClick);
});
</script>

<template>
  <div
    ref="lvl51ColorPicker"
    class="lvl51-colorPicker"
    :style="{'--picker-current-color': currentValue}">
    <div class="lvl51-colorPicker-preview" @click="pickerOpen = !pickerOpen">
      <div class="lvl51-colorPicker-colorBadge">
        <IconEyeDropper />
      </div>
      <div class="lvl51-colorPicker-currentValue">
        {{ currentValue ? currentValue : '#??????' }}
      </div>
    </div>

    <Vue3ColorPicker
      v-if="pickerOpen"
      :key="`color-picker-${name}`"
      v-model="currentValue"
      mode="solid"
      theme="light"
      type="HEX"
      :showColorList="false"
      :show-alpha="false"
      :show-input-menu="false"
      :show-picker-mode="false"
      :show-buttons="false" />

    <input
      type="hidden"
      :name="name"
      v-model="preparedValue" />
  </div>
</template>

<style scoped>
.lvl51-colorPicker {
  --color-mono-100: #ffffff;
  --color-mono-90: #e6e6e6;
  --color-mono-20: #333333;
  --space-1: 4px;
  --space-2: 8px;
  --space-3: 12px;
  --space-4: 16px;
  --space-5: 24px;
  --space-6: 32px;
  position: relative;
  display: inline-flex;

  .lvl51-colorPicker-preview {
    display: flex;
    align-items: center;
    gap: var(--space-3);
    padding: var(--space-3);;
    background-color: var(--color-mono-100);
    border-radius: var(--space-4);
    border: 1px solid var(--color-mono-90);
    box-shadow: 2px 2px 4px var(--color-mono-90);
    cursor: pointer;

    .lvl51-colorPicker-colorBadge {
      width: 80px;
      height: 50px;
      border-radius: var(--space-4);
      background-color: var(--picker-current-color);
      border: 1px solid var(--color-mono-90);
      display: flex;
      align-items: center;
      justify-content: center;

      svg {
        width: var(--space-5);
        fill: var(--color-mono-100);
        stroke: var(--color-mono-20);
        stroke-width: var(--space-4);
      }
    }

    .lvl51-colorPicker-currentValue {
      letter-spacing: 1px;
      font-size: var(--space-4);
      text-transform: uppercase;
      font-family: monospace;
    }
  }

  .ck-cp-container {
    position: absolute;
    bottom: calc(-1 * var(--space-2));
    transform: translateY(100%);
    z-index: 99;
  }
}
</style>
