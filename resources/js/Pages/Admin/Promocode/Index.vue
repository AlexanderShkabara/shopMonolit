<template>
    <div class="flex flex-col">
        <div class="overflow-x-auto sm:-mx-6 lg:-mx-8">
            <div class="py-2 inline-block min-w-full sm:px-6 lg:px-8">
                <div class="overflow-hidden">
                    <table class="w-3/4 max-w-screen-md mx-auto">
                        <div class="form-group mb-4">
                            <Link :href="route('promocodes.create')" class="inline-block bg-sky-600 px-3 py-2 text-white">
                                Add
                            </Link>
                        </div>
                        <thead class="border-b">
                        <tr>
                            <th scope="col" class="text-lg font-bold text-gray-900 px-6 py-4 text-left">Id</th>
                            <th scope="col" class="text-lg font-bold text-gray-900 px-6 py-4 text-left">code</th>
                            <th scope="col" class="text-lg font-bold text-gray-900 px-6 py-4 text-left">value</th>
                            <th scope="col" class="text-lg font-bold text-gray-900 px-6 py-4 text-left">limit_from</th>
                            <th scope="col" class="text-lg font-bold text-gray-900 px-6 py-4 text-left">expired_at</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr class="border-b" v-for="promocode in promocodesData">
                            <!--                            <td class="text-sm text-gray-900 font-semibold px-6 py-4 whitespace-nowrap"> <Link :href="route('players.show', player.id)">{{ player.name }} </Link></td>-->
                            <td class="text-sm text-gray-900 font-semibold px-6 py-4 whitespace-nowrap">{{
                                    promocode.id
                                }}
                            </td>
                            <td class="text-sm text-gray-900 font-semibold px-6 py-4 whitespace-nowrap">{{
                                    promocode.code
                                }}
                            </td>
                            <td class="text-sm text-gray-900 font-semibold px-6 py-4 whitespace-nowrap">
                                {{ promocode.value }}
                            </td>
                            <td class="text-sm text-gray-900 font-semibold px-6 py-4 whitespace-nowrap">{{
                                    promocode.limit_from
                                }}
                            </td>
                            <td class="text-sm text-gray-900 font-semibold px-6 py-4 whitespace-nowrap">
                                {{ promocode.expired_at }}
                            </td>
                            <div class="form-group mb-4">
                                <Link :href="route('promocodes.edit', promocode.id)"
                                      class="inline-block bg-green-600 px-3 py-2 text-white">Edit
                                </Link>
                            </div>
                            <div class="form-group mb-4">
                                <a @click.prevent="deletePromocode(promocode.id)" href="#"
                                   class="inline-block bg-red-600 px-3 py-2 text-white">Delete</a>
                            </div>
                        </tr>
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

export default {
    name: "Index",

    props: ["promocodes"],

    data() {
        return {
            errors: {},
            promocodesData: this.promocodes
        };
    },

    methods: {
        deletePromocode(id) {
            if (!confirm('Are you sure?')) return
            axios.delete(`/admin/promocodes/${id}`)
                .then(res => {
                    axios.get('/admin/promocodes')
                        .then(res => {
                            this.promocodesData = res.data
                        })
                })
        }
    },

    components: {Link},


    layout: MainLayout,
};
</script>

<style scoped>
.max-width-table {
    max-width: 800px; /* Измените значение в соответствии с вашими предпочтениями */
    margin: auto; /* Центрирование таблицы */
}
</style>
