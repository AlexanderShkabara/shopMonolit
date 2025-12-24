<template>
    <div class="max-w-screen-md w-full mx-auto">
        <div class="form-group mb-4">
            <Link :href="route('products.index')" class="inline-block bg-indigo-600 px-3 py-2 text-white">Back</Link>
        </div>
        <div v-if="storeSuccess && Object.keys(product).length === 0" class="bg-green-500 text-white p-4">
            Продукт успешно добавлен
        </div>
        <div class="mb-4 p-4">
            <input v-model="product.title" class="border-gray-300 mt-1 p-2 w-full border rounded-md" type="text"
                   placeholder="title">
            <div v-if="errors.title">
                <div v-for="error in errors.title" class="text-red-600 text-sm">{{ error }}</div>
            </div>
            <div>
                <select v-model="product.category_id" class="border-gray-300 mt-1 p-2 border rounded-md">
                    <option disabled selected>Category</option>
                    <option :value="category.id" v-for="category in categoriesData">
                        {{ category.title }}
                    </option>
                </select>
            </div>

            <input v-model="product.vendor_code" class="border-gray-300 mt-1 p-2 w-full border rounded-md" type="number"
                   placeholder="vendor_code">
            <div v-if="errors.vendor_code">
                <div v-for="error in errors.vendor_code" class="text-red-600 text-sm">{{ error }}</div>
            </div>
            <input v-model="product.price" class="border-gray-300 mt-1 p-2 w-full border rounded-md" type="number"
                   placeholder="price">
            <div v-if="errors.price">
                <div v-for="error in errors.price" class="text-red-600 text-sm">{{ error }}</div>
            </div>
            <input v-model="product.description" class="border-gray-300 mt-1 p-2 w-full border rounded-md" type="text"
                   placeholder="description">
            <div v-if="errors.description">
                <div v-for="error in errors.description" class="text-red-600 text-sm">{{ error }}</div>
            </div>
            <input v-model="product.duration" class="border-gray-300 mt-1 p-2 w-full border rounded-md" type="number"
                   placeholder="duration">
            <div v-if="errors.duration">
                <div v-for="error in errors.duration" class="text-red-600 text-sm">{{ error }}</div>
            </div>
            <textarea v-model="product.contraindication" class="border-gray-300 mt-1 p-2 w-full border rounded-md"
                      placeholder="contraindication">
            </textarea>
            <div v-if="errors.contraindication">
                <div v-for="error in errors.contraindication" class="text-red-600 text-sm">{{ error }}</div>
            </div>
            <textarea v-model="product.readings" class="border-gray-300 mt-1 p-2 w-full border rounded-md"
                      placeholder="readings">
            </textarea>
            <div v-if="errors.readings">
                <div v-for="error in errors.readings" class="text-red-600 text-sm">{{ error }}</div>
            </div>
            <div class="m-4">
                <input @change="addFiles" type="file" multiple>
            </div>
        </div>
        <div class="form-group mb-4">
            <a @click.prevent="storeProduct" href="#" class="inline-block bg-sky-600 px-3 py-2 text-white">Добавить</a>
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
        'errors', 'categories'
    ],

    components: {Link},

    data() {
        return {
            product: {},
            storeSuccess: false,
            errors: {},
            categoriesData: this.categories,
            images: []
        }
    },

    methods: {
        storeProduct() {
            axios.post('/admin/products',{product: this.product, images: this.images}, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            })
                .then(res => {
                    this.product = {}
                    this.storeSuccess = true
                    this.errors = {}
                    this.images = []
                })
                .catch(res => {
                    this.storeSuccess = false
                    this.errors = res.response.data.errors
                })
        },
        addFiles(e) {
            this.images = e.target.files
        }
    }

}
</script>

<style scoped>

</style>
