<template>
    <div>
        <div class="content">
            <table class="w-1/3 max-w-screen-md mx-auto">
                <tbody class="bg-white dark:bg-state-800">
                <tr>
                    <td class="text-gray-900 font-semibold px-6 py-4 whitespace-nowrap border border-green-500">
                        Name:
                    </td>
                    <td class="text-sm text-gray-900 font-semibold px-6 py-4 whitespace-nowrap border border-green-500">
                        {{
                            // userData.name
                            this.$page.props.auth.user.name
                        }}
                    </td>
                </tr>
                <tr>
                    <td class="text-gray-900 font-semibold px-6 py-4 whitespace-nowrap border border-green-500">
                        Email:
                    </td>
                    <td class="text-sm text-gray-900 font-semibold px-6 py-4 whitespace-nowrap border border-green-500">
                        {{
                            // userData.email
                            this.$page.props.auth.user.email
                        }}
                    </td>
                </tr>
                <tr>
                    <td class="text-gray-900 font-semibold px-6 py-4 whitespace-nowrap border border-green-500">
                        Balance:
                    </td>
                    <td class="text-sm text-gray-900 font-semibold px-6 py-4 whitespace-nowrap border border-green-500">
                        {{
                            balanceData
                        }}
                    </td>
                </tr>
                </tbody>
                <div class="py-2">
                    <div style="width: 70px">
                        <ButtonLinkFormat :href="route('user.transactions.create')" text="Add"
                        style="background: blueviolet"></ButtonLinkFormat>
                    </div>
                </div>
            </table>

        </div>
    </div>
</template>

<script>
import MainLayout from "@/Layouts/MainLayout.vue";
import ButtonLinkFormat from "@/Components/ButtonLinkFormat.vue";

export default {
    name: "Show",

    props: ['balance'],

    data() {
        return {
            balanceData: this.balance
        }
    },

    components: {
        ButtonLinkFormat
    },

    layout: MainLayout,
}
</script>

<style scoped>

</style>
