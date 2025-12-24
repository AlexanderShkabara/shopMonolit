<template>

    <div v-if="!needMoney">
        <div class="p-4 w-3/4">
            <div v-if="productsData.length < 1 &&!success" class="bg-indigo-500 text-white p-4">
                Корзина пуста
            </div>
            <div v-if="success" class="bg-green-500 text-white p-4">
                Заказ успешно сформирован
            </div>
            <div v-if="productsData.length > 0">
                <div v-for="product in productsData"
                     class="cart-row flex justify-between items-center p-3 border border-gray-200">

                    <div>
                        {{ product.title }}
                    </div>
                    <div >
                        {{ product.users.pivot.qty }}
                    </div>
                    <div>
                        {{ product.price }}
                    </div>
                </div>
                <div class=" items-center px-3 py-3">
                    <div class="text-right">
                        В корзине {{ amountData }} товаров
                        На сумму: {{ totalData }} рублей
                    </div>
                </div>
                <div v-if="balanceData > total" class="py-2">
                    <div style="width: 70px">
                        <ButtonAFormat @storeToCart="changeBalance" @click.prevent="storeOrder" text="Buy"
                                       style="background: indigo"></ButtonAFormat>
                    </div>
                </div>
                <div v-if="balanceData <= total" class="py-2">
                    <div style="width: 70px">
                        <ButtonAFormat @storeToBalance="changeBalance" @click.prevent="storeNeedMoney" text="Buy"
                                       style="background: gray"></ButtonAFormat>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div v-if="needMoney" class="bg-indigo p-4 p-4 w-3/4">
        <div style="background-color: #0e5b44" class="border border-gray-200 p-4 text-white">
            Для оформления заказа пополните баланс
        </div>

    </div>


</template>

<script>
import MainLayout from "@/Layouts/MainLayout.vue";
import ButtonAFormat from "@/Components/ButtonAFormat.vue";

export default {
    name: "Cart",

    props: ['products', 'amount', 'total', 'balance'],

    data() {
        return {
            productsData: this.products,
            amountData: this.amount,
            totalData: this.total,
            balanceData: this.balance,
            success: false,
            needMoney: false,
        }
    },

    components: {
        ButtonAFormat
    },

    methods: {
        storeOrder() {
            axios.post('/orders')
                .then(res => {
                    this.productsData = []
                    this.success = true
                    this.balanceData = res.data.balance
                    window.dispatchEvent(new CustomEvent('changeBalance', {
                        detail: {
                            balance
                        }
                    }))

                    // this.$emit('storeToBalance', res.data.balance)
                })
        },
        storeNeedMoney() {
            this.needMoney = true
        },
        changeBalance(balance) {
            this.balanceData = balance
            window.dispatchEvent(new CustomEvent('changeBalance', {
                detail: {
                    balance
                }
            }))
        }
    },

    layout: MainLayout,
}
</script>

<style scoped>
.cart-row:nth-child(2n) {
    background-color: #dad55e;
}
</style>
