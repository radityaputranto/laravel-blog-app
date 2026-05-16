<script setup>
import { computed } from 'vue';

const props = defineProps({
    headers: {
        type: Array,
        required: true
    },
    items: {
        type: Array,
        required: true
    },
    showIndex: {
        type: Boolean,
        default: true
    },
    buttonsPagination: {
        type: Boolean,
        default: true
    },
    searchField: {
        type: String,
        default: ""
    },
    searchValue: {
        type: String,
        default: ""
    },
    loading: {
        type: Boolean,
        default: false
    }
});

const themeColor = "#6366f1"; // Indigo 500
</script>

<template>
    <div class="custom-data-table bg-white dark:bg-gray-800 rounded-lg overflow-hidden border dark:border-gray-700 shadow-sm">
        <Vue3EasyDataTable
            v-bind="$attrs"
            :headers="headers"
            :items="items"
            :theme-color="themeColor"
            :show-index="showIndex"
            :buttons-pagination="buttonsPagination"
            :search-field="searchField"
            :search-value="searchValue"
            :loading="loading"
            :rows-per-page="10"
            table-class-name="customize-table"
        >
            <!-- Forward all slots to the internal component -->
            <template v-for="(_, name) in $slots" #[name]="slotProps">
                <slot :name="name" v-bind="slotProps || {}" />
            </template>
        </Vue3EasyDataTable>
    </div>
</template>

<style>
.customize-table {
  --easy-table-border: 1px solid #374151;
  --easy-table-row-border: 1px solid #374151;

  --easy-table-header-font-size: 12px;
  --easy-table-header-height: 50px;
  --easy-table-header-font-color: #9ca3af;
  --easy-table-header-background-color: #1f2937;

  --easy-table-body-even-row-font-color: #d1d5db;
  --easy-table-body-even-row-background-color: #1f2937;

  --easy-table-body-row-font-color: #d1d5db;
  --easy-table-body-row-background-color: #1f2937;
  --easy-table-body-row-height: 50px;
  --easy-table-body-row-font-size: 14px;

  --easy-table-body-row-hover-font-color: #ffffff;
  --easy-table-body-row-hover-background-color: #374151;

  --easy-table-footer-background-color: #1f2937;
  --easy-table-footer-font-color: #9ca3af;
  --easy-table-footer-font-size: 12px;
  --easy-table-footer-padding: 0px 10px;
  --easy-table-footer-height: 50px;

  --easy-table-rows-per-page-selector-width: 70px;
  --easy-table-rows-per-page-selector-option-padding: 10px;

  --easy-table-scrollbar-track-color: #1f2937;
  --easy-table-scrollbar-color: #374151;
  --easy-table-scrollbar-thumb-color: #4b5563;
  --easy-table-scrollbar-corner-color: #1f2937;

  --easy-table-loading-mask-background-color: #1f2937;
}
</style>
