<script lang="ts">
import { defineFilePond, type FilePondElement } from 'filepond';
import { FileSizeValidator } from 'filepond/extensions/file-size-validator';
import { locale } from 'filepond/locales/es-es.js';
import 'filepond/types/vue';

if (typeof customElements !== 'undefined' && !customElements.get('file-pond')) {
    defineFilePond({ locale, extensions: [FileSizeValidator] });
}
</script>

<script setup lang="ts">
import { ref, useTemplateRef, watch } from 'vue';

defineProps<{ name?: string }>();
const model = defineModel<File>();
const pond = useTemplateRef<FilePondElement>('pond');
const preview = ref('');

function updateFile() {
    const entry = pond.value?.validity.valid ? pond.value.value[0] : undefined;
    model.value = entry && 'file' in entry ? entry.file : undefined;
}

watch(
    model,
    (file, _, onCleanup) => {
        if (!file) {
            preview.value = '';
            if (pond.value?.validity.valid && pond.value.value.length) pond.value.entries = [];
            return;
        }
        const url = URL.createObjectURL(file);
        preview.value = url;
        onCleanup(() => URL.revokeObjectURL(url));
    },
    { immediate: true },
);
</script>

<template>
    <div>
        <file-pond ref="pond" :max-files="1" max-size="5MB" @input.stop @change.stop="updateFile">
            <input type="file" :name="name ?? 'file'" accept="image/*" />
        </file-pond>
        <img v-if="preview" :src="preview" alt="Vista previa de la portada" class="max-h-48 rounded" />
    </div>
</template>
