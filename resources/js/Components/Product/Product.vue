<template>
        <div class="inline-block bg-white border border-gray-200 p-4">
            <div class="text-sm text-gray-900 font-semibold px-6 py-4 whitespace-nowrap">{{
                    productData.title
                }}
            </div>
            <div class="text-sm text-gray-900 font-semibold px-6 py-4 whitespace-nowrap">{{
                    productData.price
                }}
            </div>
<!--            <div class="text-sm text-gray-900 font-semibold px-6 py-4 whitespace-nowrap">{{-->
<!--                    productData.users.pivot.qty-->
<!--                }}-->
<!--            </div>-->
            <div v-if="remove" style="width: 88px">
                    <ButtonAFormat @click.prevent="storeProduct(productData.id)" text="Order"
                                   style="background: indigo"></ButtonAFormat>
            </div>
            <div v-if="!remove" style="width: 95px">
                <ButtonAFormat @click.prevent="storeProduct(productData.id)" text="Return"
                               style="background: blue"></ButtonAFormat>
            </div>
    </div>
</template>

<script>
import ButtonAFormat from "@/Components/ButtonAFormat.vue";

export default {
    name: "Product",

    props: ['product', 'remove'],

    data() {
        return {
            productData: this.product
        }
    },

    components: {
        ButtonAFormat
    },

    methods:
        {
            storeProduct(id) {
                axios.post('product-to-cart', {product_id: id})
                    .then(res => {
                            this.$emit('storeToCart', res.data.total, res.data.amount, res.data.balance)
                        }
                    )
            },
        },

}
</script>

<style scoped>

</style>
