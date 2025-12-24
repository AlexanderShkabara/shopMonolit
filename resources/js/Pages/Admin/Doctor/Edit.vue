<template>
    <div class="max-w-screen-md w-full mx-auto">
        <div class="form-group mb-4">
            <Link :href="route('doctors.index')" class="inline-block bg-indigo-600 px-3 py-2 text-white">Back</Link>
        </div>
        <div v-if="storeSuccess" class="bg-green-500 text-white p-4">
            Доктор успешно изменён
        </div>
        <div>

        </div>
        <div>
            <h1>{{ doctor.title }}</h1>
        </div>
        <div class="mb-4 p-4">
            <input v-model="doctorData.specialization" class="border-gray-300 mt-1 p-2 w-full border rounded-md" type="text"
                   placeholder="specialization">
            <div v-if="errors.specialization">
                <div v-for="error in errors.specialization" class="text-red-600 text-sm">{{ error }}</div>
            </div>

            <input v-model="doctorData.name" class="border-gray-300 mt-1 p-2 w-full border rounded-md" type="text"
                   placeholder="name">
            <div v-if="errors.name">
                <div v-for="error in errors.name" class="text-red-600 text-sm">{{ error }}</div>
            </div>
            <input v-model="doctorData.second_name" class="border-gray-300 mt-1 p-2 w-full border rounded-md" type="text"
                   placeholder="second_name">
            <div v-if="errors.second_name">
                <div v-for="error in errors.second_name" class="text-red-600 text-sm">{{ error }}</div>
            </div>
            <input v-model="doctorData.third_name" class="border-gray-300 mt-1 p-2 w-full border rounded-md" type="text"
                   placeholder="third_name">
            <div v-if="errors.third_name">
                <div v-for="error in errors.third_name" class="text-red-600 text-sm">{{ error }}</div>
            </div>
            <input v-model="doctorData.work_period" class="border-gray-300 mt-1 p-2 w-full border rounded-md" type="text"
                   placeholder="work_period">
            <div v-if="errors.work_period">
                <div v-for="error in errors.work_period" class="text-red-600 text-sm">{{ error }}</div>
            </div>
            <input v-model="doctorData.experience" class="border-gray-300 mt-1 p-2 w-full border rounded-md" type="number"
                   placeholder="experience">
            <div v-if="errors.experience">
                <div v-for="error in errors.experience" class="text-red-600 text-sm">{{ error }}</div>
            </div>
        </div>
        <div class="form-group mb-4">
            <a @click.prevent="updateDoctor" href="#" class="inline-block bg-green-600 px-3 py-2 text-white">Update</a>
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
        'doctor'
    ],

    components: {Link},

    data() {
        return {
            doctorData: this.doctor,
            storeSuccess: false,
            errors: {}

        }
    },

    methods: {
        updateDoctor() {
            axios.patch(`/admin/doctors/${this.doctorData.id}`, this.doctorData)
                .then(res => {
                    this.doctorData = res.data
                    this.storeSuccess = true
                    this.errors = {}
                })
                .catch(res => {
                    this.storeSuccess = false
                    this.errors = res.response.data.errors
                })
        }
    }

}
</script>

<style scoped>

</style>
