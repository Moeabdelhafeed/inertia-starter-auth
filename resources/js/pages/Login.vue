<script setup lang="ts">
import Default from "@/layouts/Default.vue";
import { Form, useForm } from "@inertiajs/vue3";

defineOptions({
    layout: Default,
})

const Form = useForm({
   
    email: '',
    password: '',

})

const submit = () => {
    Form.post(route('login.post'))
}
</script>

<template>
    <div class="flex items-center justify-center absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-full">
        <form @submit.prevent="submit" class="w-[30%] h-max p-5 rounded-lg bg-slate-900 flex flex-col gap-5">
            <div class="text-2xl font-bold">Login</div>
            
        

            <div>
                <input type="email" placeholder="Email" class="p-2 w-full border rounded-lg" v-model="Form.email">
                <small class="text-red-500 mt-3"> {{ Form.errors.email }}</small>
            </div>
                
            <div>
                <input type="password" placeholder="Password" class="p-2 w-full border rounded-lg" v-model="Form.password">
                <small class="text-red-500 mt-3"> {{ Form.errors.password }}</small>
            </div>
           
                <button type="submit" class="p-2 w-full rounded-lg bg-slate-800">Login</button>
            
        </form>
    </div>
</template>
