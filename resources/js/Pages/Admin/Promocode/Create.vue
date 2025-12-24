<template>
    <div class="max-w-screen-md w-full mx-auto">
        <div class="form-group mb-4">
            <Link :href="route('promocodes.index')" class="inline-block bg-indigo-600 px-3 py-2 text-white">Back</Link>
        </div>
        <div v-if="storeSuccess && Object.keys(promocode).length === 0" class="bg-green-500 text-white p-4">
            Продукт успешно добавлен
        </div>
        <div class="mb-4 p-4">
            <input v-model="promocode.code" class="border-gray-300 mt-1 p-2 w-full border rounded-md" type="text"
                   placeholder="code">
            <div v-if="errors.code">
                <div v-for="error in errors.code" class="text-red-600 text-sm">{{ error }}</div>
            </div>

            <input v-model="promocode.value" class="border-gray-300 mt-1 p-2 w-full border rounded-md" type="number"
                   placeholder="value">
            <div v-if="errors.value">
                <div v-for="error in errors.value" class="text-red-600 text-sm">{{ error }}</div>
            </div>
            <input v-model="promocode.limit_from" class="border-gray-300 mt-1 p-2 w-full border rounded-md" type="number"
                   placeholder="limit_from">
            <div v-if="errors.limit_from">
                <div v-for="error in errors.limit_from" class="text-red-600 text-sm">{{ error }}</div>
            </div>
            <input v-model="promocode.expired_at" class="border-gray-300 mt-1 p-2 w-full border rounded-md" type="date"
                   placeholder="expired_at">
            <div v-if="errors.expired_at">
                <div v-for="error in errors.expired_at" class="text-red-600 text-sm">{{ error }}</div>
            </div>
        </div>
        <div class="form-group mb-4">
            <a @click.prevent="storePromocode" href="#" class="inline-block bg-sky-600 px-3 py-2 text-white">Добавить</a>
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
            promocode: {},
            storeSuccess: false,
            errors: {}

        }
    },

    methods: {
        storePromocode() {
            axios.post('/admin/promocodes', this.promocode)
                .then(res => {
                    this.promocode = {}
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
