<template>
    <div class="p-4">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h3>Products</h3>
            </div>
            <div>
               В вашей корзине {{ amountData }} товаров
               На сумму: {{ totalData }} рублей
            </div>
        </div>
        <div class="grid grid-cols-4 gap-4">
            <Product @storeToCart="changeTotal" v-for="product in productsData"
                     :product="product"
                     :remove="remove"
            />
        </div>
    </div>
</template>

<script>


import MainLayout from "@/Layouts/MainLayout.vue";
import ButtonAFormat from "@/Components/ButtonAFormat.vue";
import Product from "@/Components/Product/Product.vue";

export default {
    name: "Index",

    props: ['products', 'total', 'amount', 'balance'],

    data() {
        return {
            productsData: this.products,
            totalData: this.total,
            amountData: this.amount,
            balanceData: this.balance,
            remove: true,
        }
    },

    components: {
        ButtonAFormat,
        Product
    },
    methods: {
        changeTotal(total, amount, balance) {
            this.totalData = total
            this.amountData = amount
            this.balanceData = balance
            window.dispatchEvent(new CustomEvent('changeTotal', {
                detail: {
                    total,
                    amount,
                    balance
                }
            }))
        }
    },



    layout: MainLayout,
}
</script>

<style scoped>

</style>
