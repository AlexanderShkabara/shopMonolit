<template>
    <div>
        <div class="p-5">
            <input type="text" v-model="amount">
        </div>
        <div class="px-5">
            <div>
                <Link method="post" :data="{ amount }" class="inline-block bg-sky-600 px-3 py-2 text-white" :href="route('user.transaction.debit')">Add</Link>
            </div>
        </div>
    </div>

</template>

<script>
import {Link} from "@inertiajs/vue3";
import MainLayout from "@/Layouts/MainLayout.vue";

export default {
    name: "Create",
    components: {Link},
    data() {
        return {
            amount: 0
        }
    },

    layout: MainLayout,
}
</script>

<style scoped>

</style>
