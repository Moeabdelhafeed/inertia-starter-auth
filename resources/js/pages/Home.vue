<script setup lang="ts">
import Default from "@/layouts/Default.vue";
import { InfiniteScroll, useForm, usePage } from "@inertiajs/vue3";
import { WhenVisible } from '@inertiajs/vue3'



defineOptions({
    layout: Default,
})



const page = usePage();
</script>

<template>
    <div>
        home
    </div>
</template>

