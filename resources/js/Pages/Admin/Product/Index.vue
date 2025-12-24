<template>
    <ModalShow :product="product" :isModal="isModal"></ModalShow>
    <div class="flex flex-col">
        <div class="overflow-x-auto sm:-mx-6 lg:-mx-8">
            <div class="py-2 inline-block min-w-full sm:px-6 lg:px-8">
                <div class="overflow-hidden">
                    <div class="flex justify-between align-items-center p-4 w-100">
                        <input v-model="filters.title" class="border-gray-300 mt-1 p-2 border rounded-md w-20"
                               type="text"
                               placeholder="title">
                        <input v-model="filters.vendor_code" class="border-gray-300 mt-1 p-2 border rounded-md w-20"
                               type="number"
                               placeholder="vendor_code">
                        <input v-model="filters.price_from" class="border-gray-300 mt-1 p-2 border rounded-md Modal"
                               type="number"
                               placeholder="price_from">
                        <input v-model="filters.price_to" class="border-gray-300 mt-1 p-2 border rounded-md w-25"
                               type="number"
                               placeholder="price_to">
<!--                        <input v-model="filters.description" class="border-gray-300 mt-1 p-2 border rounded-md w-40"-->
<!--                               type="text"-->
<!--                               placeholder="description">-->
<!--                        <input v-model="filters.duration_from" class="border-gray-300 mt-1 p-2 border rounded-md w-25"-->
<!--                               type="number"-->
<!--                               placeholder="duration_from">-->
<!--                        <input v-model="filters.duration_to" class="border-gray-300 mt-1 p-2 border rounded-md w-25"-->
<!--                               type="number"-->
<!--                               placeholder="duration_to">-->
                        <div>
                            <select v-model="filters.per_page" class="border-gray-300 mt-1 p-2 border rounded-md w-25">
                                <option disabled selected>Pages</option>
                                <option value="5">5</option>
                                <option value="10">10</option>
                                <option value="15">15</option>
                            </select>
                        </div>
                        <ButtonAFormat @click.prevent="indexProduct" text="Filter" style="background: blueviolet"></ButtonAFormat>
                        <ButtonAFormat @click.prevent="clearFilter" text="X" style="background: mediumvioletred"></ButtonAFormat>
                    </div>
                    <table class="w-3/4 max-w-screen-md mx-auto">
                        <div class="form-group mb-4">
                            <Link :href="route('products.create')" class="inline-block bg-indigo-600 px-4 py-4 border border-transparent font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition ease-in-out duration-150">Add</Link>
                        </div>
                        <thead class="border-b">
                        <tr>
                            <th scope="col" class="text-lg font-bold text-gray-900 px-6 py-4 text-left">Id</th>
                            <th scope="col" class="text-lg font-bold text-gray-900 px-6 py-4 text-left">Title</th>
                            <th scope="col" class="text-lg font-bold text-gray-900 px-6 py-4 text-left">Vendor_code</th>
                            <th scope="col" class="text-lg font-bold text-gray-900 px-6 py-4 text-left">Price</th>
                            <th scope="col" class="text-lg fo\nt-bold text-gray-900 px-6 py-4 text-left">Category</th>
<!--                            <th scope="col" class="text-lg fo\nt-bold text-gray-900 px-6 py-4 text-left">Description</th>-->
<!--                            <th scope="col" class="text-lg font-bold text-gray-900 px-6 py-4 text-left">Duration</th>-->
<!--                            <th scope="col" class="text-lg font-bold text-gray-900 px-6 py-4 text-left">Actions</th>-->
                        </tr>
                        </thead>
                        <tbody>
                        <tr class="border-b" v-for="product in productsData.data">
                            <!--                            <td class="text-sm text-gray-900 font-semibold px-6 py-4 whitespace-nowrap"> <Link :href="route('players.show', player.id)">{{ player.name }} </Link></td>-->
                            <td class="text-sm text-gray-900 font-semibold px-6 py-4 whitespace-nowrap">{{
                                    product.id
                                }}
                            </td>
                            <td class="text-sm text-gray-900 font-semibold px-6 py-4 whitespace-nowrap">{{
                                    product.title
                                }}
                            </td>
                            <td class="text-sm text-gray-900 font-semibold px-6 py-4 whitespace-nowrap">
                                {{ product.vendor_code }}
                            </td>
                            <td class="text-sm text-gray-900 font-semibold px-6 py-4 whitespace-nowrap">{{
                                    product.price
                                }}
                            </td>
                            <td class="text-sm text-gray-900 font-semibold px-6 py-4 whitespace-nowrap">{{
                                    product.category.title
                                }}
                            </td>
<!--                            <td class="text-sm text-gray-900 font-semibold px-6 py-4 whitespace-nowrap">-->
<!--                                {{ product.description }}-->
<!--                            </td>-->
<!--                            <td class="text-sm text-gray-900 font-semibold px-6 py-4 whitespace-nowrap">-->
<!--                                {{ product.duration }}-->
<!--                            </td>-->
                            <div class="flex justify-content-between">
                                <ButtonLinkFormat text="Edit" :href="route('products.edit', product.id)" style="background: green"></ButtonLinkFormat>
                                <ButtonAFormat @click.prevent="deleteProduct(product.id)" text="Delete" style="background: red"></ButtonAFormat>
                                <ButtonAFormat @click.prevent="showProduct(product)" text="Show" style="background: indigo"></ButtonAFormat>
                            </div>
                        </tr>
                        <div>
                            <div v-if="productsData.meta.links.length > 0">
                                <div class="flex justify-content-between">
                                    <a href="#" class="inline-block p-1 border border-gray-200 bg-white text-gray-600"
                                       v-for="link in productsData.meta.links" @click.prevent="paginatePage(link)">
                                        {{ link.label }}
                                    </a>
                                </div>
                            </div>
                        </div>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import MainLayout from "@/Layouts/MainLayout.vue";
import {Link} from "@inertiajs/vue3";
import ModalShow from "@/Components/ModalShow.vue";
import ButtonAFormat from "@/Components/ButtonAFormat.vue";
import ButtonLinkFormat from "@/Components/ButtonLinkFormat.vue";

export default {
    name: "Index",

    props: ["products"],

    data() {
        return {
            errors: {},
            productsData: this.products,
            filters: {},
            isModal: false,
            product: {},
            href: ''
        };
    },

    methods: {
        deleteProduct(id) {
            if (!confirm('Are you sure?')) return
            axios.delete(`/admin/products/${id}`)
                .then(res => {
                    axios.get('/admin/products')
                        .then(res => {
                            this.productsData = res.data
                        })
                })
        },
        indexProduct() {
            axios.get('/admin/products', {
                params: this.filters
            }).then(
                res => {
                    this.productsData = res.data
                }
            )
        },
        clearFilter() {
            axios.get('/admin/products')
                .then(res => {
                    this.filters = {}
                    this.indexProduct()
                })
        },
        paginatePage(link) {
            this.filters.page = link.url.split('=')[1]
            this.indexProduct()
        },
        showProduct(product) {
            this.isModal = true
            this.product = product
        }
    },


    components: {
        Link,
        ModalShow,
        ButtonAFormat,
        ButtonLinkFormat
    },


    layout: MainLayout,
};
</script>

<style scoped>

</style>
