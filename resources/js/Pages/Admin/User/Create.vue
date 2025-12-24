<template>
    <div class="max-w-screen-md w-full mx-auto">
        <div class="form-group mb-4">
            <Link :href="route('users.index')" class="inline-block bg-indigo-600 px-3 py-2 text-white">Back</Link>
        </div>
        <div v-if="storeSuccess && Object.keys(user).length === 0" class="bg-green-500 text-white p-4">
            Пользователь успешно добавлен
        </div>
        <div class="mb-4 p-4">
            <input v-model="user.name" class="border-gray-300 mt-1 p-2 w-full border rounded-md" type="text"
                   placeholder="name">
            <div v-if="errors.name">
                <div v-for="error in errors.name" class="text-red-600 text-sm">{{ error }}</div>
            </div>

            <input v-model="user.email" class="border-gray-300 mt-1 p-2 w-full border rounded-md" type="email"
                   placeholder="email">
            <div v-if="errors.email">
                <div v-for="error in errors.email" class="text-red-600 text-sm">{{ error }}</div>
            </div>

            <input v-model="user.password" class="border-gray-300 mt-1 p-2 w-full border rounded-md" type="password"
                   placeholder="password">
            <div v-if="errors.password">
                <div v-for="error in errors.password" class="text-red-600 text-sm">{{ error }}</div>
            </div>

            <input v-model="user.password_confirmation" class="border-gray-300 mt-1 p-2 w-full border rounded-md" type="password"
                   placeholder="password_confirmation">
            <div v-if="errors.password_confirmation">
                <div v-for="error in errors.password" class="text-red-600 text-sm">{{ error }}</div>
            </div>
        </div>
        <div class="form-group mb-4">
            <a @click.prevent="storeUser" href="#" class="inline-block bg-sky-600 px-3 py-2 text-white">Добавить</a>
        </div>
    </div>
</template>

<script>
import MainLayout from "@/Layouts/MainLayout.vue";
import {Link} from "@inertiajs/vue3";

export default {
    name: "Create",

    layout: MainLayout,

    props: [
        'errors'
    ],

    components: {Link},

    data() {
        return {
            user: {},
            storeSuccess: false,
            errors: {}

        }
    },

    methods: {
        storeUser() {
            axios.post('/admin/users', this.user)
                .then(res => {
                    this.user = {}
                    this.storeSuccess = true
                    this.errors = {}
                })
                .catch(res => {
                    this.storeSuccess = false
                    this.errors = res.response.data.errors
                })
        }
    }

}
</script>

<style scoped>

</style>
