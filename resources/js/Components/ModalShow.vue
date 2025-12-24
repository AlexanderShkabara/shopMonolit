<template>
    <div v-if="isModal" class="modal" @click.stop="isModal = false">
        <div @click.stop class="box">
            <div @click.prevent="isModal = false" class="close">X</div>
            <div class="content">
                <table class="w-3/4 max-w-screen-md mx-auto">
                    <tbody class="bg-white dark:bg-state-800">
                    <tr>
                        <td class="text-sm text-gray-900 font-semibold px-6 py-4 whitespace-nowrap">
                            ID
                        </td>
                        <td class="text-sm text-gray-900 font-semibold px-6 py-4 whitespace-nowrap">{{
                                product.id
                            }}
                        </td>
                    </tr>
                    <tr>
                        <td class="text-sm text-gray-900 font-semibold px-6 py-4 whitespace-nowrap">
                            Title
                        </td>
                        <td class="text-sm text-gray-900 font-semibold px-6 py-4 whitespace-nowrap">{{
                                product.title
                            }}
                        </td>
                    </tr>
                    <tr>
                        <td class="text-sm text-gray-900 font-semibold px-6 py-4 whitespace-nowrap">
                            Vendor code
                        </td>
                        <td class="text-sm text-gray-900 font-semibold px-6 py-4 whitespace-nowrap">{{
                                product.vendor_code
                            }}
                        </td>
                    </tr>
                    <tr>
                        <td class="text-sm text-gray-900 font-semibold px-6 py-4 whitespace-nowrap">
                            Price
                        </td>
                        <td class="text-sm text-gray-900 font-semibold px-6 py-4 whitespace-nowrap">{{
                                product.price
                            }}
                        </td>
                    </tr>
                    <tr>
                        <td class="text-sm text-gray-900 font-semibold px-6 py-4 whitespace-nowrap">
                            Description
                        </td>
                        <td class="text-sm text-gray-900 font-semibold px-6 py-4 whitespace-nowrap">{{
                                product.description
                            }}
                        </td>
                    </tr>
                    <tr>
                        <td class="text-sm text-gray-900 font-semibold px-6 py-4 whitespace-nowrap">
                            Duration
                        </td>
                        <td class="text-sm text-gray-900 font-semibold px-6 py-4 whitespace-nowrap">{{
                                product.duration
                            }}
                        </td>
                    </tr>
                    </tbody>
                </table>
                <div v-for="image in product.images">
                    <img :src="image.url" :alt="product.title">
                </div>
            </div>

        </div>
    </div>
</template>

<script>
export default {
    name: "ModalShow",

    props: ['product', 'isModal'],

}
</script>

<style scoped>
.max-width-table {
    max-width: 800px; /* Измените значение в соответствии с вашими предпочтениями */
    margin: auto; /* Центрирование таблицы */
}

.modal {
    position: fixed;
    width: 100%;
    height: 100%;
    left: 0;
    top: 0;
    background: rgba(0, 0, 0, 0.5);
    z-index: 1;
    display: flex;
    align-items: center;
}


.box {
    width: 500px;
    height: 400px;
    background: #fff;
    border: 1px solid #d0d4db;
    margin: auto;
    position: relative;
    padding: 10px;
}

.close {
    position: absolute;
    right: 10px;
    top: 10px;
    display: inline-block;
    cursor: pointer;
}
</style>
