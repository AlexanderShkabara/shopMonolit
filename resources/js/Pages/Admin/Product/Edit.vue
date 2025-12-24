<template>
    <div class="max-w-screen-md w-full mx-auto">
        <div class="form-group mb-4">
            <Link :href="route('products.index')" class="inline-block bg-indigo-600 px-3 py-2 text-white">Back</Link>
        </div>
        <div v-if="storeSuccess" class="bg-green-500 text-white p-4">
            Продукт успешно изменён
        </div>
        <div>

        </div>
        <div>
            <h1>{{ product.title }}</h1>
        </div>
        <div class="mb-4 p-4">
            <input v-model="productData.title" class="border-gray-300 mt-1 p-2 w-full border rounded-md" type="text"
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
            <input v-model="productData.vendor_code" class="border-gray-300 mt-1 p-2 w-full border rounded-md" type="number"
                   placeholder="vendor_code">
            <div v-if="errors.vendor_code">
                <div v-for="error in errors.vendor_code" class="text-red-600 text-sm">{{ error }}</div>
            </div>
            <input v-model="productData.price" class="border-gray-300 mt-1 p-2 w-full border rounded-md" type="number"
                   placeholder="price">
            <div v-if="errors.price">
                <div v-for="error in errors.price" class="text-red-600 text-sm">{{ error }}</div>
            </div>
            <input v-model="productData.description" class="border-gray-300 mt-1 p-2 w-full border rounded-md" type="text"
                   placeholder="description">
            <div v-if="errors.description">
                <div v-for="error in errors.description" class="text-red-600 text-sm">{{ error }}</div>
            </div>
            <input v-model="productData.duration" class="border-gray-300 mt-1 p-2 w-full border rounded-md" type="number"
                   placeholder="duration">
            <div v-if="errors.duration">
                <div v-for="error in errors.duration" class="text-red-600 text-sm">{{ error }}</div>
            </div>
            <textarea v-model="productData.contraindication" class="border-gray-300 mt-1 p-2 w-full border rounded-md"
                      placeholder="contraindication">
            </textarea>
            <div v-if="errors.contraindication">
                <div v-for="error in errors.contraindication" class="text-red-600 text-sm">{{ error }}</div>
            </div>
            <textarea v-model="productData.readings" class="border-gray-300 mt-1 p-2 w-full border rounded-md"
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
            <a @click.prevent="updateProduct" href="#" class="inline-block bg-green-600 px-3 py-2 text-white">Update</a>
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
        'product', 'categories'
    ],

    components: {Link},

    data() {
        return {
            productData: this.product,
            categoriesData: this.categories,
            storeSuccess: false,
            errors: {},
            images: this.product.images,

        }
    },

    methods: {
        updateProduct() {
            axios.post(`/admin/products/${this.productData.id}`, {_method: 'patch', product: this.product, images: this.images}, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            })
                .then(res => {
                    this.productData = res.data
                    this.storeSuccess = true
                    this.errors = {}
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
