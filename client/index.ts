import { createApp } from 'vue';
import SilverstripeColorPicker from './SilverstripeColorPicker.vue';
import { watchElement } from '@/utils';

// needed to make sure app is mounted on dynamic content loaded
watchElement('.level51-color-picker-field-mount', (el: HTMLElement) => {
    setTimeout(() => {
        const payload = el.dataset?.payload ? JSON.parse(el.dataset.payload as string) : null;
        createApp(SilverstripeColorPicker, payload).mount(`#${el.id}`);
    });
});

export { SilverstripeColorPicker };
