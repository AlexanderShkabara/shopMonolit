<template>
    <div class="max-w-screen-md w-full mx-auto">
        <div class="form-group mb-4">
            <Link :href="route('roles.index')" class="inline-block bg-indigo-600 px-3 py-2 text-white">Back</Link>
        </div>
        <div v-if="storeSuccess" class="bg-green-500 text-white p-4">
            Роль успешно изменена
        </div>
        <div>

        </div>
        <div>
            <h1>{{ role.title }}</h1>
        </div>
        <div class="mb-4 p-4">
            <input v-model="roleData.title" class="border-gray-300 mt-1 p-2 w-full border rounded-md" type="text"
                   placeholder="title">
            <div v-if="errors.title">
                <div v-for="error in errors.title" class="text-red-600 text-sm">{{ error }}</div>
            </div>
        </div>
        <div class="form-group mb-4">
            <a @click.prevent="updateRole" href="#" class="inline-block bg-green-600 px-3 py-2 text-white">Update</a>
        </div>
    </div>
</template>

<script>
import MainLayout from "@/Layouts/MainLayout.vue";
import {Link} from "@inertiajs/vue3";

export default {
    name: "Edit",

    layout: MainLayout,

    props: ['role', 'errors'],

    data() {
        return {
            roleData: this.role,
            errors: {},
            storeSuccess: false
        }
    },

    methods: {
        updateRole() {
            axios.patch(`/admin/roles/${this.roleData.id}`, this.roleData)
                .then(res => {
                    this.roleData = res.data
                    this.storeSuccess = true
                    this.errors = {}
                })
                .catch(res => {
                    this.errors = res.response.data.errors
                    this.storeSuccess = false
                })
        }
    },


    components: {Link},

}
</script>

<style scoped>

</style>
