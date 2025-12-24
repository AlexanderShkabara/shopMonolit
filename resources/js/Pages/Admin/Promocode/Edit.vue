<template>
    <div class="max-w-screen-md w-full mx-auto">
        <div class="form-group mb-4">
            <Link :href="route('promocodes.index')" class="inline-block bg-indigo-600 px-3 py-2 text-white">Back</Link>
        </div>
        <div v-if="storeSuccess" class="bg-green-500 text-white p-4">
            Продукт успешно изменён
        </div>
        <div>

        </div>
        <div>
            <h1>{{ promocode.title }}</h1>
        </div>
        <div class="mb-4 p-4">
            <input v-model="promocodeData.code" class="border-gray-300 mt-1 p-2 w-full border rounded-md" type="text"
                   placeholder="code">
            <div v-if="errors.code">
                <div v-for="error in errors.code" class="text-red-600 text-sm">{{ error }}</div>
            </div>

            <input v-model="promocodeData.value" class="border-gray-300 mt-1 p-2 w-full border rounded-md" type="number"
                   placeholder="value">
            <div v-if="errors.value">
                <div v-for="error in errors.value" class="text-red-600 text-sm">{{ error }}</div>
            </div>
            <input v-model="promocodeData.limit_from" class="border-gray-300 mt-1 p-2 w-full border rounded-md" type="number"
                   placeholder="limit_from">
            <div v-if="errors.limit_from">
                <div v-for="error in errors.limit_from" class="text-red-600 text-sm">{{ error }}</div>
            </div>
            <input v-model="promocodeData.expired_at" class="border-gray-300 mt-1 p-2 w-full border rounded-md" type="date"
                   placeholder="expired_at">
            <div v-if="errors.expired_at">
                <div v-for="error in errors.expired_at" class="text-red-600 text-sm">{{ error }}</div>
            </div>
        </div>
        <div class="form-group mb-4">
            <a @click.prevent="updatePromocode" href="#" class="inline-block bg-green-600 px-3 py-2 text-white">Update</a>
        </div>
    </div>
</template>

<script>
import MainLayout from "@/Layouts/MainLayout.vue";
import {Link} from "@inertiajs/vue3";

export default {
    name: "Edit",

    layout: MainLayout,

    props: [
        'promocode'
    ],

    components: {Link},

    data() {
        return {
            promocodeData: this.promocode,
            storeSuccess: false,
            errors: {}

        }
    },

    methods: {
        updatePromocode() {
            axios.patch(`/admin/promocodes/${this.promocodeData.id}`, this.promocodeData)
                .then(res => {
                    this.promocodeData = res.data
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
