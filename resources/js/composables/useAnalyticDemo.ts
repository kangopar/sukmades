import { computed, reactive, ref, watch } from 'vue';
import {
    type AnalyticFilters,
    type AnalyticScenario,
    buildAnalyticModel,
    emptyAnalyticFilters,
    filterChoices,
} from '@/data/analyticDemo';

const scenario = ref<AnalyticScenario>('lengkap');
const draft = reactive<AnalyticFilters>(emptyAnalyticFilters());
const applied = reactive<AnalyticFilters>(emptyAnalyticFilters());

const model = computed(() => buildAnalyticModel(scenario.value, applied));
const choices = computed(() => filterChoices(scenario.value));

function apply(): void {
    Object.assign(applied, draft);
}

function reset(): void {
    Object.assign(draft, emptyAnalyticFilters());
    Object.assign(applied, emptyAnalyticFilters());
}

function retry(): void {
    scenario.value = 'lengkap';
}

watch(scenario, () => {
    reset();
});

export function useAnalyticDemo() {
    return { scenario, draft, applied, model, choices, apply, reset, retry };
}
