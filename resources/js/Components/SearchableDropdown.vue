<script setup>
import { computed } from 'vue'
import Multiselect from 'vue-multiselect'
import 'vue-multiselect/dist/vue-multiselect.css'

const props = defineProps({
    modelValue: [String, Number, Object], // The v-model value
    options: { type: Array, required: true }, // List of departments
    placeholder: { type: String, default: 'Search...' },
    label: { type: String, default: 'SYSDES' }, // Field to display text
    trackBy: { type: [String, Number], default: 'SYSSNO' } // Unique ID field
});

const emit = defineEmits(['update:modelValue']);


const updateValue = (value) => {
    emit('update:modelValue', value);
};
const innerValue = computed({
  get: () => props.modelValue,
  set: (val) => emit('update:modelValue', val)
})
</script>

<template>
    <Multiselect
        :model-value="innerValue"
        :options="options"
        :track-by="trackBy"
        :label="label"
        :placeholder="placeholder"
        select-label=""
        deselect-label="×"
        :searchable="true"
        @update:model-value="updateValue"
        class="custom-multiselect"
    >
        <template #noResult>
            No results found.
        </template>
    </Multiselect>
</template>

<style>
/* Wrapper customization */
.custom-multiselect .multiselect__tags {
    min-height: 42px;
    border-radius: 0.5rem; /* rounded-lg */
    border: 1px solid #e5e7eb; /* gray-200 */
    background: #f9fafb; /* gray-50 */
    /* Remove padding-top here to avoid pushing content down */
    padding: 8px 8px 0 8px; 
}

/* INPUT Field (Search typing area) */
.custom-multiselect .multiselect__input {
    background: transparent;
    font-size: 0.875rem; /* text-sm */
    padding-left: 0;
    margin-bottom: 0; /* Fix alignment */
}

/* SELECTED VALUE (The text that appears after selection) */
.custom-multiselect .multiselect__single {
    background: transparent;
    font-size: 0.875rem;
    padding-left: 0;
    margin-bottom: 0;
    color: #111827; /* Force Black/Dark Gray text */
    display: block; /* Ensure it takes up space */
    line-height: 1.5; /* Center vertically */
}

/* Placeholder text style */
.custom-multiselect .multiselect__placeholder {
    color: #9ca3af; /* gray-400 */
    font-size: 0.875rem;
    margin-bottom: 0;
    padding-top: 0;
}

/* Fix for the dropdown arrow height */
.custom-multiselect .multiselect__select {
    height: 40px;
}
</style>

