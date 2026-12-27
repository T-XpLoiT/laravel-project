<script setup lang="ts">
import { Fish, Shrimp } from '@lucide/vue';

defineProps<{
    kind: 'fish' | 'shrimp' | 'squid' | 'crab';
}>();
</script>

<template>
    <span
        class="inline-flex shrink-0 items-center justify-center"
        aria-hidden="true"
    >
        <Fish v-if="kind === 'fish'" class="size-full" :stroke-width="1.5" />
        <Shrimp
            v-else-if="kind === 'shrimp'"
            class="size-full scale-110"
            :stroke-width="1.5"
        />
        <!-- Squid glyph adapted from IconOven (MIT) -->
        <svg
            v-else-if="kind === 'squid'"
            class="size-full scale-[1.35]"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
        >
            <path
                d="m12.42 3.55l2.16 4.15q.42.8.34 1.7l-.34 3.7q-.08.9-.98.9h-3.2q-.9 0-.98-.9l-.34-3.7q-.08-.9.34-1.7l2.16-4.15q.42-.8.84 0"
            />
            <path
                d="m10.11 5.69l-4.4 1.87q-.46.19.03.29l2.77.55q.49.1.72-.34l1.11-2.12q.23-.44-.23-.25m3.78 0l4.4 1.87q.46.19-.03.29l-2.77.55q-.49.1-.72-.34l-1.11-2.12q-.23-.44.23-.25M9.6 15.75v2C9.6 19 8.85 20 8.1 21m3.9-5.25v5.5m2.4-5.5v2c0 1.25.75 2.25 1.5 3.25"
            />
        </svg>
        <!-- Crab glyph from Lucide Lab (ISC) -->
        <svg
            v-else
            class="size-full scale-105"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
        >
            <path
                d="M7.5 14A6 6 0 1 1 10 2.36L8 5l2 2S7 8 2 8m14.5 6A6 6 0 1 0 14 2.36L16 5l-2 2s3 1 8 1m-12 5v-2m4 2v-2"
            />
            <ellipse cx="12" cy="17.5" rx="7" ry="4.5" />
            <path
                d="M2 16c2 0 3 1 3 1m-3 5c0-1.7 1.3-3 3-3m14-2s1-1 3-1m-3 3c1.7 0 3 1.3 3 3"
            />
        </svg>
    </span>
</template>
