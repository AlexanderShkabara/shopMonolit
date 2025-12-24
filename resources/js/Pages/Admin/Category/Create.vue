<template>
    <div class="max-w-screen-md w-full mx-auto">
        <div class="form-group mb-4">
            <Link :href="route('categories.index')" class="inline-block bg-indigo-600 px-3 py-2 text-white">Back</Link>
        </div>
        <div v-if="storeSuccess && Object.keys(category).length === 0" class="bg-green-500 text-white p-4">
            Категория успешно добавлена
        </div>
        <div class="mb-4 p-4">
            <input v-model="category.title" class="border-gray-300 mt-1 p-2 w-full border rounded-md" type="text"
                   placeholder="title">
            <div v-if="errors.title">
                <div v-for="error in errors.title" class="text-red-600 text-sm">{{ error }}</div>
            </div>
        </div>
        <div class="form-group mb-4">
            <a type="submit" @click.prevent="storeProduct" href="#" :class="[canSubmit ?  'inline-block bg-sky-600 px-3 py-2 text-white' :'passive-btn inline-block px-3 py-2', ]">Add</a>
        </div>
        <div class="form-group mb-4">
            <a type="submit" @click.prevent="clearForm" href="#" class="inline-block bg-sky-600 px-3 py-2 text-white">Clear</a>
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

    computed: {
        canSubmit: function () {
            return this.category.title
        }
    },

    data() {
        return {
            category: {},
            storeSuccess: false,
            errors: {}

        }
    },

    methods: {
        storeProduct() {
            axios.post('/admin/categories', this.category)
                .then(res => {
                    this.category = {}
                    this.storeSuccess = true
                    this.errors = {}
                })
                .catch(res => {
                    this.storeSuccess = false
                    this.errors = res.response.data.errors
                })
        },
        clearForm() {
            this.storeSuccess = false
            this.category = {}
        }
    }

}
</script>

<style scoped>
.passive-btn {
    opacity: 0.5;
    color: blue;
    border: 1px solid #0f6674;
}
</style>
