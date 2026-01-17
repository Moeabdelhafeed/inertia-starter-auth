<template>
    <div class="w-full h-16 fixed top-0 left-0 right-0 z-50 shadow-lg bg-slate-900 p-5 flex items-center  gap-5">
        <Link v-if="page.props.auth.user" :href="route('home')">Home</Link>
        <Link v-if="!page.props.auth.user" :href="route('login')">Login</Link>
        <Link v-if="!page.props.auth.user" :href="route('register')">Register</Link>
        <Link v-if="page.props.auth.user" as="button" method="post" :href="route('logout.post')" class="text-red-300">Logout</Link>
    </div>

</template>
<script setup>
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();

</script>
<style scoped>
    
</style>
